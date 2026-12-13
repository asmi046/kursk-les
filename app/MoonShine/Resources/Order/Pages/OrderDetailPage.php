<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Order\Pages;

use App\Models\Order;
use App\MoonShine\Resources\Order\OrderResource;
use App\MoonShine\Resources\OrderDelivery\OrderDeliveryResource;
use App\MoonShine\Resources\OrderItem\OrderItemResource;
use App\Services\YooKassaService;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\HasMany;
use MoonShine\Laravel\Fields\Relationships\HasOne;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

/**
 * @extends DetailPage<OrderResource>
 */
class OrderDetailPage extends DetailPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            Text::make('Имя', 'name'),
            Text::make('Телефон', 'phone'),
            Text::make('E-mail', 'email'),
            Textarea::make('Комментарий', 'comment'),
            Number::make('Сумма товаров', 'items_summ'),
            Number::make('Стоимость доставки', 'delivery_price'),
            Number::make('Итого', 'total_summ'),
            Text::make('ID платежа', 'payment_id'),
            Text::make(
                'Статус оплаты',
                'payment_status',
                fn (Order $original): ?string => YooKassaService::statusText($original->payment_status),
            ),
            Text::make('Внешний ID заказа', 'external_order_id'),
            Text::make('ID сессии', 'session_id'),
            Date::make('Создан', 'created_at')->format('d.m.Y H:i'),
            HasMany::make('Позиции заказа', 'items', resource: OrderItemResource::class)
                ->fields([
                    Text::make('Товар', 'product_name'),
                    Text::make('Цвет', 'color'),
                    Number::make('Цена', 'price'),
                    Number::make('Кол-во', 'quantity'),
                ]),
            HasOne::make('Доставка', 'delivery', resource: OrderDeliveryResource::class)
                ->fields([
                    Text::make('Провайдер', 'provider'),
                    Text::make('Способ', 'method'),
                    Number::make('Цена', 'price'),
                    Text::make('Город', 'city'),
                    Text::make('ПВЗ', 'pickup_point_address'),
                ]),
        ];
    }
}
