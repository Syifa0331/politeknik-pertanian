<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            'Sistem Informasi Akademik' => [
                'SIAKAD (Sistem Informasi Akademik)',
                'SPMB / Pendaftaran Mahasiswa Baru',
                'LMS E-Learning Vokasi',
                'Perpustakaan Digital (E-Library)',
            ],
            'Layanan & Pengelola' => [
                'Jurnal Ilmiah Agro-Nusantara',
                'Sistem Informasi Unit Usaha (TEFA)',
                'Login Admin Portal',
            ],
        ];

        foreach ($groups as $groupName => $labels) {
            foreach ($labels as $index => $label) {
                SiteLink::query()->updateOrCreate(
                    ['group_name' => $groupName, 'label' => $label],
                    [
                        'url' => $label === 'Login Admin Portal' ? '/admin/login' : '#',
                        'sort_order' => $index,
                    ]
                );
            }
        }
    }
}
