<?php

namespace App\Helpers;

use App\Models\Dose;
use App\Models\XeroCredentials;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Http;

class XeroHelper
{
    public static function Token()
    {
        $authToken = CacheHelper::Cache('xero_auth_token');
        if($authToken === null)
        {
            $authToken = self::OAuth();
        }
        else
        {
            $authToken = self::RefreshToken($authToken);
        }
    }
    
    public static function APIGET(string $endpoint, string $payload)
    {
        $authToken = CacheHelper::CacheObj('xero_creds');
        if($authToken->is_valid())
        {
            
        }
    }

    private static function RefreshToken(string $token)
    {

    }

    private static function OAuth()
    {
        $xero_cid = config('XERO_CID');
        $xero_redirect = config('XERO_REDIRECT');
        $xero_scopes = config('XERO_SCOPES');
        $xero_state = config('XERO_STATE');
        $auth_url = config('XERO_AUTH_URL');

        $auth_url = str_replace("{{XERO_CID}}", $xero_cid, $auth_url);
        $auth_url = str_replace("{{XERO_REDIRECT}}", $xero_redirect, $auth_url);
        $auth_url = str_replace("{{XERO_SCOPES}}", $xero_scopes, $auth_url);
        $auth_url = str_replace("{{XERO_STATE}}", $xero_state, $auth_url);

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