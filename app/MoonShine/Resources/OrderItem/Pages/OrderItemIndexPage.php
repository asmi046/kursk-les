<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\OrderItem\Pages;

use App\MoonShine\Resources\OrderItem\OrderItemResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Text;

/**
 * @extends IndexPage<OrderItemResource>
 */
class OrderItemIndexPage extends IndexPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Заказ', 'order', 'name'),
            Text::make('Товар', 'product_name')->sortable(),
            Text::make('Цвет', 'color'),
            Number::make('Цена', 'price')->sortable(),
            Number::make('Кол-во', 'quantity'),
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function filters(): iterable
    {
        return [
            BelongsTo::make('Заказ', 'order', 'name'),
            Text::make('Товар', 'product_name'),
            Text::make('Цвет', 'color'),
        ];
    }
}
