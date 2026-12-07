<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Product\Pages;

use App\MoonShine\Resources\Product\ProductResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Number;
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
}
