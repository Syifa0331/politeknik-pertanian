<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'slug' => 'teknologi-produksi-tanaman',
                'name' => 'Teknologi Produksi Tanaman',
                'degree' => 'D4',
                'accreditation' => 'Unggul',
                'icon' => 'potted_plant',
                'summary' => 'Agronomi presisi, pemuliaan benih unggul, dan manajemen hama terpadu.',
                'description' => 'Mempersiapkan manajer kebun dan agronom terapan yang menguasai pemuliaan benih, sensor kelembapan lahan, serta pertanian organik berkelanjutan.',
                'competencies' => [
                    'Agronomi presisi dan pemuliaan benih unggul',
                    'Manajemen hama terpadu ramah lingkungan',
                    'Pertanian organik dan smart farming',
                    'Manajemen kebun serta kewirausahaan tani',
                ],
                'sort_order' => 0,
            ],
            [
                'slug' => 'agribisnis-pangan',
                'name' => 'Agribisnis Pangan',
                'degree' => 'D4',
                'accreditation' => 'Unggul',
                'icon' => 'storefront',
                'summary' => 'Rantai pasok hasil pertanian, tata kelola unit usaha, dan teknologi pascapanen.',
                'description' => 'Fokus pada manajemen rantai pasok pangan, standarisasi mutu pascapanen, dan pengelolaan unit usaha agroindustri modern.',
                'competencies' => [
                    'Manajemen rantai pasok pangan',
                    'Standarisasi mutu dan teknologi pascapanen',
                    'Pengelolaan unit usaha agroindustri',
                    'Pemasaran dan kemitraan agribisnis',
                ],
                'sort_order' => 1,
            ],
            [
                'slug' => 'budidaya-ternak',
                'name' => 'Budidaya Ternak',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'icon' => 'pets',
                'summary' => 'Nutrisi pakan, manajemen kandang modern, dan kesehatan ternak terpadu.',
                'description' => 'Melatih teknisi ahli formulasi pakan, biosekuriti kandang tertutup, serta manajemen produksi unggas petelur dan sapi perah.',
                'competencies' => [
                    'Formulasi pakan dan nutrisi ternak',
                    'Biosekuriti serta manajemen kandang tertutup',
                    'Produksi unggas petelur dan sapi perah',
                    'Kesehatan ternak terpadu',
                ],
                'sort_order' => 2,
            ],
            [
                'slug' => 'teknologi-akuakultur',
                'name' => 'Teknologi Akuakultur',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'icon' => 'water',
                'summary' => 'Sistem bioflok, pembenihan ikan air tawar, dan kualitas perairan.',
                'description' => 'Menghasilkan praktisi pembenihan ikan konsumsi, budidaya sistem bioflok hemat air, dan pengolahan hasil perikanan bernilai tambah.',
                'competencies' => [
                    'Pembenihan ikan air tawar',
                    'Budidaya intensif sistem bioflok',
                    'Pengelolaan kualitas perairan',
                    'Pengolahan hasil perikanan bernilai tambah',
                ],
                'sort_order' => 3,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(['slug' => $program['slug']], $program);
        }
    }
}
