<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\ObjectComment;
use Barryvdh\Debugbar\Facades\Debugbar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class ObjectCommentController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(ObjectComment::class, 'comments');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {      
        $comments = ObjectComment::join('staff', 'object_comments.staff_id', 'staff.id')
            ->when($request->filled('object_type'), fn($q) => $q->where('object_type', '=', $request->object_type))
            ->when($request->filled('object_id'), fn($q) => $q->where('object_id', '=', $request->object_id))
            ->select('object_comments.id', 'object_type', 'object_id', 'comment', 'staff_id', 'object_comments.updated_at')
            ->with('staff:id,first_name,last_name')
            ->orderBy('updated_at', 'desc')
            ->paginate(30)->withQueryString();

        return Inertia::render('ObjectComments/Index', [
            'comments' => $comments,
        ]);
    }
}