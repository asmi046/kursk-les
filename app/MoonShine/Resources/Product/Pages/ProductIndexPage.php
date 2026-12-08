<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Product\Pages;

use App\MoonShine\Resources\Product\ProductResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Text;

/**
 * @extends IndexPage<ProductResource>
 */
class ProductIndexPage extends IndexPage
{
    protected bool $isLazy = true;

    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            Image::make('Фото', 'img'),
            Text::make('Название', 'title')->sortable(),
            Text::make('Модель', 'model'),
            Number::make('Цена', 'price')->sortable(),
            Number::make('Старая цена', 'old_price'),
            Switcher::make('Ручка', 'handle_exist'),
            Switcher::make('Ржавчина', 'rust_exist'),
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function filters(): iterable
    {
        return [
            Text::make('Название', 'title'),
            Text::make('Модель', 'model'),
            Select::make('Материал', 'material')->options([
                'Дуб' => 'Дуб',
                'Ясень' => 'Ясень',
                'Бук' => 'Бук',
            ]),
            Select::make('Ручка', 'handle_exist')->options([
                '1' => 'Есть',
                '0' => 'Нет',
            ]),
            Select::make('Ржавчина', 'rust_exist')->options([
                '1' => 'Есть',
                '0' => 'Нет',
            ]),
        ];
    }
}
