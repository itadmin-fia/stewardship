<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DBHelper
{
    public static function BulkUpdateTable($table, $updates, $updateColumns)
    {
        $date = Carbon::now()->toDateTimeString();
        $sqlQuery = "";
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
        foreach($updates as $row)
        {
            $sqlQuery .= "UPDATE `" . $table . "` SET `";
            foreach($columns as $col)
            {                
                if($col != 'id')
                {
                    if($type == 1)
                        $sqlQuery .= $col . "` = '" . $row->$col . "', `";
                    else if($type == 2)
                        $sqlQuery .= $col . "` = '" . $row[$col] . "', `";                    
                }
            }
            if($type == 1)
                $sqlQuery .= "updated_at` = '" . $date . "' WHERE `" . $table . "`.`id` = " . $row->id . ";\r\n";
            else if($type == 2)
                $sqlQuery .= "updated_at` = '" . $date . "' WHERE `" . $table . "`.`id` = " . $row['id'] . ";\r\n";
        }

        return $sqlQuery;
    }
}
