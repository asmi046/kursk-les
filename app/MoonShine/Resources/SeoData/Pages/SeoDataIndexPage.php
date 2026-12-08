<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\SeoData\Pages;

use App\MoonShine\Resources\SeoData\SeoDataResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

/**
 * @extends IndexPage<SeoDataResource>
 */
class SeoDataIndexPage extends IndexPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('URL', 'url')->sortable(),
            Text::make('SEO title', 'seo_title'),
            Text::make('Заголовок страницы', 'page_title'),
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function filters(): iterable
    {
        return [
            Text::make('URL', 'url'),
            Text::make('SEO title', 'seo_title'),
            Text::make('Заголовок страницы', 'page_title'),
        ];
    }
}
