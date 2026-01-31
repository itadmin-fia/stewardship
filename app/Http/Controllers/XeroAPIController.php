<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Helpers\CacheHelper;
use App\Models\XeroCredentials;

class XeroAPIController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(XeroCredentials::class, 'xero_account');
    }

    public function xero_auth_request(Request $request)
    {
        $xero_creds = CacheHelper::CacheObj('xeroCreds');

        if(!$xero_creds->is_valid())
            return Inertia::location($xero_creds->auth_url);

        return Inertia::render('XeroAccount/Authorize', [
            'xero_creds' => $xero_creds,
        ]);
    }

    public function xero_auth(Request $request)
    {
        $ret_code = $request['code'];
        $ret_scopes = $request['scope'];
        $ret_state = $request['state'];
        $xero_creds = CacheHelper::CacheObj('xeroCreds');

        if($ret_scopes == $xero_creds->scopes && $ret_state == $xero_creds->state)
        {
            $xero_creds->get_token($ret_code);
        }

        return to_route('xero_api.auth');
    }

    public function xero_refresh(Request $request)
    {
        $xero_creds = CacheHelper::CacheObj('xeroCreds');
        if($xero_creds->refresh_token !== null)
            $xero_creds->refresh_token();

        return $xero_creds;
    }

    public function show(string $endpoint, Request $request)
    {
        $xero_creds = CacheHelper::CacheObj('xeroCreds');
        $api_data = [];
        if($xero_creds->is_valid())
        {
            $api_data = $xero_creds->GET($endpoint . $request['options']);
        }
        return ['api_data' => $api_data];
    }

    public function update(string $endpoint, Request $request)
    {
        $xero_creds = CacheHelper::CacheObj('xeroCreds');
        $api_data = [];
        if($xero_creds->is_valid())
        {
            $api_data = $xero_creds->POST($endpoint . $request['options'], $request);
        }
        return ['api_data' => $api_data];        
    }
}