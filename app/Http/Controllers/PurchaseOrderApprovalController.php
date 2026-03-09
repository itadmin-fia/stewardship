<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ObjectComment;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Models\PurchaseOrderApproval;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use App\Helpers\CacheHelper;
use App\Models\Notification;
use App\Models\User;
use App\Helpers\MailHelper;

class PurchaseOrderApprovalController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(PurchaseOrderApproval::class, 'purchase_order_approval');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $view_all = $user->admin ? true : $user->role->permissions['purchase_order'] ?? 0 > 4;
        $sort = $request->input('sort', 'description');
        $sort_direction = $request->input('sort_direction', 'asc');
        $page = $request->query('page', 1);
        session()->put('currentPage', $page);
        switch($sort)
        {
            case 'description': $sort = 'purchase_orders.description'; break;
            case 'date_required': $sort = 'purchase_orders.date_required'; break;
            case 'department': $sort = 'department.name'; break;
            case 'department_status': $sort = 'department_status.name'; break;
            case 'business_status': $sort = 'business_status.name';    break;
            case 'department_user': $sort = 'department_user.first_name'; break;
            case 'business_user': $sort = 'business_user.first_name'; break;
            case 'total': $sort = 'purchase_orders.total'; break;
        }             

        $days90 = Carbon::now()->subDays(90);
        $date_required = $days90;
        $field = str_replace(' ', '_', strtolower($request->field));
        if($field === 'date_required')
        {
            try{
                $date_required = Carbon::createFromFormat('m/d/Y', $request->search);
            }
            catch(\Exception $e){
                //echo $e;
            }      
        }  
        $complete_id = CacheHelper::CacheFindObj('statuses', 'name', 'Complete')['id'];
        
        $purchase_order_approvals = PurchaseOrderApproval::where('purchase_order_approvals.approved', '=', ($request->approved === 'true' ? 1 : 0))
            ->join('purchase_orders', 'purchase_order_approvals.purchase_order_id', 'purchase_orders.id')
            ->where('purchase_orders.status_id', ($request->complete === 'true' ? '=': '<>'), $complete_id)
            ->join('departments as department', 'purchase_order_approvals.department_id', 'department.id')
            ->join('categories as department_status', 'purchase_order_approvals.department_status_id', 'department_status.id')
            ->join('categories as business_status', 'purchase_order_approvals.business_status_id', 'business_status.id')
            ->join('users as department_user', 'purchase_order_approvals.department_user_id', 'department_user.id')
            ->join('users as business_user', 'purchase_order_approvals.business_user_id', 'business_user.id')
            ->when($field === 'po#', fn($q) => $q->where('purchase_orders.id', '=', $request->id))
            ->when($field === 'department', fn($q) => $q->where('purchase_order_approvals.department_id', '=', $request->id))
            ->when($field === 'description', fn($q) => $q->where('purchase_orders.description', 'LIKE', '%' . $request->search . '%'))
            ->when($field === 'department_status', fn($q) => $q->where('department_status_id', '=', $request->id))
            ->when($field === 'business_status', fn($q) => $q->where('business_status_id', '=', $request->id))
            ->when($field === 'department_user', fn($q) => $q->where('department_user_id', '=', $request->id))
            ->when($field === 'business_user', fn($q) => $q->where('business_user_id', '=', $request->id))
            ->when($field === 'total', fn($q) => $q->where('total', '=', $request->search))
            ->when($field === 'date_required', fn($q) => $q->whereDate('date_required', '=', $date_required))
            ->when($field === 'text', fn($q) => $q->where(fn($g) => $g->where('purchase_orders.id', '=', $request->search)->orWhere('purchase_orders.description', 'LIKE', '%' . $request->search . '%')))
            ->when($view_all === false, fn($q) => $q->where(fn($g) => $g->where('purchase_order_approvals.department_user_id', '=', $user->id)->orWhere('purchase_orders.user_id', '=', $user->id)))
            ->select('purchase_order_approvals.*')
            ->with('purchase_order:id,description,date_required,total,xero_contact_id')
            ->with('department:id,name')
            ->with('department_status:id,name')
            ->with('business_status:id,name')
            ->with('department_user:id,first_name,last_name')
            ->with('business_user:id,first_name,last_name')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();

        $approvals = PurchaseOrderApproval::when($view_all === false, fn($q) => $q->where('purchase_order_approvals.department_user_id', '=', $user->id)->orWhere('purchase_orders.user_id', '=', $user->id))
            ->join('purchase_orders', 'purchase_order_approvals.purchase_order_id', 'purchase_orders.id')
            ->orderBy('purchase_orders.date', 'desc')
            ->take(100)
            ->get(['purchase_order_id', 'purchase_orders.description', 'purchase_orders.date_required', 'purchase_orders.total'])->toArray();

        return Inertia::render('PurchaseOrderApproval/Index', [
            'purchase_order_approvals' => $purchase_order_approvals,
            'departments' => CacheHelper::Cache('departments'),
            'statuses' => CacheHelper::CacheFind('statuses', 'name', ['Awaiting Approval', 'Approved', 'Denied']),
            'users' => CacheHelper::Cache('deptHeads'),
            'approvals' => $approvals,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(PurchaseOrderApproval $purchase_order_approval)
    {
        $page = session('currentPage');
        $purchase_order_approval->loadMissing('purchase_order', 'department:id,name', 'purchase_order.status:id,name', 'purchase_order.priority:id,name',
            'purchase_order.details:id,purchase_order_id,qty,price,item_description,xero_account_id,status_id,amount', 
            'purchase_order.details.xero_account:id,name,used_budget,annual_budget,pending_budget', 'purchase_order.details.status:id,name', 'purchase_order.department:id,name',
            'department_status:id,name', 'business_status:id,name', 'department_user:id,first_name,last_name', 'business_user:id,first_name,last_name');
        return Inertia::render('PurchaseOrderApproval/Show', [
            'purchase_order_approval' => $purchase_order_approval,
            'statuses' => CacheHelper::CacheFind('statuses', 'name', ['Approved', 'Denied']),
            'currentPage' => $page,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PurchaseOrderApproval $purchase_order_approval)
    {
        $page = session('currentPage');
        $request->validate([
            'purchase_order_id' => 'required|int',   
            'update_type' => 'required|int',   
            'comment' => 'required|string|max:255',            
            'status_id' => 'required|int',       
        ]);
        $now = Carbon::now();
        $approved_id = CacheHelper::CacheFindObj('statuses', 'name', 'Approved')['id'];
        $denied_id = CacheHelper::CacheFindObj('statuses', 'name', 'Denied')['id'];
        $updDept = $request->update_type === 0;
        $user = Auth::user();
       
        if($updDept && $purchase_order_approval->department_status_id !== $request->status_id)
        {            
            $purchase_order_approval->update([            
                'department_user_id' => $user->id,
                'department_status_id' => $request->status_id,
                'date_department_approved' => ($request->status_id === $approved_id ? $now : null),
            ]);
            ObjectComment::create([            
                'object_type' => 'purchase_order',
                'object_id' => $purchase_order_approval->purchase_order_id,
                'user_id' => $user->id,
                'comment' => $request->comment,
            ]);

            if($request->status_id == $approved_id)
            {
                $busi_user = User::where('email', '=', 'business.mgr@fia.edu.ph')->first();
                if($busi_user->id === $user->id)
                {
                    $purchase_order_approval->update([         
                        'business_user_id' => $user->id,   
                        'business_status_id' => $request->status_id,
                        'date_business_approved' => ($request->status_id === $approved_id ? $now : null),
                        'approved' => ($request->status_id === $approved_id ? true : false)
                    ]);
                    ObjectComment::create([            
                        'object_type' => 'purchase_order',
                        'object_id' => $purchase_order_approval->purchase_order_id,
                        'user_id' => $user->id,
                        'comment' => $request->comment,
                    ]);
                    $this->set_order_status($purchase_order_approval, $approved_id);
                    $order_user = User::where('email', '=', 'office.assistant@fia.edu.ph')->first();
                    $this->send_notification($purchase_order_approval, $order_user, 'mail.purchase_order_notification', 'is now Approved and ready to be ordered.', 'Approved');
                }
                else
                {
                    $this->send_notification($purchase_order_approval, $busi_user);
                }                
            }
            else
            {
                $this->set_order_status($purchase_order_approval, $denied_id);

                $created_user = User::where('id', '=', $purchase_order_approval->purchase_order->user_id)->first();
                $this->send_notification($purchase_order_approval, $created_user, 'mail.purchase_order_notification', 'has been denied. Please review the comments and revise as needed.', 'Denied');
            }
        }
        elseif(!$updDept && $purchase_order_approval->business_status_id !== $request->status_id)
        {
            $purchase_order_approval->update([         
                'business_user_id' => $user->id,   
                'business_status_id' => $request->status_id,
                'date_business_approved' => ($request->status_id === $approved_id ? $now : null),
                'approved' => ($request->status_id === $approved_id ? true : false)
            ]);
            ObjectComment::create([            
                'object_type' => 'purchase_order',
                'object_id' => $purchase_order_approval->purchase_order_id,
                'user_id' => $user->id,
                'comment' => $request->comment,
            ]);

            if($request->status_id == $approved_id)
            {
                $this->set_order_status($purchase_order_approval, $approved_id);

                $order_user = User::where('email', '=', 'office.assistant@fia.edu.ph')->first();
                $this->send_notification($purchase_order_approval, $order_user, 'mail.purchase_order_notification', 'is now Approved and ready to be ordered.', 'Approved');
            }
            else
            {
                $this->set_order_status($purchase_order_approval, $denied_id);

                $created_user = User::where('id', '=', $purchase_order_approval->purchase_order->user_id)->first();
                $this->send_notification($purchase_order_approval, $created_user, 'mail.purchase_order_notification', 'has been denied. Please review the comments and revise as needed.', 'Denied');
            }
        }
        
        //If the approval is full approved, mark it approved, then approve the purchase order and it's details.
        if($purchase_order_approval->approved === 1 || $purchase_order_approval->approved === true)
        {      
            return to_route('purchase_order_approval.index', ['page' => $page]);
        }
        else
        {
            return redirect()->route('purchase_order_approval.show', ['page' => $page, 'purchase_order_approval' => $purchase_order_approval->id]);
        }
        
    }

    private function set_order_status(PurchaseOrderApproval $purchase_order_approval, int $status_id)
    {
        //Update the purchase order status
        $purchase_order = PurchaseOrder::where('id', '=', $purchase_order_approval->purchase_order_id)->first();
        $purchase_order->update([
            'status_id' => $status_id
        ]);

        $details = PurchaseOrderDetail::where('purchase_order_id', $purchase_order->id)->get();

        foreach($details as $det)
        {
            $det->update([
                'status_id' => $status_id
            ]); 
        }
    }

    private function send_notification(PurchaseOrderApproval $purchase_order_approval, User $user, String $markDown = 'mail.approval_notification', String $mod = 'is waiting for your review.', String $status = 'Approval')
    {
        $approvals_id = CacheHelper::CacheFindObj('notifications', 'name', 'Approvals')['id'];

        $notification = new Notification();
        
        $notification->setEmail($approvals_id, 'Approvals', 'Purchase Order ' . $status . ' #' . $purchase_order_approval->purchase_order->id . ': ' . $purchase_order_approval->purchase_order->description, '', '', $purchase_order_approval->HTML($mod), $markDown, $purchase_order_approval);

        MailHelper::SendNotificationToUser($user, $notification);
    }
}
