<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'quote' => '"Praktik langsung di Smart Greenhouse membuat saya siap bekerja sejak semester akhir, bahkan sebelum wisuda sudah direkrut perusahaan benih nasional."',
                'name' => 'Rizky Pratama',
                'role' => 'Alumni D4 Teknologi Produksi Tanaman',
                'sort_order' => 0,
            ],
            [
                'quote' => '"Sebagai orang tua, kami tenang melihat lingkungan kampus yang tertib, biaya pendidikan transparan, dan keterampilan anak teruji di dunia kerja."',
                'name' => 'Ibu Siti Rahmawati',
                'role' => 'Orang Tua Mahasiswa Angkatan 2024',
                'sort_order' => 1,
            ],
            [
                'quote' => '"Kualitas beras merah organik dan telur omega-3 dari unit usaha kampus sangat konsisten. Pemesanan melalui WhatsApp juga cepat dan ramah."',
                'name' => 'Budi Santoso',
                'role' => 'Mitra Koperasi Pangan Daerah',
                'sort_order' => 2,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->updateOrCreate(['name' => $testimonial['name']], $testimonial);
        }
    }
}
