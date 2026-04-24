<?php

use App\Http\Controllers\ObjectAttachmentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CatererController;
use App\Http\Controllers\CateringCompanyController;
use App\Http\Controllers\CustomUserProfileController;
use App\Http\Controllers\DailyMealOrderController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DepartmentStaffController;
use App\Http\Controllers\FailedJobController;
use App\Http\Controllers\FamilyBlockController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\FamilyGuardianController;
use App\Http\Controllers\FamilyStaffController;
use App\Http\Controllers\FamilyStudentController;
use App\Http\Controllers\GoogleApiController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\MealOrderController;
use App\Http\Controllers\MealTypeController;
use App\Http\Controllers\MenuCatererNotificationController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MenuFamilyNotificationController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\MenuOrderController;
use App\Http\Controllers\MenuPdfController;
use App\Http\Controllers\MenuReportController;
use App\Http\Controllers\MenuStaffCreditsController;
use App\Http\Controllers\ObjectCommentController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseOrderApprovalController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SelectedMenuItemFinalizeController;
use App\Http\Controllers\SelectedMenuItemReportController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TodaysMealOrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserMealOrderController;
use App\Http\Controllers\UserMenuOrderController;
use App\Http\Controllers\XeroAccountController;
use App\Http\Controllers\XeroApiController;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\RequiresFamily;
use App\Http\Middleware\RestrictMenuOrderToFamily;
use App\Http\Middleware\UnblockedFamily;
use App\Models\Family;
use App\Models\Guardian;
use App\Models\Guest;
use App\Models\Notification;
use App\Models\SelectedMenuItem;
use App\Models\Staff;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Support\Facades\Artisan;

Route::get('/debug-clear-cache', function () {
    Artisan::call('optimize:clear');
    return 'Cache cleared successfully via web route!';
});

Route::get('/user/profile', [CustomUserProfileController::class, 'show'])->middleware(['auth', 'verified'])->name('profile.show');

