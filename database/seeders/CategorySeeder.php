<?php

namespace Database\Seeders;

use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categoryData = [
            [            
            'category_id' => 'C-001',
            'category_name' => 'Reputasi',
            'category_is_active' => '1',
            'category_desc' => 'Reputasi atau nama baik dari perguruan tinggi',
            'created_at' => Carbon::now(),
            'updated_at' => NULL,
            ],
            [            
            'category_id' => 'C-002',
            'category_name' => 'Fasilitas',
            'category_is_active' => '1',
            'category_desc' => 'Fasilitas yang dimiliki oleh perguruan tinggi',
            'created_at' => Carbon::now(),
            'updated_at' => NULL,
            ],
            [            
            'category_id' => 'C-003',
            'category_name' => 'Lokasi',
            'category_is_active' => '1',
            'category_desc' => 'Lokasi perguruan tinggi dari tempat tinggal atau kos siswa',
            'created_at' => Carbon::now(),
            'updated_at' => NULL,
            ],
            [            
            'category_id' => 'C-004',
            'category_name' => 'Biaya',
            'category_is_active' => '1',
            'category_desc' => 'Biaya yang harus dibayar untuk kuliah di perguruan tinggi tersebut',
            'created_at' => Carbon::now(),
            'updated_at' => NULL,
            ],
            [            
            'category_id' => 'C-005',
            'category_name' => 'Lingkungan',
            'category_is_active' => '1',
            'category_desc' => 'Lingkungan dari perguruan tinggi',
            'created_at' => Carbon::now(),
            'updated_at' => NULL,
            ]
        ];
        foreach ($categoryData as $key => $val) {
            Category::create($val);
        }
    }
}
