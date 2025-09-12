<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Family;
use App\Models\MealType;
use App\Models\MenuItem;
use App\Models\Notification;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Student::class, 'student');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'first_name');
        $sort_direction = $request->input('sort_direction', 'asc');
        $page = $request->query('page', 1);
        session()->put('currentPage', $page);
        
        $students = Student::leftJoin('categories', 'students.category_id', 'categories.id')
            ->when($request->filled('name'), fn($q) => $q->where('first_name', 'LIKE', '%' . $request->name . '%')->orWhere('last_name', 'LIKE', '%' . $request->name . '%'))
            ->when($request->filled('student_number'), fn($q) => $q->where('student_number', 'LIKE', '%' . $request->email . '%'))
            ->when($request->filled('category'), fn($q) => $q->where('category_id', $request->category))
            ->select('students.id', 'students.first_name', 'students.last_name', 'students.student_number', 'students.category_id', 'categories.name as category_name')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();
        
        return Inertia::render('Student/Index', [
            'students' => $students,
            'categories' => fn() => Category::where('type', 'student')->select('id', 'name', 'code')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {       
        return Inertia::render('Student/Create', [
            'categories' => fn() => Category::where('type', 'student')->select('id', 'name', 'code')->get(),
            'meal_types' => MealType::select('id', 'name', 'code', 'price')->get(),
            'notifications' => Notification::select('id', 'name')->orderBy('name', 'asc')->get(),
            'meat_types' => MenuItem::MEAT_TYPES,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'category_id' => 'required',
            'student_number' => 'nullable|string|max:255|unique:'.Student::class,
            'email' => 'required_if_accepted:user|nullable|string|email|max:255|unique:'.User::class,
            'family_id' => 'required_if_declined:new_family'
        ]);

        $family = $request->new_family 
            ? Family::create(['name' => $request->last_name])
            : Family::find($request->family_id);
        
        $student = Student::create([
            'student_number' => $request->student_number,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'category_id' => $request->category_id,
            'family_id' => $family->id,
            'meal_type_id' => $request->meal_type_id,
            'disabled_meats' => $request->disabled_meats,
        ]);

        if($request->user)
        {
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => User::generateHashedPassword(),
                'family_id' => $family->id,
                'student_id' => $student->id,
            ]);

            $user->notifications()->sync($request->notifications);
        }

        session()->flash('success', "{$student->first_name} was created");
        
        return to_route('student.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return Inertia::render('Student/Show', [
            'student' => $student->load('category:id,name,code', 'family:id,name', 'family.students:id,first_name,last_name,family_id', 'family.guardians:id,first_name,last_name,family_id')
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {   
        return Inertia::render('Student/Edit', [
            'student' => $student->load('user'),
            'categories' => fn() => Category::where('type', 'student')->select('id', 'name', 'code')->get(),
            'meal_types' => MealType::select('id', 'name', 'code', 'price')->get(),
            'notifications' => Notification::select('id', 'name')->orderBy('name', 'asc')->get(),
            'meat_types' => MenuItem::MEAT_TYPES,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'category_id' => 'required',
            'student_number' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('students')->ignore($student->id),
            ],
            'email' => 'required_if_accepted:user|nullable|string|email|max:255|unique:'.User::class,
        ]);
        
        $student->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'student_number' => $request->student_number,
            'category_id' => $request->category_id,
            'meal_type_id' => $request->meal_type_id,
            'disabled_meats' => $request->disabled_meats,
        ]);

        if($request->user)
        {
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => User::generateHashedPassword(),
                'family_id' => $student->family_id,
                'student_id' => $student->id,
            ]);

            $user->notifications()->sync($request->notifications);
        }

        session()->flash('success', "{$student->first_name}'s record was updated");

        return to_route('student.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Student $student)
    {
        $first_name = $student->first_name;
        
        $student->delete();

        session()->flash('success', "Student {$first_name} was deleted");
        
        return to_route('student.index');
    }
}
