<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodOrderSeeder extends Seeder
{
    public function run(): void
    {
   
        foreach ([
            'customers', 'restaurants', 'discounts', 'menus', 'restaurant_menu',
            'orders', 'order_items', 'kitchen_logs',
        ] as $table) {
            $this->load($table, $table . '.csv');
        }
    }

    private function load(string $table, string $file): void
    {
        $path = database_path('seeders/data/' . $file);
        if (!is_file($path)) {
            $this->command->warn("Dilewati, file tidak ada: {$file}");
            return;
        }

        $h = fopen($path, 'r');
        $cols = fgetcsv($h, 0, ',', '"', '');
        $batch = [];
        $count = 0;
        while (($row = fgetcsv($h, 0, ',', '"', '')) !== false) {
            if (count($row) !== count($cols)) {
                continue;
            }
            $batch[] = array_map(fn ($v) => $v === '' ? null : $v, array_combine($cols, $row));
            $count++;
            if (count($batch) === 500) {
                DB::table($table)->insertOrIgnore($batch);
                $batch = [];
            }
        }
        if ($batch) {
            DB::table($table)->insertOrIgnore($batch);
        }
        fclose($h);
        $this->command->info("{$table}: {$count} baris dibaca");
    }
}
