<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\OrderDelivery\Pages;

use App\MoonShine\Resources\OrderDelivery\OrderDeliveryResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Text;

/**
 * @extends IndexPage<OrderDeliveryResource>
 */
class OrderDeliveryIndexPage extends IndexPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Заказ', 'order', 'name'),
            Text::make('Провайдер', 'provider'),
            Text::make('Способ', 'method'),
            Number::make('Цена', 'price')->sortable(),
            Text::make('Город', 'city'),
            Text::make('Адрес ПВЗ', 'pickup_point_address'),
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function filters(): iterable
    {
        return [
            BelongsTo::make('Заказ', 'order', 'name'),
            Text::make('Провайдер', 'provider'),
            Text::make('Способ', 'method'),
            Text::make('Город', 'city'),
        ];
    }
}
