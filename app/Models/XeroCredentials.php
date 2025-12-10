<?php

namespace App\Models;

use DateInterval;
use DateTime;
use Exception;
use App\Helpers\CacheHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Http;

class XeroCredentials extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function __construct(array $attributes = array())
    {
        parent::__construct($attributes);

        $this->cid = config('xero_cid');
        $this->secret = config('xero_secret');
        $this->scopes = config('xero_scopes');
        $this->state = config('xero_state');
        $this->redirect = config('xero_redirect');
        $this->token_url = config('xero_token_url');
        $this->api_url = config('xero_api_url');
        
        $auth_url = config('xero_auth_url');

        $auth_url = str_replace("{{XERO_CID}}", $this->cid, $auth_url);
        $auth_url = str_replace("{{XERO_REDIRECT}}", $this->redirect, $auth_url);
        $auth_url = str_replace("{{XERO_SCOPES}}", $this->scopes, $auth_url);
        $auth_url = str_replace("{{XERO_STATE}}", $this->state, $auth_url);

        $this->auth_url = $auth_url;
    }
    
    protected $fillable = [
        'token',
        'refresh_token',
        'expires',
    ];

    public function is_valid()
    {
        $expire = new DateTime($this->expires);
        $expire->add(new DateInterval('PT1M'));
        $now = new DateTime();
        if($this->token != null)
        {
            if($expire < $now)
                $this->refresh_token();
            return true;
        }
        return false;
    }

    private function refresh_token()
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json'
        ])->post($this->token_url , [
            'grant_type' => 'refresh_token',
            'refresh_token' => $this->refresh_token,
            'client_id' => $this->cid,
            'client_secret' => $this->secret,
        ]);

        if(!$response->successful())
        {
            throw new Exception(response()->json([], $response->status()));
        }
        $this->token = $response['token'];
        $this->refresh_token = $response['refresh_token'];
        $this->expires = $response['expires'];

        $this->save();
        CacheHelper::CacheObj('xeroCreds', false, $this);
    }
}