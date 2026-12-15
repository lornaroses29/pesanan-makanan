<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class Code
{
    // Membuat kode berikutnya, misalnya C101 atau M052
    public static function next(string $prefix, string $table, string $column): string
    {
        $row = DB::table($table)
            ->selectRaw("MAX(CAST(SUBSTRING({$column}, ?) AS UNSIGNED)) AS m", [strlen($prefix) + 1])
            ->first();

        return $prefix . str_pad((string) (((int) ($row->m ?? 0)) + 1), 3, '0', STR_PAD_LEFT);
    }
}
