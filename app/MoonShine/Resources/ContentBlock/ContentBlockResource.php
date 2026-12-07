<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\ContentBlock;

use App\Models\ContentBlock;
use App\MoonShine\Resources\ContentBlock\Pages\ContentBlockDetailPage;
use App\MoonShine\Resources\ContentBlock\Pages\ContentBlockFormPage;
use App\MoonShine\Resources\ContentBlock\Pages\ContentBlockIndexPage;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\Support\Attributes\Icon;

/**
 * @extends ModelResource<ContentBlock, ContentBlockIndexPage, ContentBlockFormPage, ContentBlockDetailPage>
 */
#[Icon('rectangle-stack')]
#[Group('Контент', 'document-duplicate')]
#[Order(7)]
class ContentBlockResource extends ModelResource
{
    protected string $model = ContentBlock::class;

    protected string $title = 'Текстовые блоки';

    protected string $column = 'title';

    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            ContentBlockIndexPage::class,
            ContentBlockFormPage::class,
            ContentBlockDetailPage::class,
        ];
    }

    protected function search(): array
    {
        return ['id', 'group', 'key', 'title'];
    }
}
