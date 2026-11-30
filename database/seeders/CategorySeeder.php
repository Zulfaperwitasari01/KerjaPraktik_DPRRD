<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Surat Masuk', 'description' => 'Dokumen surat masuk'],
            ['name' => 'Surat Keluar', 'description' => 'Dokumen surat keluar'],
            ['name' => 'Laporan', 'description' => 'Dokumen laporan'],
            ['name' => 'Arsip Statis', 'description' => 'Dokumen arsip statis'],
            ['name' => 'Arsip Dinamis', 'description' => 'Dokumen arsip dinamis'],
            ['name' => 'Lainnya', 'description' => 'Dokumen lainnya'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
