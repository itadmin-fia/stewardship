<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Helpers\CacheHelper;
use App\Models\GoogleApi;

class GoogleApiController extends Controller
{
    public function __construct()
    {
        // Authorizes actions against the GoogleApi model policy
        $this->authorizeResource(GoogleApi::class, 'google_api');
    }

    /**
     * Redirects the user to Google's OAuth screen or shows authorization status.
     */
    public function google_auth_request(Request $request)
    {
        $google_api = CacheHelper::CacheObj('googleApi');
        $root_folder_id = config('app.gogl_root_folder_id'); 
        $valid = $google_api->is_valid();

        if ($valid === false || $valid === GoogleApi::reAuth) {
            return Inertia::location($google_api->auth_url);
        }

        return Inertia::render('Google/Authorize', [
            'google_api' => $google_api,
            'root_folder_id' => $root_folder_id
        ]);
    }

    /**
     * Handles the callback from Google OAuth.
     */
    public function google_auth(Request $request)
    {
        $ret_code = $request['code'];
        $ret_scopes = $request['scope']; // Google returns space-separated scopes
        $ret_state = $request['state'];
        
        $google_api = CacheHelper::CacheObj('googleApi');

        // Note: Google scopes returned in the callback might be decoded or slightly 
        // formatted differently than the request; usually a direct comparison works 
        // if the state also matches.
        if ($ret_scopes == $google_api->scopes && $ret_state == $google_api->state) {
            $google_api->get_token($ret_code);
        }

        return to_route('google_api.auth');
    }

    /**
     * Manually triggers a token refresh.
     */
    public function google_refresh(Request $request)
    {
        $google_api = CacheHelper::CacheObj('googleApi');
        
        if ($google_api->refresh_token !== null) {
            $google_api->refresh_token();
        }

        return $google_api;
    }

    /**
     * GET method for Google Services (Calendar, Drive, Sheets).
     */
    public function show(GoogleApi $google_api, Request $request)
    {
        $service = (int) $request['service']; // e.g., GoogleApi::DRIVE
        $endpoint = $request['endpoint'];
        $api_data = [];
        $api_data = $google_api->GET($service, $endpoint . $request['options']);

        if($api_data === GoogleApi::reAuth)
            return to_route('google_api.auth');

        return ['api_data' => $api_data];
    }

    /**
     * POST method for Google Services (Calendar, Drive, Sheets).
     */
    public function update(GoogleApi $google_api, Request $request)
    {
        $service = (int) $request['service'];
        $endpoint = $request['endpoint'];
        $api_data = [];
        $api_data = $google_api->POST($service, $endpoint . $request['options'], $request);
        
        if($api_data === GoogleApi::reAuth)
            return to_route('google_api.auth');

        return ['api_data' => $api_data];        
    }

    public function school_calendar(Request $request)
    {
        return Inertia::render('Google/Calendar', []);
    }
}