<?php

namespace App\Helpers;

use App\Http\Controllers\XeroApiController;
use App\Models\Category;
use App\Models\Department;
use App\Models\LeaveType;
use App\Models\XeroAccount;
use App\Models\Notification;
use App\Models\XeroApi;
use App\Models\GoogleApi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CacheHelper
{
    public static int $awaiting_id = -1;
    public static int $approved_id = -1;
    public static int $denied_id = -1;
    public static int $approval_notification_id = -1;
    public static int $draft_id = -1;
    public static int $complete_id = -1;
    public static bool $initialized = false;
    
    /**
     * Returns from cache using the provided key, assumes that the returned object is an array (the most common use case)
     */
    public static function Cache($key, $reload = false, $update = null){
        $out = self::CacheIt($key, $reload, $update);
        if(is_array($out))
            return array_values($out);
        else
            return $out;
    }

    /**
     * Returns from cache using the provided key, can return a single object or array, but doesn't cast for you.
     */
    public static function CacheObj($key, $reload = false, $update = null){
        return self::CacheIt($key, $reload, $update);
    }

    /**
     * Returns an array of objects from cache with the provided key, and assumes you are passing in an array to search on.
     */
    public static function CacheFind($key, $prop, array $find)
    {
        $out = self::CacheSeek($key, $prop, $find);
        if(is_array($out))
            return array_values($out);
        else
            return $out;
    }

    /**
     * Returns a single object from cache with the provided key. You may need to cast the object to predict the results.
     */
    public static function CacheFindObj($key, $prop, $find)
    {
        return self::CacheSeek($key, $prop, $find);
    }

    /**
     * Inherited Base Cache Functionality Cache a key, if cache is null or reload is true, load from below (one point of truth), update if update has a value matched on id.
     */
    public static function CacheIt($key, $reload = false, $update = null){
        $cache = Cache::get($key);
        $ttl = null;
        if($key === 'xeroContacts' && $cache === XeroApi::reAuth)
            $reload = true;
        if($cache === null || $reload)
        {
            switch($key)
            {
                case 'notifications': $cache = Notification::select('id', 'name')->get()->toArray(); break;
                case 'statuses': 
                    $cache = Category::where('type', 'status')->select('id', 'name')->get()->toArray();
                    if(self::$initialized === false)
                    {
                        self::$awaiting_id = CacheHelper::CacheFindObj('statuses', 'name', 'Awaiting Approval')['id']; 
                        self::$approval_notification_id = CacheHelper::CacheFindObj('notifications', 'name', 'Approvals')['id'];
                        self::$complete_id = CacheHelper::CacheFindObj('statuses', 'name', 'Complete')['id'];
                        self::$draft_id = CacheHelper::CacheFindObj('statuses', 'name', 'Draft')['id'];
                        self::$approved_id = CacheHelper::CacheFindObj('statuses', 'name', 'Approved')['id'];
                        self::$denied_id = CacheHelper::CacheFindObj('statuses', 'name', 'Denied')['id'];
                    }
                    break;
                case 'priorities': $cache = Category::where('type', 'priority')->select('id', 'name')->get()->toArray(); break;
                case 'departments': $cache = Department::get(['id', 'name', 'head_id', 'acting_head_id'])->toArray(); break;
                case 'leaveTypes': $cache = LeaveType::whereNull('deleted_at')->get(['id', 'name', 'requires_attachment', 'is_paid', 'allow_negative_balance'])->toArray(); break;
                case 'xeroAccounts': $cache = XeroAccount::get(['id', 'code', 'name', 'department_id', 'used_budget', 'annual_budget', 'pending_budget'])->toArray(); break;
                case 'xeroApi': $cache = XeroApi::first(); break;
                case 'googleApi': $cache = GoogleApi::first(); break;
                case 'xeroContacts': $cache = new XeroApiController()->get_contacts(); $ttl = 300; break;
                case 'deptHeads': $cache = json_decode((string) json_encode(DB::select("CALL sp_get_dept_heads();")), true); break;
                case 'deptUsers': $cache = json_decode((string) json_encode(DB::select("CALL sp_get_dept_users();")), true); break;
                case 'userNotifications': $cache = json_decode((string) json_encode(DB::select("select n.id, n.name, un.user_id from user_notifications un join notifications n ON n.id = un.notification_id")), true); break;
            }
            Cache::put($key, $cache, $ttl);
        }
        if($update !== null)
        {
            if(is_array($cache))
            {
                if(!is_array($update))
                    $update = $update->toArray();
                $index = array_column($cache, 'id');
                $map = array_flip($index);
                $obj = $cache[$map[$update['id']] ?? null] ?? false;
                if($obj !== false)
                    $cache[$map[$update['id']]] = $update;
                else
                    array_push($cache, $update);
            }
            else
            {
                $cache = $update;
            }   
            Cache::put($key, $cache);         
        }
        return $cache;
    }

    /**
     * Quickly look up an object from cache and return it without a database call or having to handle the cache list object.
     */
    public static function CacheSeek($key, $prop, $find){
        if(is_array($find))
        {
            $found = array_filter(self::Cache($key), function($obj) use ($prop, $find) {
                return in_array($obj[$prop], $find);
            });
            if(is_array($found))
                return array_values($found);
            else
                return $found;
        }
        else
        {
            $obj = null;
            $chk = array_column(self::Cache($key), null, $prop);
            if($chk[$find] ?? false)
                $obj = $chk[$find];
            return $obj;
        }
    }

    public static function CacheExclude($key, $prop, $find){
        if(is_array($find))
        {
            $found = array_filter(self::Cache($key), function($obj) use ($prop, $find) {
                return in_array($obj[$prop], $find) === false;
            });
            if(is_array($found))
                return array_values($found);
            else
                return $found;
        }
        else
        {
            $found = array_filter(self::Cache($key), function($obj) use ($prop, $find) {
                return $obj[$prop] !== $find;
            });
            if(is_array($found))
                return array_values($found);
            else
                return $found;
        }
    }

    /**
     * The current user object easily wrapped and accessible.
     */
    public static function User(){
        return Auth::user();
    }
}