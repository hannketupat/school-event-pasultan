<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->delete();
        
        DB::table('categories')->insert([
            [
                'name' => 'Class Meeting',
                'slug' => 'class-meeting',
                'created_at' => now()
            ],
            [
                'name' => 'Pentas Seni (Pensi)',
                'slug' => 'pensi',
                'created_at' => now()
            ],
            [
                'name' => 'Seminar Teknologi',
                'slug' => 'seminar',
                'created_at' => now()
            ],
        ]);
    }
}
