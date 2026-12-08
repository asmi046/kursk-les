<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\SeoData;

use App\Models\SeoData;
use App\MoonShine\Resources\SeoData\Pages\SeoDataDetailPage;
use App\MoonShine\Resources\SeoData\Pages\SeoDataFormPage;
use App\MoonShine\Resources\SeoData\Pages\SeoDataIndexPage;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\Support\Attributes\Icon;

/**
 * @extends ModelResource<SeoData, SeoDataIndexPage, SeoDataFormPage, SeoDataDetailPage>
 */
#[Icon('magnifying-glass')]
#[Group('Контент', 'document-duplicate')]
#[Order(11)]
class SeoDataResource extends ModelResource
{
    protected string $model = SeoData::class;

    protected string $title = 'SEO данные';

    protected string $column = 'url';

    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            SeoDataIndexPage::class,
            SeoDataFormPage::class,
            SeoDataDetailPage::class,
        ];
    }

    protected function search(): array
    {
        return ['id', 'url', 'seo_title'];
    }
}
