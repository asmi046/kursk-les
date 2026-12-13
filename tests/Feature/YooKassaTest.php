<?php

use App\Models\Order;
use App\Models\Product;
use App\Services\CdekService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use YooKassa\Client;
use YooKassa\Request\Payments\CreatePaymentRequestInterface;
use YooKassa\Request\Payments\CreatePaymentResponse;
use YooKassa\Request\Payments\PaymentResponse;

uses(RefreshDatabase::class);

function makeYooKassaProduct(): Product
{
    return Product::create([
        'title' => 'Тестовая доска',
        'description' => 'Описание',
        'slug' => 'yookassa-product-'.uniqid(),
        'price' => 1000,
        'img' => 'test.webp',
        'model' => 'TEST-1',
        'type' => 'Доска',
        'material' => 'Дуб',
        'weight' => '1 кг',
        'colors' => ['Классический'],
    ]);
}

function yooKassaCheckoutPayload(Product $product): array
{
    return [
        'name' => 'Иван Иванов',
        'phone' => '+7 900 000-00-00',
        'email' => 'ivan@example.com',
        'delivery' => [
            'method' => 'pickup_point',
            'price' => 350,
            'city' => 'Москва',
            'pickup_point_id' => 'MSK123',
            'pickup_point_address' => 'ул. Тверская, 1',
            'raw_data' => [
                'tariff' => ['tariff_code' => 136, 'tariff_name' => 'Посылка склад-дверь'],
            ],
        ],
        'items' => [
            ['product_id' => $product->id, 'color' => 'Классический', 'quantity' => 2],
        ],
    ];
}

function fakeYooKassaPayment(string $id, string $status, ?string $confirmationUrl = null): array
{
    return array_filter([
        'id' => $id,
        'status' => $status,
        'paid' => $status === 'succeeded',
        'amount' => ['value' => '2350.00', 'currency' => 'RUB'],
        'recipient' => ['account_id' => '123456', 'gateway_id' => '1'],
        'confirmation' => $confirmationUrl ? [
            'type' => 'redirect',
            'confirmation_url' => $confirmationUrl,
        ] : null,
        'created_at' => '2026-12-10T10:00:00.000Z',
    ]);
}

test('checkout creates yookassa payment and returns confirmation url', function () {
    config(['yookassa.shop_id' => '123456', 'yookassa.secret_key' => 'test_secret']);
    $this->mock(CdekService::class)->shouldReceive('registerOrder')->andReturn(null);

    $product = makeYooKassaProduct();
    $paymentId = '215d8da0-000f-50be-b000-0003308c89be';
    $confirmationUrl = 'https://yookassa.ru/checkout/payments/'.$paymentId;

    $client = $this->mock(Client::class);
    $client->shouldReceive('createPayment')
        ->once()
        ->withArgs(function (CreatePaymentRequestInterface $request, ?string $idempotenceKey) {
            $requestArray = $request->toArray();

            expect($requestArray['amount']['value'])->toBe('2350.00')
                ->and($requestArray['receipt']['items'])->toHaveCount(2)
                ->and($idempotenceKey)->toMatch('/^order-1-\d{5}$/');

            return true;
        })
        ->andReturn(new CreatePaymentResponse(fakeYooKassaPayment($paymentId, 'pending', $confirmationUrl)));

    $this->postJson('/cart/api/add', ['product_id' => $product->id, 'color' => 'Классический', 'quantity' => 2]);

    $this->postJson('/cart/api/checkout', yooKassaCheckoutPayload($product))
        ->assertOk()
        ->assertJsonPath('data.payment_url', $confirmationUrl);

    $order = Order::sole();

    expect($order->payment_id)->toBe($paymentId)
        ->and($order->payment_status)->toBe('pending')
        ->and($order->payment_status_text)->toBe('Ожидает оплаты');
});

test('checkout returns null payment url when yookassa is not configured', function () {
    config(['yookassa.shop_id' => null, 'yookassa.secret_key' => null]);
    $this->mock(CdekService::class)->shouldReceive('registerOrder')->andReturn(null);

    $product = makeYooKassaProduct();
    $this->postJson('/cart/api/add', ['product_id' => $product->id, 'color' => 'Классический', 'quantity' => 2]);

    $this->postJson('/cart/api/checkout', yooKassaCheckoutPayload($product))
        ->assertOk()
        ->assertJsonPath('data.payment_url', null);

    expect(Order::sole()->payment_id)->toBeNull();
});

test('pay_hook syncs succeeded payment status from api without csrf', function () {
    $paymentId = '215d8da0-000f-50be-b000-0003308c89be';
    $order = Order::create([
        'name' => 'Иван Иванов',
        'phone' => '+7 900 000-00-00',
        'email' => 'ivan@example.com',
        'total_summ' => 2350,
        'payment_id' => $paymentId,
        'payment_status' => 'pending',
    ]);

    $this->mock(Client::class)
        ->shouldReceive('getPaymentInfo')
        ->once()
        ->with($paymentId)
        ->andReturn(new PaymentResponse(fakeYooKassaPayment($paymentId, 'succeeded')));

    $this->postJson('/pay_hook', [
        'type' => 'notification',
        'event' => 'payment.succeeded',
        'object' => fakeYooKassaPayment($paymentId, 'succeeded'),
    ])->assertOk()->assertJsonPath('success', true);

    $order->refresh();

    expect($order->payment_status)->toBe('succeeded')
        ->and($order->payment_status_text)->toBe('Оплачен');
});

test('pay_hook syncs canceled payment status from api', function () {
    $paymentId = '215d8da0-000f-50be-b000-0003308c89be';
    $order = Order::create([
        'name' => 'Иван Иванов',
        'phone' => '+7 900 000-00-00',
        'email' => 'ivan@example.com',
        'total_summ' => 2350,
        'payment_id' => $paymentId,
        'payment_status' => 'pending',
    ]);

    $this->mock(Client::class)
        ->shouldReceive('getPaymentInfo')
        ->once()
        ->with($paymentId)
        ->andReturn(new PaymentResponse(fakeYooKassaPayment($paymentId, 'canceled')));

    $this->postJson('/pay_hook', [
        'type' => 'notification',
        'event' => 'payment.canceled',
        'object' => fakeYooKassaPayment($paymentId, 'canceled'),
    ])->assertOk();

    $order->refresh();

    expect($order->payment_status)->toBe('canceled')
        ->and($order->payment_status_text)->toBe('Отменён');
});

test('pay_hook rejects invalid payload', function () {
    $this->post('/pay_hook', [], ['Content-Type' => 'application/json'])
        ->assertStatus(400);

    $this->postJson('/pay_hook', ['event' => 'unknown.event'])->assertStatus(400);
});
