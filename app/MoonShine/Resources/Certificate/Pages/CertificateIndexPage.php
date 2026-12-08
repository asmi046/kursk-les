<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Certificate\Pages;

use App\MoonShine\Resources\Certificate\CertificateResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Number;

/**
 * @extends IndexPage<CertificateResource>
 */
class CertificateIndexPage extends IndexPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            Image::make('Скан', 'img'),
            Number::make('Порядок', 'order')->sortable(),
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function filters(): iterable
    {
        return [
            Number::make('Порядок', 'order'),
        ];
    }
}
