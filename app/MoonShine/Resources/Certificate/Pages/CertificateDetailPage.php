<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Certificate\Pages;

use App\MoonShine\Resources\Certificate\CertificateResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Number;

/**
 * @extends DetailPage<CertificateResource>
 */
class CertificateDetailPage extends DetailPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            Image::make('Скан', 'img'),
            Number::make('Порядок', 'order'),
        ];
    }
}
