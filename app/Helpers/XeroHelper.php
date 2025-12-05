<?php

namespace App\Helpers;

use App\Models\Dose;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Http;

class XeroHelper
{    
    public static function APIGET(string $endpoint, string $payload)
    {
        $authToken = CacheHelper::Cache('xero_auth_token');
        if($authToken === null)
        {
            $auth_response = self::OAuth();
        }
    }

    private static function OAuth()
    {
        $xero_cid=config('xero_cid');
        $xero_secret=config('xero_secret');
        $xero_user=config('xero_user');
        $xero_pw=config('xero_pw');
        $response = Http::withHeaders([
            'Accept' => 'application/json'
        ])->post('https://api.trello.com/1/cards' , [
            'idList' => config('trello.bug_list_id'),
            'key' => config('trello.api_key'),
            'token' => config('trello.token'),
            'pos' => 'top',
            'urlSource' => config('app.url'),
            'name' => $name,
            'desc' => $description,
            'idMembers' => [config('trello.member_id')],
            'due' => now()->addDay()->addMinute()->toISOString()

        ]);

        if(!$response->successful())
        {
            return response()->json([], $response->status());
        }
        return response()->json([], 200);
    }
}