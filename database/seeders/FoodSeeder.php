<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodSeeder extends Seeder
{
    public function run(): void
    {

        $this->load('restaurants',  'restaurants_new.csv',  ['restaurant_id', 'name', 'subzone'],           withTimestamps: true);
        $this->load('menu_items',   'menu_items_new.csv',   ['item_id', 'name'],                            withTimestamps: true);
        $this->load('customers',    'customers_new.csv',    ['customer_id', 'name'],                        withTimestamps: true);
        $this->load('discounts',    'discounts_new.csv',    ['discount_id', 'discount_construct'],           withTimestamps: true);
        $this->load('orders',       'orders_new.csv',       ['order_id', 'discount_id', 'customer_id', 'restaurant_id', 'order_type', 'order_placed_at', 'bill_subtotal', 'packaging_charges', 'discount_amount', 'total'], withTimestamps: true);
        $this->load('order_items',  'order_items_new.csv',  ['order_id', 'item_id', 'quantity', 'item_price'], withTimestamps: false);
        $this->load('kitchen_logs', 'kitchen_logs_new.csv', ['order_id', 'wait_time_minutes', 'order_ready_marked'], withTimestamps: true);
    }

    private function load(string $table, string $file, array $cols, bool $withTimestamps): void
    {
        $path = database_path('seeders/data/' . $file);
        $h    = fopen($path, 'r');
        fgetcsv($h); 
        $rows = [];
        while (($row = fgetcsv($h)) !== false) {
            $data = array_combine($cols, $row);
            if ($withTimestamps) {
                $data['created_at'] = now();
                $data['updated_at'] = now();
            }
            $rows[] = $data;
        }
        fclose($h);

        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table($table)->insertOrIgnore($chunk);
        }
        $this->command->info("{$table}: " . count($rows) . ' baris');
    }
}
