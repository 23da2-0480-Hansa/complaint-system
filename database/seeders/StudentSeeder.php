<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('students')->insert([
            'name' => 'Student One',
            'username' => 'student1',
            'password' => 'student123',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}