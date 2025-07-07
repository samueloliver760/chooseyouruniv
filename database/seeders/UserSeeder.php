<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $userData = [
            [
                'user_id' => 'UA-001',
                'user_name' => 'Admin',
                'user_email' => 'samueloliver760@gmail.com',
                'user_role_id' => 'R-001',
                'user_password' => bcrypt('admin123'),
                'user_is_suspended' => '0',
                'user_is_activated' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL
            ],
            [
                'user_id' => 'US-000',
                'user_name' => 'Testing student',
                'user_email' => 'testing@students.trimulia.sch.id',
                'user_role_id' => 'R-002',
                'user_password' => bcrypt('student'),
                'user_is_suspended' => '0',
                'user_is_activated' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL
            ],
            [
                'user_id' => 'UT-000',
                'user_name' => 'Testing teacher',
                'user_email' => 'testing@teachers.trimulia.sch.id',
                'user_role_id' => 'R-003',
                'user_password' => bcrypt('teacher'),
                'user_is_suspended' => '0',
                'user_is_activated' => '1',
                'created_at' => Carbon::now(),
                'updated_at' => NULL
            ],
        ];

        foreach ($userData as $key => $val) {
            User::create($val);
        }
    }
}
