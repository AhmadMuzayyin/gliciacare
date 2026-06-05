<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@gliciacare.id'],
            [
                'name' => 'Admin Klinik',
                'role' => 'admin',
                'password' => 'admin123',
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'staff@gliciacare.id'],
            [
                'name' => 'Staff Klinik',
                'role' => 'staff',
                'password' => 'staff123',
            ],
        );

        Setting::query()->updateOrCreate(
            ['id' => 1],
            [
                'icon' => 'https://ppnijaktim.org/wp-content/uploads/2020/01/logo-ppni-benar-betul-1024x1020.png',
                'business' => 'PRAKTEK KEPERAWATAN MANDIRI',
                'owner' => 'NS. LAYYINAH, S.KEP',
                'sip_number' => 'Nomor SIPP: 503/206/SIIP/VII/2022',
                'address' => 'Jl. Dusun Naga, Ketawang Karay Kec. Ganding',
                'telephone' => 'NO. HP/WA: 087866039456/082233410104',
            ],
        );
    }
}
