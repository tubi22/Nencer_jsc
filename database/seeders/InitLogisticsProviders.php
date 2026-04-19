<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InitLogisticsProviders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $providers = [];
        //Query builders sẽ dich thành lệnh SQL và thục thi trực tiếp cho nên tốc độ xử lý nhanh
        for ($i = 1; $i <= 3; $i++){
            $providers[] = [
            'name'       => 'Logistics Providers'. $i,
            'cost'       => rand(100,999),
            'created_at' => Carbon::now(), // lay thoi diem hien tai
            'updated_at' => Carbon::now()
            ];
        }
        DB::table('logistics_providers')->insert($providers);
    }
}