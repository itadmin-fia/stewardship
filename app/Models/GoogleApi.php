<?php

namespace App\Models;

use DateInterval;
use DateTime;
use App\Helpers\CacheHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\Auth;

class GoogleApi extends BaseApi
{
    use HasFactory;

// Enumerators for the API array keys
    const CALENDAR = 0;
    const DRIVE = 1;
    const SHEETS = 2;

    const reAuth = [['GoogleAuthorize' => 'true']];

    protected $guarded = [];
    public string $cid;
    public string $secret;
    public string $scopes;
    public string $state;
    public string $redirect;
    public string $token_url;
    public string $auth_url;    
    public string $data_sheet_id;
    public array $api_urls = [];

    // Ensure this model only interacts with Google records
    protected static function booted()
    {
        static::addGlobalScope('api', function ($builder) {
            $builder->where('api', 'google');
        });

        static::creating(function ($model) {
            $model->api = 'google';
        });
    }

    public function __construct(array $attributes = array())
    {
        parent::__construct($attributes);

        if(config('app.gogl_cid') !== null)
        {
            $this->cid = config('app.gogl_cid');
            $this->secret = config('app.gogl_secret');
            $this->scopes = config('app.gogl_scopes');
            $this->state = config('app.gogl_state');
            $this->redirect = config('app.gogl_redirect');
            $this->token_url = config('app.gogl_token_url');
            $this->auth_url = config('app.gogl_auth_url');
            $this->data_sheet_id = config('app.gogl_data_sheet_id');
            
            // Assigning values to the array using the enumerators
            $this->api_urls[self::CALENDAR] = config('app.gogl_calendar_api_url');
            $this->api_urls[self::DRIVE]    = config('app.gogl_drive_api_url');
            $this->api_urls[self::SHEETS]   = config('app.gogl_sheets_api_url');

            $this->auth_url = str_replace("{{GOGL_CID}}", $this->cid, $this->auth_url);
            $this->auth_url = str_replace("{{GOGL_REDIRECT}}", $this->redirect, $this->auth_url);
            $this->auth_url = str_replace("{{GOGL_SCOPES}}", urlencode($this->scopes), $this->auth_url);
            $this->auth_url = str_replace("{{GOGL_STATE}}", $this->state, $this->auth_url);
        }
    }

    protected $appends = [
        'valid'
    ];

    public function getValidAttribute()
    {
        return $this->is_valid();
    }

