<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Contact;

use App\Models\Contact;
use App\MoonShine\Resources\Contact\Pages\ContactDetailPage;
use App\MoonShine\Resources\Contact\Pages\ContactFormPage;
use App\MoonShine\Resources\Contact\Pages\ContactIndexPage;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\Support\Attributes\Icon;

/**
 * @extends ModelResource<Contact, ContactIndexPage, ContactFormPage, ContactDetailPage>
 */
#[Icon('phone')]
#[Group('Настройки', 'cog-6-tooth')]
#[Order(12)]
class ContactResource extends ModelResource
{
    protected string $model = Contact::class;

    protected string $title = 'Контакты';

    protected string $column = 'title';

    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            ContactIndexPage::class,
            ContactFormPage::class,
            ContactDetailPage::class,
        ];
    }

    protected function search(): array
    {
        return ['id', 'name', 'title', 'value'];
    }
}
