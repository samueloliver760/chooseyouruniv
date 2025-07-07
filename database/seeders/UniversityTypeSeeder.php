<?php

namespace Database\Seeders;

use App\Models\UniversityType;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class UniversityTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $univ_type_data = [
            [
                'university_type_id' => 'UTY-001',
                'university_type_code' => 'PTN',
                'university_type_name' => 'Perguruan Tinggi Negeri',
                'university_type_locale' => 'Dalam Negeri',
                'is_active' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
            [
                'university_type_id' => 'UTY-002',
                'university_type_code' => 'PTS',
                'university_type_name' => 'Perguruan Tinggi Swasta',
                'university_type_locale' => 'Dalam Negeri',
                'is_active' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
            [
                'university_type_id' => 'UTY-003',
                'university_type_code' => 'PTKL',
                'university_type_name' => 'Kedinasan',
                'university_type_locale' => 'Dalam Negeri',
                'is_active' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
            [
                'university_type_id' => 'UTY-004',
                'university_type_code' => 'PTA',
                'university_type_name' => 'Perguruan Tinggi Agama',
                'university_type_locale' => 'Dalam Negeri',
                'is_active' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
            [
                'university_type_id' => 'UTY-005',
                'university_type_code' => 'PRV',
                'university_type_name' => 'Private',
                'university_type_locale' => 'Luar Negeri',
                'is_active' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
            [
                'university_type_id' => 'UTY-006',
                'university_type_code' => 'PBC',
                'university_type_name' => 'Public',
                'university_type_locale' => 'Luar Negeri',
                'is_active' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
        ];

        foreach ($univ_type_data as $key => $val) {
            UniversityType::create($val);
        }
    }
}
