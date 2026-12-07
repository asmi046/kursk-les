<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Product\Pages;

use App\MoonShine\Resources\Product\ProductResource;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsToMany;
use MoonShine\Laravel\Fields\Slug;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\TinyMce\Fields\TinyMce;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Json;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Text;

/**
 * @extends FormPage<ProductResource>
 */
class ProductFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Название', 'title')->required(),
                Slug::make('Slug', 'slug')->from('title')->live()->unique(),
                TinyMce::make('Описание', 'description'),
                Image::make('Фото', 'img'),
                Json::make('Галерея', 'galery')
                    ->fields([
                        Text::make('Файл', 'img'),
                        Text::make('Подпись', 'title'),
                    ])
                    ->vertical(),
                Number::make('Цена', 'price')->step(0.01),
                Number::make('Старая цена', 'old_price')->step(0.01),
                Text::make('Модель', 'model'),
                Text::make('Тип', 'type'),
                Text::make('Ширина', 'wigth'),
                Text::make('Высота', 'height'),
                Text::make('Длина', 'length'),
                Text::make('Вес', 'weight'),
                Text::make('Материал', 'material'),
                Text::make('Цвет', 'color'),
                Json::make('Цвета', 'colors')->onlyValue()->vertical(),
                Switcher::make('Есть ручка', 'handle_exist'),
                Switcher::make('Есть ржавчина', 'rust_exist'),
                BelongsToMany::make('Категории', 'categories', 'title'),
            ]),
        ];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'title' => ['required', 'string'],
            'slug' => ['required', 'string'],
            'price' => ['nullable', 'numeric'],
            'old_price' => ['nullable', 'numeric'],
        ];
    }
}
