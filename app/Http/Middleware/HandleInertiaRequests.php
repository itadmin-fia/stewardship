<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;
use App\Helpers\CacheHelper;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        // Check if the static property is unset/null
        if (!CacheHelper::$initialized) {        
            CacheHelper::Cache('notifications');    
            CacheHelper::Cache('status');
            CacheHelper::$initialized = true;
        }

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $request->user()?->load('role'),
            ],
            'version' => config('app.version'),
            'ziggy' => function () use ($request) {
                return array_merge((new Ziggy)->toArray(), [
                    'location' => $request->url(),
                ]);
            },
            'flash' => [
                'status' => [
                    'time' => now()->timestamp,
                    'message' => fn () => $request->session()->get('status')
                ],
                'error' => [
                    'time' => now()->timestamp,
                    'message' => fn () => $request->session()->get('error')
                ],
                'success' => [
                    'time' => now()->timestamp,
                    'message' => fn () => $request->session()->get('success')
                ],
                'id' => $request->session()->get('id'),
            ],
            'modal' => fn () => $request->session()->get('modal'),
        ]);
    }
}
