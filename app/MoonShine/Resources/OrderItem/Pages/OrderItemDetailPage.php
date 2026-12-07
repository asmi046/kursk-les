<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\OrderItem\Pages;

use App\MoonShine\Resources\OrderItem\OrderItemResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Json;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Text;

/**
 * @extends DetailPage<OrderItemResource>
 */
class OrderItemDetailPage extends DetailPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            BelongsTo::make('Заказ', 'order', 'name'),
            Number::make('ID товара', 'product_id'),
            Text::make('Slug товара', 'product_slug'),
            Text::make('Название товара', 'product_name'),
            Text::make('Цвет', 'color'),
            Number::make('Цена', 'price'),
            Number::make('Кол-во', 'quantity'),
            Number::make('Вес, г', 'weight_grams'),
            Json::make('Габариты', 'dimensions')->keyValue(),
        ];
    }
}
