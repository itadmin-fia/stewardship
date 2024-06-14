<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CatererController;
use App\Http\Controllers\CateringCompanyController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->name('home');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});

Route::get('/admin/categories', [CategoryController::class, 'index'])->middleware(['auth', 'verified'])->name('category.index');
Route::get('/admin/categories/create', [CategoryController::class, 'create'])->middleware(['auth', 'verified'])->name('category.create');
Route::get('/admin/categories/{category}', [CategoryController::class, 'show'])->middleware(['auth', 'verified'])->name('category.show');
Route::get('/admin/categories/{category}/edit', [CategoryController::class, 'edit'])->middleware(['auth', 'verified'])->name('category.edit');
Route::put('/admin/categories/{category}', [CategoryController::class, 'update'])->middleware(['auth', 'verified'])->name('category.update');
Route::post('/admin/categories', [CategoryController::class, 'store'])->middleware(['auth', 'verified'])->name('category.store');
Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])->middleware(['auth', 'verified'])->name('category.destroy');

Route::get('/admin/caterers', [CatererController::class, 'index'])->middleware(['auth', 'verified'])->name('caterer.index');
Route::get('/admin/caterers/create', [CatererController::class, 'create'])->middleware(['auth', 'verified'])->name('caterer.create');
Route::get('/admin/caterers/{caterer}', [CatererController::class, 'show'])->middleware(['auth', 'verified'])->name('caterer.show');
Route::get('/admin/caterers/{caterer}/edit', [CatererController::class, 'edit'])->middleware(['auth', 'verified'])->name('caterer.edit');
Route::put('/admin/caterers/{caterer}', [CatererController::class, 'update'])->middleware(['auth', 'verified'])->name('caterer.update');
Route::post('/admin/caterers', [CatererController::class, 'store'])->middleware(['auth', 'verified'])->name('caterer.store');
Route::delete('/admin/caterers/{caterer}', [CatererController::class, 'destroy'])->middleware(['auth', 'verified'])->name('caterer.destroy');

Route::get('/admin/catering_companies', [CateringCompanyController::class, 'index'])->middleware(['auth', 'verified'])->name('catering_company.index');
Route::get('/admin/catering_companies/create', [CateringCompanyController::class, 'create'])->middleware(['auth', 'verified'])->name('catering_company.create');
Route::get('/admin/catering_companies/{catering_company:slug}', [CateringCompanyController::class, 'show'])->middleware(['auth', 'verified'])->name('catering_company.show');
Route::get('/admin/catering_companies/{catering_company:slug}/edit', [CateringCompanyController::class, 'edit'])->middleware(['auth', 'verified'])->name('catering_company.edit');
Route::put('/admin/catering_companies/{catering_company}', [CateringCompanyController::class, 'update'])->middleware(['auth', 'verified'])->name('catering_company.update');
Route::post('/admin/catering_companies', [CateringCompanyController::class, 'store'])->middleware(['auth', 'verified'])->name('catering_company.store');
Route::delete('/admin/catering_companies/{catering_company}', [CateringCompanyController::class, 'destroy'])->middleware(['auth', 'verified'])->name('catering_company.destroy');

Route::get('/admin/roles', [RoleController::class, 'index'])->middleware(['auth', 'verified'])->name('role.index');
Route::get('/admin/roles/create', [RoleController::class, 'create'])->middleware(['auth', 'verified'])->name('role.create');
Route::get('/admin/roles/{role}', [RoleController::class, 'show'])->middleware(['auth', 'verified'])->name('role.show');
Route::get('/admin/roles/{role}/edit', [RoleController::class, 'edit'])->middleware(['auth', 'verified'])->name('role.edit');
Route::put('/admin/roles/{role}', [RoleController::class, 'update'])->middleware(['auth', 'verified'])->name('role.update');
Route::post('/admin/roles', [RoleController::class, 'store'])->middleware(['auth', 'verified'])->name('role.store');
Route::delete('/admin/roles/{role}', [RoleController::class, 'destroy'])->middleware(['auth', 'verified'])->name('role.destroy');

Route::get('/admin/staff', [StaffController::class, 'index'])->middleware(['auth', 'verified'])->name('staff.index');
Route::get('/admin/staff/create', [StaffController::class, 'create'])->middleware(['auth', 'verified'])->name('staff.create');
Route::get('/admin/staff/{staff}', [StaffController::class, 'show'])->middleware(['auth', 'verified'])->name('staff.show');
Route::get('/admin/staff/{staff}/edit', [StaffController::class, 'edit'])->middleware(['auth', 'verified'])->name('staff.edit');
Route::put('/admin/staff/{staff}', [StaffController::class, 'update'])->middleware(['auth', 'verified'])->name('staff.update');
Route::post('/admin/staff', [StaffController::class, 'store'])->middleware(['auth', 'verified'])->name('staff.store');
Route::delete('/admin/staff/{staff}', [StaffController::class, 'destroy'])->middleware(['auth', 'verified'])->name('staff.destroy');

Route::get('/admin/students', [StudentController::class, 'index'])->middleware(['auth', 'verified'])->name('student.index');
Route::get('/admin/students/create', [StudentController::class, 'create'])->middleware(['auth', 'verified'])->name('student.create');
Route::get('/admin/students/{student}', [StudentController::class, 'show'])->middleware(['auth', 'verified'])->name('student.show');
Route::get('/admin/students/{student}/edit', [StudentController::class, 'edit'])->middleware(['auth', 'verified'])->name('student.edit');
Route::put('/admin/students/{student}', [StudentController::class, 'update'])->middleware(['auth', 'verified'])->name('student.update');
Route::post('/admin/students', [StudentController::class, 'store'])->middleware(['auth', 'verified'])->name('student.store');
Route::delete('/admin/students/{student}', [StudentController::class, 'destroy'])->middleware(['auth', 'verified'])->name('student.destroy');

Route::get('/admin/users', [UserController::class, 'index'])->middleware(['auth', 'verified'])->name('user.index');
Route::get('/admin/users/create', [UserController::class, 'create'])->middleware(['auth', 'verified'])->name('user.create');
Route::get('/admin/users/{user}', [UserController::class, 'show'])->middleware(['auth', 'verified'])->name('user.show');
Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->middleware(['auth', 'verified'])->name('user.edit');
Route::put('/admin/users/{user}', [UserController::class, 'update'])->middleware(['auth', 'verified'])->name('user.update');
Route::post('/admin/users', [UserController::class, 'store'])->middleware(['auth', 'verified'])->name('user.store');
Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->middleware(['auth', 'verified'])->name('user.destroy');
