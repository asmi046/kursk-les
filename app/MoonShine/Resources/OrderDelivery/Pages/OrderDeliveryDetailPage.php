<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\OrderDelivery\Pages;

use App\Models\OrderDelivery;
use App\MoonShine\Resources\OrderDelivery\OrderDeliveryResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Json;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Preview;
use MoonShine\UI\Fields\Text;

/**
 * @extends DetailPage<OrderDeliveryResource>
 */
class OrderDeliveryDetailPage extends DetailPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            BelongsTo::make('Заказ', 'order', 'name'),
            Text::make('Провайдер', 'provider'),
            Text::make('Способ', 'method'),
            Number::make('Цена', 'price'),
            Text::make('Тариф', 'tariff'),
            Json::make('Даты доставки', 'delivery_date_range')->onlyValue(),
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
        ];
    }
}
