<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Menu;

use App\Models\Menu\Menu;
use App\MoonShine\Resources\Menu\Pages\MenuDetailPage;
use App\MoonShine\Resources\Menu\Pages\MenuFormPage;
use App\MoonShine\Resources\Menu\Pages\MenuIndexPage;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\Support\Attributes\Icon;

/**
 * @extends ModelResource<Menu, MenuIndexPage, MenuFormPage, MenuDetailPage>
 */
#[Icon('bars-3')]
#[Group('Контент', 'document-duplicate')]
#[Order(10)]
class MenuResource extends ModelResource
{
    protected string $model = Menu::class;

    protected string $title = 'Меню сайта';

    protected string $column = 'title';

    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            MenuIndexPage::class,
            MenuFormPage::class,
            MenuDetailPage::class,
        ];
    }

    protected function search(): array
    {
        return ['id', 'menu_name', 'title'];
    }
}
