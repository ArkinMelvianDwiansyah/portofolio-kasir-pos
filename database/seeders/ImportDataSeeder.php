<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Support\Str;

class ImportDataSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Vitamin Hewan',
            'Pakan Ayam',
            'Pakan Ikan',
            'Obat Hewan',
            'Pupuk',
            'Pakan Burung',
            'Alat Ternak',
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => Str::slug($cat)],
                ['name' => $cat]
            );
        }

        $units = [
            'Bungkus',
            'Kg',
            'Sack',
            'Botol',
            'Pcs',
            'Karton',
            'Dus',
            'Karung',
        ];

        foreach ($units as $unit) {
            Unit::firstOrCreate(
                ['abbreviation' => strtolower($unit)],
                ['name' => $unit]
            );
        }
    }
}
