<?php

declare(strict_types=1);

namespace App\Providers;

use App\MoonShine\Resources\Category\CategoryResource;
use App\MoonShine\Resources\Certificate\CertificateResource;
use App\MoonShine\Resources\Contact\ContactResource;
use App\MoonShine\Resources\ContentBlock\ContentBlockResource;
use App\MoonShine\Resources\Menu\MenuResource;
use App\MoonShine\Resources\MoonShineUser\MoonShineUserResource;
use App\MoonShine\Resources\MoonShineUserRole\MoonShineUserRoleResource;
use App\MoonShine\Resources\Order\OrderResource;
use App\MoonShine\Resources\OrderDelivery\OrderDeliveryResource;
use App\MoonShine\Resources\OrderItem\OrderItemResource;
use App\MoonShine\Resources\Page\PageResource;
use App\MoonShine\Resources\Product\ProductResource;
use App\MoonShine\Resources\Project\ProjectResource;
use App\MoonShine\Resources\SeoData\SeoDataResource;
use App\MoonShine\Resources\User\UserResource;
use Illuminate\Support\ServiceProvider;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;
use MoonShine\Laravel\DependencyInjection\MoonShineConfigurator;
use MoonShine\Support\Enums\Ability;

class MoonShineServiceProvider extends ServiceProvider
{
    /**
     * @param  CoreContract<MoonShineConfigurator>  $core
     */
    public function boot(CoreContract $core): void
    {
        moonshineConfig()->authorizationRules(
            static fn (mixed $resource, mixed $user, Ability $ability, mixed $item): bool => ! (
                $resource instanceof ContactResource
                && \in_array($ability, [Ability::DELETE, Ability::MASS_DELETE], true)
            )
        );

        $core
            ->resources([
                // Каталог
                ProductResource::class,
                CategoryResource::class,
                // Заказы
                OrderResource::class,
                OrderItemResource::class,
                OrderDeliveryResource::class,
                // Контент
                PageResource::class,
                ContentBlockResource::class,
                ProjectResource::class,
                CertificateResource::class,
                MenuResource::class,
                // SEO
                SeoDataResource::class,
                // Настройки
                ContactResource::class,
                UserResource::class,
                // Система
                MoonShineUserResource::class,
                MoonShineUserRoleResource::class,
            ])
            ->pages([
                ...$core->getConfig()->getPages(),
            ]);
    }
}
