<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use MoonShine\Laravel\Models\MoonshineUser;
use MoonShine\Laravel\Models\MoonshineUserRole;

class AdminUserSeeder extends Seeder
{
    /**
     * Тестовый администратор админ-панели MoonShine.
     */
    public function run(): void
    {
        MoonshineUserRole::query()->firstOrCreate(
            ['id' => MoonshineUserRole::DEFAULT_ROLE_ID],
            ['name' => 'Admin'],
        );

        MoonshineUser::query()->updateOrCreate(
            ['email' => 'asmi046@gmail.com'],
            [
                'name' => 'Администратор',
                'password' => Hash::make('123'),
                'moonshine_user_role_id' => MoonshineUserRole::DEFAULT_ROLE_ID,
            ],
        );
    }
}
