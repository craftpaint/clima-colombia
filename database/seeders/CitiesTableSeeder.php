<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitiesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('cities')->insert([
            ['name'=>'Bogotá','lat'=>4.7110000,'lon'=>-74.0721000,'image_path'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Medellín','lat'=>6.2442000,'lon'=>-75.5812000,'image_path'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Cali','lat'=>3.4516000,'lon'=>-76.5320000,'image_path'=>null,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