Route::get('/', function (Request $request) {

    $date = $request->date ?? now('Asia/Manila')->format('Y-m-d');

    $startOfMonth = Carbon::parse($date)->startOfMonth()->startOfDay();
    $endOfMonth = Carbon::parse($date)->endOfMonth()->endOfDay();

    $selectedMenuItems = SelectedMenuItem::whereBetween('date', [$startOfMonth, $endOfMonth])->get();

    $selectedMenuItem = SelectedMenuItem::whereDate('date', $date)
        ->with('menu.cateringCompany')
        ->with('menuItem')
        ->with('mealOrders.orderable', 'mealOrders.mealType')
        ->first();

    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
        'selected_menu_item' => $selectedMenuItem,
        'selected_menu_items' => $selectedMenuItems,
        'date' => $date,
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

Route::get('/admin/attachments', [ObjectAttachmentController::class, 'index'])->middleware(['auth', 'verified'])->name('attachments.index');
Route::post('/admin/attachments', [ObjectAttachmentController::class, 'store'])->middleware(['auth', 'verified'])->name('attachments.store');
Route::delete('/admin/attachments/{attachment}', [ObjectAttachmentController::class, 'destroy'])->middleware(['auth', 'verified'])->name('attachments.destroy');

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

Route::get('/admin/comments', [ObjectCommentController::class, 'index'])->middleware(['auth', 'verified'])->name('comments.index');
Route::post('/admin/comments/store', [ObjectCommentController::class, 'store'])->middleware(['auth', 'verified'])->name('comments.store');

Route::post('/admin/departments/{department}/staff', [DepartmentStaffController::class, 'store'])->middleware(['auth', 'verified'])->name('department.staff.store');
Route::delete('/admin/departments/{department}/staff/{staff}', [DepartmentStaffController::class, 'destroy'])->middleware(['auth', 'verified'])->name('department.staff.destroy');
Route::get('/admin/departments', [DepartmentController::class, 'index'])->middleware(['auth', 'verified'])->name('department.index');
Route::get('/admin/departments/create', [DepartmentController::class, 'create'])->middleware(['auth', 'verified'])->name('department.create');
Route::get('/admin/departments/{department}', [DepartmentController::class, 'show'])->middleware(['auth', 'verified'])->name('department.show');
Route::get('/admin/departments/{department}/edit', [DepartmentController::class, 'edit'])->middleware(['auth', 'verified'])->name('department.edit');
Route::put('/admin/departments/{department}', [DepartmentController::class, 'update'])->middleware(['auth', 'verified'])->name('department.update');
Route::post('/admin/departments', [DepartmentController::class, 'store'])->middleware(['auth', 'verified'])->name('department.store');
Route::delete('/admin/departments/{department}', [DepartmentController::class, 'destroy'])->middleware(['auth', 'verified'])->name('department.destroy');

Route::get('/admin/families', [FamilyController::class, 'index'])->middleware(['auth', 'verified'])->name('family.index');
Route::get('/admin/families/create', [FamilyController::class, 'create'])->middleware(['auth', 'verified'])->name('family.create');
Route::get('/admin/families/{family}', [FamilyController::class, 'show'])->middleware(['auth', 'verified'])->name('family.show');
Route::get('/admin/families/{family}/edit', [FamilyController::class, 'edit'])->middleware(['auth', 'verified'])->name('family.edit');
Route::put('/admin/families/{family}', [FamilyController::class, 'update'])->middleware(['auth', 'verified'])->name('family.update');
Route::post('/admin/families', [FamilyController::class, 'store'])->middleware(['auth', 'verified'])->name('family.store');
Route::delete('/admin/families/{family}', [FamilyController::class, 'destroy'])->middleware(['auth', 'verified'])->name('family.destroy');

Route::post('/admin/families/{family}/staff', [FamilyStaffController::class, 'store'])->middleware(['auth', 'verified'])->name('family.staff.store');
Route::delete('/admin/families/{family}/staff/{staff}', [FamilyStaffController::class, 'destroy'])->middleware(['auth', 'verified'])->name('family.staff.destroy');
Route::post('/admin/families/{family}/guardian', [FamilyGuardianController::class, 'store'])->middleware(['auth', 'verified'])->name('family.guardian.store');
Route::delete('/admin/families/{family}/guardian/{guardian}', [FamilyGuardianController::class, 'destroy'])->middleware(['auth', 'verified'])->name('family.guardian.destroy');
Route::post('/admin/families/{family}/student', [FamilyStudentController::class, 'store'])->middleware(['auth', 'verified'])->name('family.student.store');
Route::delete('/admin/families/{family}/student/{student}', [FamilyStudentController::class, 'destroy'])->middleware(['auth', 'verified'])->name('family.student.destroy');
Route::post('/admin/families/{family}/block', [FamilyBlockController::class, 'update'])->middleware(['auth', 'verified'])->name('family.block');
Route::delete('/admin/families/{family}/block', [FamilyBlockController::class, 'destroy'])->middleware(['auth', 'verified'])->name('family.unblock');

Route::get('/admin/google_auth_request', [GoogleApiController::class, 'google_auth_request'])->middleware(['auth', 'verified'])->name('google_api.auth');
Route::get('/admin/google_refresh', [GoogleApiController::class, 'google_refresh'])->middleware(['auth', 'verified'])->name('google_api.auth_refresh');
Route::get('/google_auth', [GoogleApiController::class, 'google_auth'])->middleware(['auth', 'verified'])->name('google_api.google_auth');
Route::get('/admin/google_api/{google_api}', [GoogleApiController::class, 'show'])->middleware(['auth', 'verified'])->name('google_api.get');
Route::post('/admin/google_api/{google_api}', [GoogleApiController::class, 'update'])->middleware(['auth', 'verified'])->name('google_api.post');
Route::get('/admin/google/school_calendar', [GoogleApiController::class, 'school_calendar'])->middleware(['auth', 'verified'])->name('google_api.school_calendar');

Route::get('/admin/guardians', [GuardianController::class, 'index'])->middleware(['auth', 'verified'])->name('guardian.index');
Route::get('/admin/guardians/create', [GuardianController::class, 'create'])->middleware(['auth', 'verified'])->name('guardian.create');
Route::get('/admin/guardians/{guardian}', [GuardianController::class, 'show'])->middleware(['auth', 'verified'])->name('guardian.show');
Route::get('/admin/guardians/{guardian}/edit', [GuardianController::class, 'edit'])->middleware(['auth', 'verified'])->name('guardian.edit');
Route::put('/admin/guardians/{guardian}', [GuardianController::class, 'update'])->middleware(['auth', 'verified'])->name('guardian.update');
Route::post('/admin/guardians', [GuardianController::class, 'store'])->middleware(['auth', 'verified'])->name('guardian.store');
Route::delete('/admin/guardians/{guardian}', [GuardianController::class, 'destroy'])->middleware(['auth', 'verified'])->name('guardian.destroy');

Route::get('/admin/guests', [GuestController::class, 'index'])->middleware(['auth', 'verified'])->name('guest.index');
Route::get('/admin/guests/create', [GuestController::class, 'create'])->middleware(['auth', 'verified'])->name('guest.create');
Route::get('/admin/guests/{guest}', [GuestController::class, 'show'])->middleware(['auth', 'verified'])->name('guest.show');
Route::get('/admin/guests/{guest}/edit', [GuestController::class, 'edit'])->middleware(['auth', 'verified'])->name('guest.edit');
Route::put('/admin/guests/{guest}', [GuestController::class, 'update'])->middleware(['auth', 'verified'])->name('guest.update');
Route::post('/admin/guests', [GuestController::class, 'store'])->middleware(['auth', 'verified'])->name('guest.store');
Route::delete('/admin/guests/{guest}', [GuestController::class, 'destroy'])->middleware(['auth', 'verified'])->name('guest.destroy');

Route::get('/admin/holidays', [HolidayController::class, 'index'])->middleware(['auth', 'verified'])->name('holiday.index');
Route::get('/admin/holidays/create', [HolidayController::class, 'create'])->middleware(['auth', 'verified'])->name('holiday.create');
Route::get('/admin/holidays/{holiday}', [HolidayController::class, 'show'])->middleware(['auth', 'verified'])->name('holiday.show');
Route::get('/admin/holidays/{holiday}/edit', [HolidayController::class, 'edit'])->middleware(['auth', 'verified'])->name('holiday.edit');
Route::put('/admin/holidays/{holiday}', [HolidayController::class, 'update'])->middleware(['auth', 'verified'])->name('holiday.update');
Route::post('/admin/holidays', [HolidayController::class, 'store'])->middleware(['auth', 'verified'])->name('holiday.store');
Route::delete('/admin/holidays/{holiday}', [HolidayController::class, 'destroy'])->middleware(['auth', 'verified'])->name('holiday.destroy');

Route::get('/admin/leave_request', [LeaveRequestController::class, 'index'])->middleware(['auth', 'verified'])->name('leave_request.index');
Route::get('/admin/leave_request/create', [LeaveRequestController::class, 'create'])->middleware(['auth', 'verified'])->name('leave_request.create');
Route::get('/admin/leave_request/{leave_request}', [LeaveRequestController::class, 'show'])->middleware(['auth', 'verified'])->name('leave_request.show');
Route::get('/admin/leave_request/{leave_request}/edit', [LeaveRequestController::class, 'edit'])->middleware(['auth', 'verified'])->name('leave_request.edit');
Route::put('/admin/leave_request/{leave_request}', [LeaveRequestController::class, 'update'])->middleware(['auth', 'verified'])->name('leave_request.update');
Route::post('/admin/leave_request', [LeaveRequestController::class, 'store'])->middleware(['auth', 'verified'])->name('leave_request.store');
Route::delete('/admin/leave_request/{leave_request}', [LeaveRequestController::class, 'destroy'])->middleware(['auth', 'verified'])->name('leave_request.destroy');

Route::get('/admin/leave_types', [LeaveTypeController::class, 'index'])->middleware(['auth', 'verified'])->name('leave_type.index');
Route::get('/admin/leave_types/create', [LeaveTypeController::class, 'create'])->middleware(['auth', 'verified'])->name('leave_type.create');
Route::get('/admin/leave_types/{leave_type}', [LeaveTypeController::class, 'show'])->middleware(['auth', 'verified'])->name('leave_type.show');
Route::get('/admin/leave_types/{leave_type}/edit', [LeaveTypeController::class, 'edit'])->middleware(['auth', 'verified'])->name('leave_type.edit');
Route::put('/admin/leave_types/{leave_type}', [LeaveTypeController::class, 'update'])->middleware(['auth', 'verified'])->name('leave_type.update');
Route::post('/admin/leave_types', [LeaveTypeController::class, 'store'])->middleware(['auth', 'verified'])->name('leave_type.store');
Route::delete('/admin/leave_types/{leave_type}', [LeaveTypeController::class, 'destroy'])->middleware(['auth', 'verified'])->name('leave_type.destroy');

Route::get('/admin/meal_types', [MealTypeController::class, 'index'])->middleware(['auth', 'verified'])->name('meal_type.index');
Route::get('/admin/meal_types/create', [MealTypeController::class, 'create'])->middleware(['auth', 'verified'])->name('meal_type.create');
Route::get('/admin/meal_types/{meal_type}', [MealTypeController::class, 'show'])->middleware(['auth', 'verified'])->name('meal_type.show');
Route::get('/admin/meal_types/{meal_type}/edit', [MealTypeController::class, 'edit'])->middleware(['auth', 'verified'])->name('meal_type.edit');
Route::put('/admin/meal_types/{meal_type}', [MealTypeController::class, 'update'])->middleware(['auth', 'verified'])->name('meal_type.update');
Route::post('/admin/meal_types', [MealTypeController::class, 'store'])->middleware(['auth', 'verified'])->name('meal_type.store');
Route::delete('/admin/meal_types/{meal_type}', [MealTypeController::class, 'destroy'])->middleware(['auth', 'verified'])->name('meal_type.destroy');

Route::get('/admin/menus', [MenuController::class, 'index'])->middleware(['auth', 'verified'])->name('menu.index');
Route::get('/admin/menus/create', [MenuController::class, 'create'])->middleware(['auth', 'verified'])->name('menu.create');
Route::get('/admin/menus/{menu}', [MenuController::class, 'show'])->middleware(['auth', 'verified'])->name('menu.show');
Route::get('/admin/menus/{menu}/edit', [MenuController::class, 'edit'])->middleware(['auth', 'verified'])->name('menu.edit');
Route::put('/admin/menus/{menu}', [MenuController::class, 'update'])->middleware(['auth', 'verified'])->name('menu.update');
Route::post('/admin/menus', [MenuController::class, 'store'])->middleware(['auth', 'verified'])->name('menu.store');
Route::delete('/admin/menus/{menu}', [MenuController::class, 'destroy'])->middleware(['auth', 'verified'])->name('menu.destroy');
Route::post('/admin/menus/{menu}/families/notification', MenuFamilyNotificationController::class)->middleware(['auth', 'verified'])->name('menu.families.notification');
Route::post('/admin/menus/{menu}/caterer/notification', MenuCatererNotificationController::class)->middleware(['auth', 'verified'])->name('menu.caterer.notification');
Route::post('/admin/menus/{menu}/staff/credits', MenuStaffCreditsController::class)->middleware(['auth', 'verified'])->name('menu.staff.credits.store');

Route::post('/admin/menus/{menu}/order', [MealOrderController::class, 'store'])->middleware(['auth', 'verified'])->name('meal_order.store');

Route::get('/admin/menu_orders', [MenuOrderController::class, 'index'])->middleware(['auth', 'verified'])->name('menu_order.index');
Route::delete('/admin/menu_orders/{menu_order}', [MenuOrderController::class, 'destroy'])->middleware(['auth', 'verified'])->name('menu_order.destroy');
Route::get('/admin/menus/{menu}/order', [MenuOrderController::class, 'create'])->middleware(['auth', 'verified'])->name('menu_order.create');
Route::get('/admin/menus/{menu}/order/{menu_order}', [MenuOrderController::class, 'show'])->middleware(['auth', 'verified'])->name('menu_order.show');
Route::get('/admin/menus/{menu}/order/{menu_order}/edit', [MenuOrderController::class, 'edit'])->middleware(['auth', 'verified'])->name('menu_order.edit');
Route::put('/admin/menus/{menu}/order/{menu_order}', [MenuOrderController::class, 'update'])->middleware(['auth', 'verified'])->name('menu_order.update');
Route::post('/admin/menus/{menu}', [MenuOrderController::class, 'store'])->middleware(['auth', 'verified'])->name('menu_order.store');

Route::get('/admin/meal_orders/today', [TodaysMealOrderController::class, 'index'])->middleware(['auth', 'verified'])->name('today.meal_order.index');
Route::get('/admin/meal_orders/{date}', [DailyMealOrderController::class, 'index'])->middleware(['auth', 'verified'])->name('daily.meal_order.index');
Route::post('/admin/meal_orders/{meal_order}/supply', [TodaysMealOrderController::class, 'update'])->middleware(['auth', 'verified'])->name('meal_order.supply');
Route::delete('/admin/meal_orders/{meal_order}/supply', [TodaysMealOrderController::class, 'destroy'])->middleware(['auth', 'verified'])->name('meal_order.unsupply');
Route::post('/admin/selected_menu_item/{selected_menu_item}/finalize', [SelectedMenuItemFinalizeController::class, 'update'])->middleware(['auth', 'verified'])->name('selected_menu_item.finalize');
Route::delete('/admin/selected_menu_item/{selected_menu_item}/finalize', [SelectedMenuItemFinalizeController::class, 'destroy'])->middleware(['auth', 'verified'])->name('selected_menu_item.unfinalize');

Route::post('/admin/selected_menu_item/{selected_menu_item}/report', [SelectedMenuItemReportController::class, 'show'])->middleware(['auth', 'verified'])->name('selected_menu_item.report');
Route::post('/admin/menu/{menu}/report', [MenuReportController::class, 'show'])->middleware(['auth', 'verified'])->name('menu.report');
Route::post('/admin/menu/{menu}/pdf', [MenuPdfController::class, 'show'])->middleware(['auth', 'verified'])->name('menu.pdf');

Route::get('/admin/menu_items', [MenuItemController::class, 'index'])->middleware(['auth', 'verified'])->name('menu_item.index');
Route::get('/admin/menu_items/create', [MenuItemController::class, 'create'])->middleware(['auth', 'verified'])->name('menu_item.create');
Route::get('/admin/menu_items/{menu_item}', [MenuItemController::class, 'show'])->middleware(['auth', 'verified'])->name('menu_item.show');
Route::get('/admin/menu_items/{menu_item}/edit', [MenuItemController::class, 'edit'])->middleware(['auth', 'verified'])->name('menu_item.edit');
Route::put('/admin/menu_items/{menu_item}', [MenuItemController::class, 'update'])->middleware(['auth', 'verified'])->name('menu_item.update');
Route::post('/admin/menu_items', [MenuItemController::class, 'store'])->middleware(['auth', 'verified'])->name('menu_item.store');
Route::delete('/admin/menu_items/{menu_item}', [MenuItemController::class, 'destroy'])->middleware(['auth', 'verified'])->name('menu_item.destroy');

Route::get('/admin/purchase_orders', [PurchaseOrderController::class, 'index'])->middleware(['auth', 'verified'])->name('purchase_order.index');
Route::get('/admin/purchase_orders/create', [PurchaseOrderController::class, 'create'])->middleware(['auth', 'verified'])->name('purchase_order.create');
Route::get('/admin/purchase_orders/{purchase_order}', [PurchaseOrderController::class, 'show'])->middleware(['auth', 'verified'])->name('purchase_order.show');
Route::get('/admin/purchase_orders/{purchase_order}/edit', [PurchaseOrderController::class, 'edit'])->middleware(['auth', 'verified'])->name('purchase_order.edit');
Route::put('/admin/purchase_orders/{purchase_order}', [PurchaseOrderController::class, 'update'])->middleware(['auth', 'verified'])->name('purchase_order.update');
Route::post('/admin/purchase_orders/{purchase_order}/deliver', [PurchaseOrderController::class, 'deliver'])->middleware(['auth', 'verified'])->name('purchase_order.deliver');
Route::post('/admin/purchase_orders/{purchase_order}/ordered', [PurchaseOrderController::class, 'ordered'])->middleware(['auth', 'verified'])->name('purchase_order.ordered');
Route::post('/admin/purchase_orders/{purchase_order}/complete', [PurchaseOrderController::class, 'complete'])->middleware(['auth', 'verified'])->name('purchase_order.complete');
Route::post('/admin/purchase_orders', [PurchaseOrderController::class, 'store'])->middleware(['auth', 'verified'])->name('purchase_order.store');
Route::delete('/admin/purchase_orders/{purchase_order}', [PurchaseOrderController::class, 'destroy'])->middleware(['auth', 'verified'])->name('purchase_order.destroy');

Route::get('/admin/purchase_order_approvals', [PurchaseOrderApprovalController::class, 'index'])->middleware(['auth', 'verified'])->name('purchase_order_approval.index');
Route::get('/admin/purchase_order_approvals/{purchase_order_approval}', [PurchaseOrderApprovalController::class, 'show'])->middleware(['auth', 'verified'])->name('purchase_order_approval.show');
Route::put('/admin/purchase_order_approvals/{purchase_order_approval}', [PurchaseOrderApprovalController::class, 'update'])->middleware(['auth', 'verified'])->name('purchase_order_approval.update');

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

Route::get('/admin/users/meal_orders/{date}', [UserMealOrderController::class, 'index'])->middleware(['auth', 'verified'])->name('user_meal_order.index');

Route::get('/admin/users/menu_orders', [UserMenuOrderController::class, 'index'])->middleware(['auth', RequiresFamily::class, 'verified'])->name('user_menu_order.index');
Route::delete('/admin/users/menu_orders/{menu_order}', [UserMenuOrderController::class, 'destroy'])->middleware(['auth', RestrictMenuOrderToFamily::class, UnblockedFamily::class, 'verified'])->name('user_menu_order.destroy');
Route::get('/admin/users/menus/{menu}/order', [UserMenuOrderController::class, 'create'])->middleware(['auth', RequiresFamily::class, UnblockedFamily::class, 'verified'])->name('user_menu_order.create');
Route::get('/admin/users/menus/{menu}/order/{menu_order}', [UserMenuOrderController::class, 'show'])->middleware(['auth', RestrictMenuOrderToFamily::class, 'verified'])->name('user_menu_order.show');
Route::get('/admin/users/menus/{menu}/order/{menu_order}/edit', [UserMenuOrderController::class, 'edit'])->middleware(['auth', RestrictMenuOrderToFamily::class, UnblockedFamily::class, 'verified'])->name('user_menu_order.edit');
Route::put('/admin/users/menus/{menu}/order/{menu_order}', [UserMenuOrderController::class, 'update'])->middleware(['auth', RestrictMenuOrderToFamily::class, UnblockedFamily::class, 'verified'])->name('user_menu_order.update');
Route::post('/admin/users/menus/{menu}', [UserMenuOrderController::class, 'store'])->middleware(['auth', RequiresFamily::class, UnblockedFamily::class, 'verified'])->name('user_menu_order.store');

Route::get('/admin/users', [UserController::class, 'index'])->middleware(['auth', 'verified'])->name('user.index');
Route::get('/admin/users/create', [UserController::class, 'create'])->middleware(['auth', 'verified'])->name('user.create');
Route::get('/admin/users/{user}', [UserController::class, 'show'])->middleware(['auth', 'verified'])->name('user.show');
Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->middleware(['auth', 'verified'])->name('user.edit');
Route::put('/admin/users/{user}', [UserController::class, 'update'])->middleware(['auth', 'verified'])->name('user.update');
Route::post('/admin/users', [UserController::class, 'store'])->middleware(['auth', 'verified'])->name('user.store');
Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->middleware(['auth', 'verified'])->name('user.destroy');

Route::get('/admin/xero_accounts', [XeroAccountController::class, 'index'])->middleware(['auth', 'verified'])->name('xero_account.index');
Route::get('/admin/xero_accounts/create', [XeroAccountController::class, 'create'])->middleware(['auth', 'verified'])->name('xero_account.create');
Route::get('/admin/xero_accounts/{xero_account}', [XeroAccountController::class, 'show'])->middleware(['auth', 'verified'])->name('xero_account.show');
Route::get('/admin/xero_accounts/{xero_account}/edit', [XeroAccountController::class, 'edit'])->middleware(['auth', 'verified'])->name('xero_account.edit');
Route::post('/admin/xero_accounts/{xero_account}', [XeroAccountController::class, 'update'])->middleware(['auth', 'verified'])->name('xero_account.update');
Route::post('/admin/xero_accounts/update/bulk', [XeroAccountController::class, 'bulk_update'])->middleware(['auth', 'verified'])->name('xero_account.bulk_update');
Route::post('/admin/xero_accounts', [XeroAccountController::class, 'store'])->middleware(['auth', 'verified'])->name('xero_account.store');
Route::delete('/admin/xero_accounts/{xero_account}', [XeroAccountController::class, 'destroy'])->middleware(['auth', 'verified'])->name('xero_account.destroy');
Route::get('/admin/xero_auth_request', [XeroApiController::class, 'xero_auth_request'])->middleware(['auth', 'verified'])->name('xero_api.auth');
Route::get('/admin/xero_refresh', [XeroApiController::class, 'xero_refresh'])->middleware(['auth', 'verified'])->name('xero_api.auth_refresh');
Route::get('/xero_auth', [XeroApiController::class, 'xero_auth'])->middleware(['auth', 'verified'])->name('xero_api.xero_auth');
Route::get('/admin/xero_api/{xero_api}', [XeroApiController::class, 'show'])->middleware(['auth', 'verified'])->name('xero_api.get');
Route::post('/admin/xero_api/{xero_api}', [XeroApiController::class, 'update'])->middleware(['auth', 'verified'])->name('xero_api.post');

// Lists

Route::post('admin/lists/staff', function(Request $request) {

    return response()->json([
        'items' => Staff::when($request->filled('name'), fn($q) => $q->where('first_name', 'LIKE', '%' . $request->name . '%')->orWhere('last_name', 'LIKE', '%' . $request->name . '%'))
        ->select('id', 'first_name', 'last_name', 'family_id')->get()
    ], 200);

})->middleware('auth')->name('staff.list');

Route::post('admin/lists/guardians', function(Request $request) {

    return response()->json([
        'items' => Guardian::whereNull('family_id')->when($request->filled('name'), fn($q) => $q->where('first_name', 'LIKE', '%' . $request->name . '%')->orWhere('last_name', 'LIKE', '%' . $request->name . '%'))
        ->select('id', 'first_name', 'last_name', 'family_id')->get()
    ], 200);

})->middleware('auth')->name('guardian.list');

Route::post('admin/lists/students', function(Request $request) {

    return response()->json([
        'items' => Student::whereNull('family_id')->when($request->filled('name'), fn($q) => $q->where('first_name', 'LIKE', '%' . $request->name . '%')->orWhere('last_name', 'LIKE', '%' . $request->name . '%'))
        ->select('id', 'first_name', 'last_name', 'family_id')->get()
    ], 200);

})->middleware('auth')->name('student.list');

Route::post('admin/lists/families', function(Request $request) {

    return response()->json([
        'items' => Family::when($request->filled('name'), fn($q) => $q->where('name', 'LIKE', '%' . $request->name . '%'))
        ->when($request->filled('menu_id'), fn($q) => $q->with([
            'staff:id,family_id,first_name,last_name,meal_type_id,disabled_meats', 
            'staff.cateringCredits' => fn($q) => $q->where('menu_id', $request->menu_id)
        ]), fn($q) => $q->with('staff:id,family_id,first_name,last_name,meal_type_id,disabled_meats', 'staff.cateringCredits'))
        ->with('students:id,family_id,first_name,last_name,meal_type_id,disabled_meats')
        ->select('id', 'name', 'code')->get()
    ], 200);

})->middleware('auth')->name('family.list');

Route::post('admin/lists/guests', function(Request $request) {

    return response()->json([
        'items' => Guest::when($request->filled('name'), fn($q) => $q->where('first_name', 'LIKE', '%' . $request->name . '%')->orWhere('last_name', 'LIKE', '%' . $request->name . '%'))
        ->select('id', 'first_name', 'last_name')->get()
    ], 200);

})->middleware('auth')->name('guest.list');

Route::get('/unsubscribe/{notification}/{user}', function(Request $request, Notification $notification, User $user) {
    if (! $request->hasValidSignature()) {
        abort(401);
    }

    $user->notifications()->detach($notification->id);

    session()->flash('success', "You have been unsubscribed from the {$notification->name} email list");

    return to_route('home');

})->name('unsubscribe');

Route::get('/admin/jobs', [JobController::class, 'index'])->middleware([IsAdmin::class])->name('job.index');
Route::get('/admin/failed_jobs', [FailedJobController::class, 'index'])->middleware([IsAdmin::class])->name('failed_job.index');
Route::delete('/admin/failed_jobs/{id}', [FailedJobController::class, 'destroy'])->middleware([IsAdmin::class])->name('failed_job.destroy');
Route::post('/admin/failed_jobs/{uuid}', [FailedJobController::class, 'update'])->middleware([IsAdmin::class])->name('failed_job.update');

Route::get('/admin/logs', [LogController::class, 'index'])->middleware([IsAdmin::class])->name('log.index');
Route::delete('/admin/logs', [LogController::class, 'destroy'])->middleware([IsAdmin::class])->name('log.destroy');