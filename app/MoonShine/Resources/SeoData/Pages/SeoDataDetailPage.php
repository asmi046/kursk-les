<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\SeoData\Pages;

use App\MoonShine\Resources\SeoData\SeoDataResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

/**
 * @extends DetailPage<SeoDataResource>
 */
class SeoDataDetailPage extends DetailPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            Text::make('URL', 'url'),
            Image::make('OG изображение', 'img'),
            Text::make('SEO title', 'seo_title'),
            Textarea::make('SEO description', 'seo_description'),
            Text::make('Заголовок страницы', 'page_title'),
        ];
    }
}
