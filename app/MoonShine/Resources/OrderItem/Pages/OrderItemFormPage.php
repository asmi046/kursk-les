<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\OrderItem\Pages;

use App\MoonShine\Resources\OrderItem\OrderItemResource;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Json;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Text;

/**
 * @extends FormPage<OrderItemResource>
 */
class OrderItemFormPage extends FormPage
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
                Number::make('ID товара', 'product_id'),
                Text::make('Slug товара', 'product_slug'),
                Text::make('Название товара', 'product_name')->required(),
                Text::make('Цвет', 'color'),
                Number::make('Цена', 'price')->step(0.01),
                Number::make('Кол-во', 'quantity'),
                Number::make('Вес, г', 'weight_grams')->step(0.1),
                Json::make('Габариты', 'dimensions')->keyValue()->vertical(),
            ]),
        ];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'order_id' => ['required', 'integer'],
            'product_name' => ['required', 'string'],
            'price' => ['nullable', 'numeric'],
            'quantity' => ['nullable', 'integer'],
        ];
    }
}
