<?php

namespace Database\Seeders;

use App\Models\CafeSetting;
use Illuminate\Database\Seeder;

class CafeSettingSeeder extends Seeder
{
    public function run(): void
    {
        CafeSetting::seedDefaults();
    }
}
