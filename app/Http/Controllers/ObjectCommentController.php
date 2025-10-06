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
        $comments = ObjectComment::join('users as user', 'object_comments.user_id', 'user.id')
            ->when($request->filled('object_type'), fn($q) => $q->where('object_type', '=', $request->object_type))
            ->when($request->filled('object_id'), fn($q) => $q->where('object_id', '=', $request->object_id))
            ->select('object_comments.id', 'object_type', 'object_id', 'comment', 'user_id', 'object_comments.updated_at')
            ->with('user:id,first_name,last_name')
            ->orderBy('updated_at', 'asc')
            ->paginate(50)->withQueryString();

        return response()->json([
            'success' => true,
            'message' => 'Returning comments for object',
            'comments' => $comments
            ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'object_type' => 'required|string|max:255',   
            'object_id' => 'required|int',                     
            'user_id' => 'required|int',
            'comment' => 'required|string|max:255',            
        ]);
        
        ObjectComment::create([            
            'object_type' => $request->object_type,
            'object_id' => $request->object_id,
            'user_id' => $request->user_id,
            'comment' => $request->comment,
        ]);

        response()->json([
            'success' => true,
            'message' => 'Created new comment'
            ], 200);
    }
}