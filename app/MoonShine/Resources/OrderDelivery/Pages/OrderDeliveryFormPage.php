<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\OrderDelivery\Pages;

use App\Models\OrderDelivery;
use App\MoonShine\Resources\OrderDelivery\OrderDeliveryResource;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Json;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Preview;
use MoonShine\UI\Fields\Text;

/**
 * @extends FormPage<OrderDeliveryResource>
 */
class OrderDeliveryFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                BelongsTo::make('Заказ', 'order', 'name')->required(),
                Text::make('Провайдер', 'provider'),
                Text::make('Способ', 'method'),
                Number::make('Цена', 'price')->step(0.01),
                Text::make('Тариф', 'tariff'),
                Json::make('Даты доставки', 'delivery_date_range')->onlyValue()->vertical(),
                Text::make('Город', 'city'),
                Text::make('ID ПВЗ', 'pickup_point_id'),
                Text::make('Адрес ПВЗ', 'pickup_point_address'),
                Text::make('Улица', 'street'),
                Text::make('Дом', 'house'),
                Text::make('Квартира', 'apartment'),
                Preview::make('Сырые данные', 'raw_data', static fn (OrderDelivery $item): string => (string) json_encode(
                    $item->raw_data,
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
                )),
            ]),
        ];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'order_id' => ['required', 'integer'],
            'price' => ['nullable', 'numeric'],
        ];
    }
}
