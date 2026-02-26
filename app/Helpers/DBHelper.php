<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DBHelper
{
    public static function BulkUpdateTable($table, $updates, $updateColumns, $uniqueBy = 'id')
    {
        $date = Carbon::now()->toDateTimeString();
        $columns = [];
        $type = 0;
        if(is_object($updates[0]))
        {
            $type = 1;
            $columns = get_object_vars($updates[0]);
        }
        else if(is_array($updates[0]))
        {
            $type = 2;
            $columns = array_keys($updates[0]);
        }
        $columns = array_intersect($columns, $updateColumns);
        $bindings = [];
        foreach($updates as $row)
        {
            $record = [];
            foreach($columns as $col)
            {                
                switch($type)
                {
                    case 1: $record[$col] = $row->col; break;
                    case 2: $record[$col] = $row[$col]; break;
                }                
            }
            if($uniqueBy === 'id')
                $record['updated_at'] = $date;
            else
                $record['created_at'] = $date;
            array_push($bindings, $record);
        }

        $updated = DB::table($table)->upsert($bindings, $uniqueBy, $columns);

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
