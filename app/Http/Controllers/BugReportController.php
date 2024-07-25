<?php

namespace App\Http\Controllers;

use App\Models\Dose;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Http;

class BugReportController extends Controller
{
    
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required'
        ]);

        $name = config('app.name') . " " . now()->format('d/m/Y H:i');

        $description = "{$request->description}\n\n___________\n{$request->name}\n{$request->email}";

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