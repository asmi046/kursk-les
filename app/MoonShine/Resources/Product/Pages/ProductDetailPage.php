<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Product\Pages;

use App\MoonShine\Resources\Product\ProductResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsToMany;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Json;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

/**
 * @extends DetailPage<ProductResource>
 */
class ProductDetailPage extends DetailPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            Text::make('Название', 'title'),
            Text::make('Slug', 'slug'),
            Textarea::make('Описание', 'description'),
            Image::make('Фото', 'img'),
            Json::make('Галерея', 'galery')->onlyValue(),
            Number::make('Цена', 'price'),
            Number::make('Старая цена', 'old_price'),
            Text::make('Модель', 'model'),
            Text::make('Тип', 'type'),
            Text::make('Ширина', 'wigth'),
            Text::make('Высота', 'height'),
            Text::make('Длина', 'length'),
            Text::make('Вес', 'weight'),
            Text::make('Материал', 'material'),
            Text::make('Цвет', 'color'),
            Json::make('Цвета', 'colors')->onlyValue(),
            Switcher::make('Есть ручка', 'handle_exist'),
            Switcher::make('Есть ржавчина', 'rust_exist'),
            BelongsToMany::make('Категории', 'categories', 'title'),
        ];
    }
}
