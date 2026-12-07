<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\SeoData\Pages;

use App\MoonShine\Resources\SeoData\SeoDataResource;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

/**
 * @extends FormPage<SeoDataResource>
 */
class SeoDataFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('URL', 'url')->required(),
                Image::make('OG изображение', 'img')->dir('seo'),
                Text::make('SEO title', 'seo_title'),
                Textarea::make('SEO description', 'seo_description'),
                Text::make('Заголовок страницы', 'page_title'),
            ]),
        ];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'url' => ['required', 'string'],
        ];
    }
}
