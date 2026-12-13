<?php

namespace App\Services;

use App\Models\Order;
use InvalidArgumentException;
use YooKassa\Client;
use YooKassa\Model\CurrencyCode;
use YooKassa\Model\Notification\NotificationFactory;
use YooKassa\Model\Payment\ConfirmationType;
use YooKassa\Model\Payment\PaymentStatus;
use YooKassa\Model\Receipt\PaymentMode;
use YooKassa\Model\Receipt\PaymentSubject;
use YooKassa\Request\Payments\CreatePaymentRequest;
use YooKassa\Request\Payments\CreatePaymentResponse;

class YooKassaService
{
    public function __construct(
        private readonly Client $client,
    ) {}

    public function isConfigured(): bool
    {
        return filled(config('yookassa.shop_id')) && filled(config('yookassa.secret_key'));
    }

    /**
     * Зарегистрировать платёж в ЮKassa и сохранить его идентификатор в заказе.
     */
    public function createPayment(Order $order): CreatePaymentResponse
    {
        $order->loadMissing('items', 'delivery');

        $builder = CreatePaymentRequest::builder()
            ->setAmount(number_format((float) $order->total_summ, 2, '.', ''))
            ->setCurrency(CurrencyCode::RUB)
            ->setCapture(true)
            ->setDescription("Оплата заказа №{$order->id}")
            ->setMetadata(['order_id' => (string) $order->id])
            ->setConfirmation([
                'type' => ConfirmationType::REDIRECT,
                'locale' => 'ru_RU',
                'returnUrl' => config('yookassa.return_url') ?: route('cart.thanks', ['order_id' => $order->id]),
            ]);

        if (config('yookassa.receipt_enabled')) {
            $builder->setReceiptEmail($order->email)
                ->setReceiptPhone(preg_replace('/\D/', '', $order->phone));

            foreach ($order->items as $item) {
                $builder->addReceiptItem(
                    mb_substr((string) $item->product_name, 0, 128),
                    number_format((float) $item->price, 2, '.', ''),
                    (float) $item->quantity,
                    (int) config('yookassa.vat_code', 1),
                    PaymentMode::FULL_PAYMENT,
                    PaymentSubject::COMMODITY,
                );
            }

            if ((float) $order->delivery_price > 0) {
                $builder->addReceiptShipping(
                    'Доставка',
                    number_format((float) $order->delivery_price, 2, '.', ''),
                    (int) config('yookassa.vat_code', 1),
                    PaymentMode::FULL_PAYMENT,
                    PaymentSubject::SERVICE,
                );
            }
        }

        $idempotenceKey = 'order-'.$order->id.'-'.random_int(10000, 99999);
        $payment = $this->client->createPayment($builder->build(), $idempotenceKey);

        if ($payment === null) {
            throw new InvalidArgumentException('Не удалось создать платёж в ЮKassa.');
        }

        $order->forceFill([
            'payment_id' => $payment->getId(),
            'payment_status' => $payment->getStatus(),
            'payment_status_text' => self::statusText($payment->getStatus()),
        ])->save();

        return $payment;
    }

    /**
     * Обработать webhook-уведомление и синхронизировать актуальный статус платежа из API.
     */
    public function handleNotification(array $payload): ?Order
    {
        $notification = (new NotificationFactory)->factory($payload);

        return $this->syncPayment($notification->getObject()->getId());
    }

    public function syncPayment(string $paymentId): ?Order
    {
        $order = Order::where('payment_id', $paymentId)->first();

        if (! $order) {
            return null;
        }

        $payment = $this->client->getPaymentInfo($paymentId);

        if ($payment !== null) {
            $order->forceFill([
                'payment_status' => $payment->getStatus(),
                'payment_status_text' => self::statusText($payment->getStatus()),
            ])->save();
        }

        return $order;
    }

    public static function statusText(?string $status): ?string
    {
        return match ($status) {
            PaymentStatus::PENDING => 'Ожидает оплаты',
            PaymentStatus::WAITING_FOR_CAPTURE => 'Ожидает подтверждения',
            PaymentStatus::SUCCEEDED => 'Оплачен',
            PaymentStatus::CANCELED => 'Отменён',
            default => $status,
        };
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            PaymentStatus::PENDING => self::statusText(PaymentStatus::PENDING),
            PaymentStatus::WAITING_FOR_CAPTURE => self::statusText(PaymentStatus::WAITING_FOR_CAPTURE),
            PaymentStatus::SUCCEEDED => self::statusText(PaymentStatus::SUCCEEDED),
            PaymentStatus::CANCELED => self::statusText(PaymentStatus::CANCELED),
        ];
    }
}