    public function is_valid()
    {
        $expire = new DateTime($this->expires);
        // Add a small buffer for network latency
        $expire->add(new DateInterval('PT1M'));
        $now = new DateTime();
        
        try
        {
            if($this->token != null)
            {
                if($expire < $now)
                {
                    return $this->refresh_token();
                }
                return true;
            }
        }
        catch(Exception $e)
        {
            Log::error('GoogleAPI Failure - is_valid()', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
        }
        return $this->refresh_token();
    }

    public function refresh_token()
    {
        $response = Http::asForm()->post($this->token_url , [
            'grant_type' => 'refresh_token',
            'refresh_token' => $this->refresh_token,
            'client_id' => $this->cid,
            'client_secret' => $this->secret,
        ]);

        return $this->process_response($response);
    }

    public function get_token(string $code)
    {        
        // Google expects parameters as form data for the initial exchange
        $response = Http::asForm()->post($this->token_url, [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'client_id' => $this->cid,
            'client_secret' => $this->secret,
            'redirect_uri' => $this->redirect,
        ]);

        return $this->process_response($response);
    }

    private function process_response($response)
    {
        $data = $response->json();

        if (isset($data['error']) && $data['error'] === 'invalid_grant') 
        {
            if(Auth::user()->admin || Auth::user()->role->permissions['google_services'] ?? 0 >= 4)
                return $this::reAuth;
            else
                return false;
        }
        if(!$response->successful())
        {
            return false;
        }
        
        // Google access tokens usually expire in 3600 seconds (1 hour)
        $expires_in = $data['expires_in'] ?? 3600;
        $expire = new DateTime();
        $expire->add(new DateInterval('PT' . $expires_in . 'S'));
        
        // Google Refresh tokens don't usually provide an expiry; 
        // they last until revoked. Setting a long default.
        $refresh_expire = new DateTime();
        $refresh_expire->add(new DateInterval('P1Y'));

        $this->token = $data['access_token'];
        
        // Google only sends a refresh_token on the FIRST authorization.
        // We only update it if it's present in the response.
        if (isset($data['refresh_token'])) {
            $this->refresh_token = $data['refresh_token'];
        }

        $this->expires = $expire->format('Y-m-d H:i:s');
        $this->refresh_expires = $refresh_expire->format('Y-m-d H:i:s');

        $this->save();
        CacheHelper::CacheObj('googleApi', false, $this);
        return true;
    }

    /**
     * GET method specifying which Google Service to call. Use GoogleApi::DRIVE for drive, etc.
     */
    public function GET(int $service, string $endpoint)
    {
        $valid = $this->is_valid();
        if($valid)
        {
            if (!isset($this->api_urls[$service])) {
                return false;
            }

            try
            {
                $final_url = $this->api_urls[$service] . $endpoint;
                
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->token,
                    'Accept' => 'application/json',
                ])->get($final_url);
                
                $data = $response->json();
                if (is_null($data)) {
                    $data = [
                        'message' => $response->reason() ?: 'No response body returned from API.',
                        'status' => $response->status(),
                    ];
                }

                return $data;
            }
            catch(Exception $e)
            {
                Log::error('GoogleAPI Failure - GET ' . $endpoint, [
                    'message' => $e->getMessage(),
                    'trace'   => $e->getTraceAsString(),
                ]);
                return [];
            }
        }
        else if($valid === $this::reAuth)
            return $this::reAuth;
        else
            return [];
    }

    /**
     * Generic POST for Google APIs.
     */
    public function POST(int $service, string $endpoint, $request)
    {
        $valid = $this->is_valid();
        if($valid)
        {
            if (!isset($this->api_urls[$service])) {
                return false;
            }

            try
            {
                $final_url = $this->api_urls[$service] . $endpoint;

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->token,
                    'Accept' => 'application/json',
                ])->post($final_url, $request->object);

                $data = $response->json();
                if (is_null($data)) {
                    $data = [
                        'message' => $response->reason() ?: 'No response body returned from API.',
                        'status' => $response->status(),
                    ];
                }

                return $data;
            }
            catch(Exception $e)
            {
                Log::error('GoogleAPI Failure - POST ' . $endpoint, [
                    'message' => $e->getMessage(),
                    'trace'   => $e->getTraceAsString(),
                ]);
                return [];
            }
        }
        else if($valid === $this::reAuth)
            return $this::reAuth;
        else
            return [];
    }

    /**
     * Generic PUT for Google APIs.
     */
    public function PUT(int $service, string $endpoint, $request)
    {
        $valid = $this->is_valid();
        if($valid)
        {
            if (!isset($this->api_urls[$service])) {
                return false;
            }

            try
            {
                $final_url = $this->api_urls[$service] . $endpoint;

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->token,
                    'Accept' => 'application/json',
                ])->put($final_url, $request->object);

                $data = $response->json();
                if (is_null($data)) {
                    $data = [
                        'message' => $response->reason() ?: 'No response body returned from API.',
                        'status' => $response->status(),
                    ];
                }

                return $data;
            }
            catch(Exception $e)
            {
                Log::error('GoogleAPI Failure - PUT ' . $endpoint, [
                    'message' => $e->getMessage(),
                    'trace'   => $e->getTraceAsString(),
                ]);
                return [];
            }
        }
        else if($valid === $this::reAuth)
            return $this::reAuth;
        else
            return [];
    }
}