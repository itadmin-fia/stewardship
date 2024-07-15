<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Inertia\Inertia;

class FailedJobController extends Controller
{
   
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'id');
        $sort_direction = $request->input('sort_direction', 'desc');
        
        $jobs = DB::table('failed_jobs')
            ->orderBy($sort, $sort_direction)
            ->paginate(30);

        return Inertia::render('FailedJob/Index', [
            'jobs' => $jobs
        ]);
    }

    public function update($uuid)
    {        
        Artisan::call("queue:retry {$uuid}");

        return back();
    }

    public function destroy($id)
    {
        DB::table('failed_jobs')->where('id', $id)->delete();

        return back();
    }

    
}
