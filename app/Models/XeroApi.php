<?php

namespace App\Models;

use DateInterval;
use DateTime;
use App\Helpers\CacheHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Http;

class XeroApi extends BaseApi
{
    use HasFactory;

    protected $guarded = [];
    public string $cid;
    public string $secret;
    public string $scopes;
    public string $state;
    public string $redirect;
    public string $token_url;
    public string $api_url;
    public string $auth_url;
    public string $tenant_id;

    // Ensure this model only interacts with Google records
    protected static function booted()
    {
        static::addGlobalScope('api', function ($builder) {
            $builder->where('api', 'xero');
        });

        static::creating(function ($model) {
            $model->api = 'xero';
        });
    }

    public function __construct(array $attributes = array())
    {
        parent::__construct($attributes);

        if(config('app.xero_cid') !== null)
        {
            $this->cid = config('app.xero_cid');
            $this->secret = config('app.xero_secret');
            $this->scopes = config('app.xero_scopes');
            $this->state = config('app.xero_state');
            $this->redirect = config('app.xero_redirect');
            $this->token_url = config('app.xero_token_url');
            $this->api_url = config('app.xero_api_url');
            $this->tenant_id = config('app.xero_tenant_id');
            
            $this->auth_url = config('app.xero_auth_url');

            $this->auth_url = str_replace("{{XERO_CID}}", $this->cid, $this->auth_url);
            $this->auth_url = str_replace("{{XERO_REDIRECT}}", $this->redirect, $this->auth_url);
            $this->auth_url = str_replace("{{XERO_SCOPES}}", $this->scopes, $this->auth_url);
            $this->auth_url = str_replace("{{XERO_STATE}}", $this->state, $this->auth_url);
        }
    }

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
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
        $expire->add(new DateInterval('PT1M'));
        $now = new DateTime();
        if($this->token != null && $this->tenant_id != null)
        {
            if($expire < $now)
            {
                return $this->refresh_token();
            }
            return true;
        }
        return false;
    }

    public function refresh_token()
    {
        $response = Http::asForm()->post($this->token_url , [
            'grant_type' => 'refresh_token',
            'refresh_token' => $this->refresh_token,
            'client_id' => $this->cid,
            'client_secret' => $this->secret,
        ]);

        $this->process_response($response);
    }

    public function get_token(string $code)
    {        
        $response = Http::withHeaders([
            'Authorization' => 'Basic ' . base64_encode($this->cid . ":" . $this->secret)        
        ])->asForm()->post($this->token_url, [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $this->redirect,
        ]);

        return $this->process_response($response);
    }

    private function process_response($response)
    {
        if(!$response->successful())
        {
            return false;
        }
        $expire = new DateTime();
        $expire->add(new DateInterval('PT30M'));
        $refresh_expire = new DateTime();
        $refresh_expire->add(new DateInterval('P60D'));
        $data = $response->json();
        $this->token = $data['access_token'];
        $this->refresh_token = $data['refresh_token'];
        $this->expires = $expire->format('Y-m-d H:i:s');
        $this->refresh_expires = $refresh_expire->format('Y-m-d H:i:s');

        $this->save();
        CacheHelper::CacheObj('xeroApi', false, $this);
        return true;
    }

    public function GET($endpoint)
    {
        $final_url = $this->api_url . $endpoint;
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Xero-Tenant-Id' => $this->tenant_id,
            'Accept' => 'application/json',
        ])->get($final_url);
        return $response->json();
    }

    public function POST($endpoint, $request)
    {
        $final_url = $this->api_url . $endpoint;
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Xero-Tenant-Id' => $this->tenant_id,
            'Accept' => 'application/json',
        ])->post($final_url, $request->object);
        return $response->json();
    }
}