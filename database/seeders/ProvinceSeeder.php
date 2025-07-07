<?php

namespace Database\Seeders;

use App\Models\Province;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $provinceData = [
            [
                'province_id' => 'PV-001',
                'province_name' => 'Banten',
                'province_is_active' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
            [
                'province_id' => 'PV-002',
                'province_name' => 'Jawa Barat',
                'province_is_active' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
            [
                'province_id' => 'PV-003',
                'province_name' => 'DKI Jakarta',
                'province_is_active' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
            [
                'province_id' => 'PV-004',
                'province_name' => 'Jawa Tengah',
                'province_is_active' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
            [
                'province_id' => 'PV-005',
                'province_name' => 'Jawa Timur',
                'province_is_active' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
            [
                'province_id' => 'PV-006',
                'province_name' => 'Yogyakarta',
                'province_is_active' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ], 
            [
                'province_id' => 'PV-007',
                'province_name' => 'Bali',
                'province_is_active' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ]
        ];

        foreach ($provinceData as $key => $val) {
            Province::create($val);
        }
    }
}
