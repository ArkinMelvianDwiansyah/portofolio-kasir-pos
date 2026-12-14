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
            ['name' => 'Vitamin Hewan', 'icon' => 'pill'],
            ['name' => 'Pakan Ayam', 'icon' => 'package'],
            ['name' => 'Pakan Ikan', 'icon' => 'fish'],
            ['name' => 'Obat Hewan', 'icon' => 'pill'],
            ['name' => 'Pupuk', 'icon' => 'sprout'],
            ['name' => 'Pakan Burung', 'icon' => 'paw'],
            ['name' => 'Alat Ternak', 'icon' => 'wrench'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => Str::slug($cat['name'])],
                ['name' => $cat['name'], 'icon' => $cat['icon']]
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
