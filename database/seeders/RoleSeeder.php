<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roleData = [
            [
                'role_id' => 'R-001',
                'role_name' => 'Admin',
                'role_display' => 'ADMIN',
                'role_desc' => 'Role ini memiliki akses penuh',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
            [
                'role_id' => 'R-002',
                'role_name' => 'Student',
                'role_display' => 'STUDENT',
                'role_desc' => 'Student',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
            [
                'role_id' => 'R-003',
                'role_name' => 'Teacher',
                'role_display' => 'TEACHER',
                'role_desc' => 'Teacher',
                'created_at' => Carbon::now(),
                'updated_at' => NULL,
            ],
        ];

        foreach ($roleData as $key => $val) {
            Role::create($val);
        }
    }
}
