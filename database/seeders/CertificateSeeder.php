<?php

namespace Database\Seeders;

use App\Models\Certificate;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        $this->copyAssetsToStorage();

        $certificates = [
            ['img' => 'certificates/cr1.webp', 'order' => 1],
            ['img' => 'certificates/cr2.webp', 'order' => 2],
            ['img' => 'certificates/cr_soot.webp', 'order' => 3],
            ['img' => 'certificates/davinir.webp', 'order' => 4],
            ['img' => 'certificates/soil.webp', 'order' => 5],
        ];

        foreach ($certificates as $data) {
            Certificate::create($data);
        }
    }

    private function copyAssetsToStorage(): void
    {
        $files = [
            'certificates/cr1.webp' => public_path('img/certificates/cr1.webp'),
            'certificates/cr2.webp' => public_path('img/certificates/cr2.webp'),
            'certificates/cr_soot.webp' => public_path('img/certificates/cr_soot.webp'),
            'certificates/davinir.webp' => public_path('img/certificates/davinir.webp'),
            'certificates/soil.webp' => public_path('img/certificates/soil.webp'),
        ];

        foreach ($files as $path => $source) {
            if (file_exists($source)) {
                Storage::disk('public')->putFileAs(dirname($path), new File($source), basename($path));
            }
        }
    }
}
