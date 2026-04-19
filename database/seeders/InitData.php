<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InitData extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // InitData for account admin.
        //Insert to database using Facade/DB.
        $timeNow = Carbon::now();
        //Query builders sẽ dich thành lệnh SQL và thục thi trực tiếp cho nên tốc độ xử lý nhanh
        DB::table('users')->insert([
            'email'      => 'admin@gmail.com',
            'password'   => Hash::make('12345678'), // hash password to SHA
            'role'       => 1,
            'storage_id' => 0,
            'created_at' => $timeNow, // lay thoi diem hien tai
            'updated_at' => $timeNow
        ]);

        
    }
}
