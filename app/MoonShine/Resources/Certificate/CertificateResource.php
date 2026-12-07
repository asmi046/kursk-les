<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Certificate;

use App\Models\Certificate;
use App\MoonShine\Resources\Certificate\Pages\CertificateDetailPage;
use App\MoonShine\Resources\Certificate\Pages\CertificateFormPage;
use App\MoonShine\Resources\Certificate\Pages\CertificateIndexPage;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\Support\Attributes\Icon;

/**
 * @extends ModelResource<Certificate, CertificateIndexPage, CertificateFormPage, CertificateDetailPage>
 */
#[Icon('academic-cap')]
#[Group('Контент', 'document-duplicate')]
#[Order(9)]
class CertificateResource extends ModelResource
{
    protected string $model = Certificate::class;

    protected string $title = 'Сертификаты';

    protected string $column = 'img';

    protected bool $createInModal = true;

    protected bool $editInModal = true;

    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            CertificateIndexPage::class,
            CertificateFormPage::class,
            CertificateDetailPage::class,
        ];
    }
}
