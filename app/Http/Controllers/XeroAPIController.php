<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Helpers\CacheHelper;
use App\Models\XeroApi;

class XeroApiController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(XeroApi::class, 'xero_api');
    }

    public function xero_auth_request(Request $request)
    {
        $xero_api = CacheHelper::CacheObj('xeroApi');
        $valid = $xero_api->is_valid();

        if($valid === false || $valid === XeroApi::reAuth)
            return Inertia::location($xero_api->auth_url);

        return Inertia::render('XeroAccount/Authorize', [
            'xero_api' => $xero_api,
        ]);
    }

    public function xero_auth(Request $request)
    {
        $ret_code = $request['code'];
        $ret_scopes = $request['scope'];
        $ret_state = $request['state'];
        $xero_api = CacheHelper::CacheObj('xeroApi');

        if($ret_scopes == $xero_api->scopes && $ret_state == $xero_api->state)
        {
            $xero_api->get_token($ret_code);
        }

        return to_route('xero_api.auth');
    }

    public function xero_refresh(Request $request)
    {
        $xero_api = CacheHelper::CacheObj('xeroApi');
        if($xero_api->refresh_token !== null)
            $xero_api->refresh_token();

        return $xero_api;
    }

    public function show(XeroApi $xero_api, Request $request)
    {
        $endpoint = $request['endpoint'];
        $api_data = [];
        $api_data = $xero_api->GET($endpoint . $request['options']);
        if($api_data === XeroApi::reAuth)
            return to_route('xero_api.auth');

        return ['api_data' => $api_data];
    }

    public function get_contacts()
    {
        $xero_api = CacheHelper::CacheObj('xeroApi');
        $endpoint = 'Contacts?where=IsSupplier%3D%3DTrue';
        $api_data = [];
        $contacts = [];
        $api_data = $xero_api->GET($endpoint);

        if (isset($api_data['Contacts'])) 
        {
            foreach($api_data['Contacts'] as $contact)
            {
                array_push($contacts, [
                    'contact_id' => $contact['ContactID'],
                    'name' => $contact['Name'],
                    'contact_status' => $contact['ContactStatus'] === 'ACTIVE' ? true : false,
                ]);
            }
        }

        usort($contacts, function($a, $b)
        {
            return strcmp($a['name'], $b['name']);
        });   
        if($api_data === XeroApi::reAuth)
            $contacts = XeroApi::reAuth;
        
        return $contacts;
    }

    public function update(XeroApi $xero_api, Request $request)
    {
        $endpoint = $request['endpoint'];
        $api_data = [];
        $api_data = $xero_api->POST($endpoint . $request['options'], $request);
        if($api_data === XeroApi::reAuth)
            return to_route('xero_api.auth');

        return ['api_data' => $api_data];        
    }
}