<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Order\Pages;

use App\MoonShine\Resources\Order\OrderResource;
use App\MoonShine\Resources\OrderDelivery\OrderDeliveryResource;
use App\MoonShine\Resources\OrderItem\OrderItemResource;
use App\Services\YooKassaService;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\HasMany;
use MoonShine\Laravel\Fields\Relationships\HasOne;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\Email;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Phone;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

/**
 * @extends FormPage<OrderResource>
 */
class OrderFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Имя', 'name')->required(),
                Phone::make('Телефон', 'phone'),
                Email::make('E-mail', 'email'),
                Textarea::make('Комментарий', 'comment'),
                Number::make('Сумма товаров', 'items_summ')->step(0.01),
                Number::make('Стоимость доставки', 'delivery_price')->step(0.01),
                Number::make('Итого', 'total_summ')->step(0.01),
                Text::make('ID платежа', 'payment_id'),
                Select::make('Статус оплаты', 'payment_status')
                    ->options(YooKassaService::statusOptions()),
                Text::make('Внешний ID заказа', 'external_order_id'),
                Text::make('ID сессии', 'session_id'),
                HasMany::make('Позиции заказа', 'items', resource: OrderItemResource::class)
                    ->fields([
                        Text::make('Товар', 'product_name'),
                        Text::make('Цвет', 'color'),
                        Number::make('Цена', 'price')->step(0.01),
                        Number::make('Кол-во', 'quantity'),
                    ]),
                HasOne::make('Доставка', 'delivery', resource: OrderDeliveryResource::class)
                    ->fields([
                        Text::make('Провайдер', 'provider'),
                        Text::make('Способ', 'method'),
                        Number::make('Цена', 'price')->step(0.01),
                        Text::make('Город', 'city'),
                        Text::make('Адрес ПВЗ', 'pickup_point_address'),
                        Text::make('Улица', 'street'),
                        Text::make('Дом', 'house'),
                        Text::make('Квартира', 'apartment'),
                    ]),
            ]),
        ];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'name' => ['required', 'string'],
            'items_summ' => ['nullable', 'numeric'],
            'delivery_price' => ['nullable', 'numeric'],
            'total_summ' => ['nullable', 'numeric'],
        ];
    }
}
