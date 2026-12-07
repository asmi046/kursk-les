<?php

declare(strict_types=1);

namespace App\MoonShine\Layouts;

use App\MoonShine\Resources\Category\CategoryResource;
use App\MoonShine\Resources\Certificate\CertificateResource;
use App\MoonShine\Resources\Contact\ContactResource;
use App\MoonShine\Resources\ContentBlock\ContentBlockResource;
use App\MoonShine\Resources\Menu\MenuResource;
use App\MoonShine\Resources\Order\OrderResource;
use App\MoonShine\Resources\OrderDelivery\OrderDeliveryResource;
use App\MoonShine\Resources\OrderItem\OrderItemResource;
use App\MoonShine\Resources\Page\PageResource;
use App\MoonShine\Resources\Product\ProductResource;
use App\MoonShine\Resources\Project\ProjectResource;
use App\MoonShine\Resources\SeoData\SeoDataResource;
use App\MoonShine\Resources\User\UserResource;
use MoonShine\ColorManager\ColorManager;
use MoonShine\ColorManager\Palettes\PurplePalette;
use MoonShine\Contracts\ColorManager\ColorManagerContract;
use MoonShine\Contracts\ColorManager\PaletteContract;
use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\MenuManager\MenuItem;

final class MoonShineLayout extends AppLayout
{
    /**
     * @var null|class-string<PaletteContract>
     */
    protected ?string $palette = PurplePalette::class;

    protected function assets(): array
    {
        return [
            ...parent::assets(),
        ];
    }

    protected function menu(): array
    {
        return [
            ...parent::menu(),
            MenuItem::make(ProductResource::class, 'Товары'),
            MenuItem::make(CategoryResource::class, 'Категории'),
            MenuItem::make(CertificateResource::class, 'Сертификаты'),
            MenuItem::make(ContactResource::class, 'Контакты'),
            MenuItem::make(ContentBlockResource::class, 'Текстовые блоки'),
            MenuItem::make(OrderResource::class, 'Заказы'),
            MenuItem::make(OrderItemResource::class, 'Позиции заказов'),
            MenuItem::make(OrderDeliveryResource::class, 'Доставка заказов'),
            MenuItem::make(PageResource::class, 'Страницы'),
            MenuItem::make(ProjectResource::class, 'Проекты'),
            MenuItem::make(SeoDataResource::class, 'SEO данные'),
            MenuItem::make(UserResource::class, 'Пользователи сайта'),
            MenuItem::make(MenuResource::class, 'Меню сайта'),
        ];
    }

    /**
     * @param  ColorManager  $colorManager
     */
    protected function colors(ColorManagerContract $colorManager): void
    {
        parent::colors($colorManager);

        // $colorManager->primary('#00000');
    }
}
