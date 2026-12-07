<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Certificate\Pages;

use App\MoonShine\Resources\Certificate\CertificateResource;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Number;

/**
 * @extends FormPage<CertificateResource>
 */
class CertificateFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Image::make('Скан', 'img')->dir('certificates')->required(),
                Number::make('Порядок', 'order'),
            ]),
        ];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'order' => ['nullable', 'integer'],
        ];
    }
}
