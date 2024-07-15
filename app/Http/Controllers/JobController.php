<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class JobController extends Controller
{
   
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'id');
        $sort_direction = $request->input('sort_direction', 'desc');
        
        $jobs = DB::table('jobs')
            ->orderBy($sort, $sort_direction)
            ->paginate(30);

        return Inertia::render('Job/Index', [
            'jobs' => $jobs
        ]);
    }

    
}
