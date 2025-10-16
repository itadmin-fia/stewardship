<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Category;
use App\Models\Department;
use App\Models\XeroAccount;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

abstract class Controller extends \Illuminate\Routing\Controller
{
    use AuthorizesRequests;

    /**
     * Inherited Base Properties - Static with Reload
     */
    public static function Cache($key, $reload = false){
        $cache = Cache::get('tables');
        if($cache === null)
        {
            $cache = [];
            $cache['statuses'] = Category::where('type', 'status')->select('id', 'name')->get()->toArray();
            $cache['priorities'] = Category::where('type', 'priority')->select('id', 'name')->get()->toArray();
            $cache['departments'] = Department::select('id', 'name')->get()->toArray();
            $cache['xeroAccounts'] = XeroAccount::select('id', 'name')->get()->toArray();
            Cache::put('tables', $cache);
        }
        if($reload)
        {
            switch($key){
                case 'departments':
                    $cache['departments'] = Department::select('id', 'name')->get()->toArray(); break;
                case 'xeroAccounts':
                    $cache['xeroAccounts'] = XeroAccount::select('id', 'name')->get()->toArray(); break;
                default: break;
            }
            Cache::put('tables', $cache);
        }
        return $cache[$key];
    }

    public static function CacheFind($key, $prop, $find){
        $obj = array_column(self::Cache($key), null, $prop)[$find] ?? false;
        return $obj;
    }

    public function User(){
        return Auth::user();
    }
}
