<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DBHelper
{
    public static function BulkUpdateTable($table, $updates, $updateColumns, $uniqueBy = 'id')
    {
        if (empty($updates)) {
            return ['updated' => 0];
        }

        $date = Carbon::now()->toDateTimeString();
        $bindings = [];
        
        // Determine if we are dealing with objects or arrays once
        $isObject = is_object($updates[0]);

        foreach ($updates as $row) {
            $record = [];

            // 1. Map the columns you actually want to update
            foreach ($updateColumns as $col) {
                $record[$col] = $isObject ? $row->{$col} : $row[$col];
            }

            // 2. Ensure the unique identifier is included in the record
            // (Upsert requires the unique key to be present in the data array)
            $record[$uniqueBy] = $isObject ? $row->{$uniqueBy} : $row[$uniqueBy];

            // 3. Add Timestamps
            if ($uniqueBy === 'id') {
                $record['updated_at'] = $date;
            } 
            else {
                // Usually, upserts include both for new/existing records
                $record['created_at'] = $date;
                $record['updated_at'] = $date;
            }

            $bindings[] = $record;
        }

        if (!in_array('updated_at', $updateColumns)) {
            $updateColumns[] = 'updated_at';
        }

        // DB::upsert($values, $uniqueBy, $updateColumns)
        $updated = DB::table($table)->upsert($bindings, $uniqueBy, $updateColumns);

        return ['updated' => $updated];
    }

    function array_includes_partial($array, $partial_string) {
        foreach ($array as $string) {
            if (str_contains($string, $partial_string)) {
                return true; // Found a match
            }
        }
        return false; // No match found
    }
}
