<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Project;
use App\Models\ProjectFile;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 10 kategori random
        $categories = [
            'Bank Indonesia',
            'BRIN',
            'KEMENKES',
            'KAI Logistik',
            'Pertamina',
            'Shopee',
            'ELNUSA',
            'MR. DIY',
            'LRT',
            'GBK'
        ];

        foreach ($categories as $cat) {

            // buat kategori
            $category = Project::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
            ]);

            // generate jumlah gallery: 3–5
            $count = rand(3, 5);

            for ($i = 0; $i < $count; $i++) {
                $tgl = fake()->dateTimeBetween('-1 year', 'now');

                ProjectFile::create([
                    'project_id' => $category->id,
                    'user_id'    => rand(1, 5),
                    'tgl' => $tgl,
                    'ket' => 'template keterangan awal',
                    'file'       => 'http://127.0.0.1:9000/hrdfpk/dataexcel/default.xlsx',
                ]);
            }

        }


    }
}
