<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Department;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Models\PurchaseOrderApproval;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use App\Helpers\CacheHelper;
use App\Helpers\DBHelper;
use App\Helpers\MailHelper;
use App\Models\GoogleApi;
use App\Models\XeroApi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PDF;

class PurchaseOrderController extends Controller
{
    public int $awaiting_id;
    public int $approval_notification_id;
    public int $draft_id;
    public static function awaitingID() 
    {
        $awaiting_id = Cache::get('awaiting_id');
        if($awaiting_id === null)
        {
            $awaiting_id = 
            Cache::put('awaiting_id', $awaiting_id);
        }
        return $awaiting_id;
    } 

    public static function approvalNotificationID()
    {
        $approval_notification_id = Cache::get('approval_notification_id');
        if($approval_notification_id === null)
        {
            $approval_notification_id = 
            Cache::put('approval_notification_id', $approval_notification_id);
        }
        return $approval_notification_id;        
    }

    public function __construct()
    {
        $this->authorizeResource(PurchaseOrder::class, 'purchase_order');
        $this->awaiting_id = CacheHelper::CacheFindObj('statuses', 'name', 'Awaiting Approval')['id'];
        $this->approval_notification_id = CacheHelper::CacheFindObj('notifications', 'name', 'Approvals')['id'];
        $this->draft_id = CacheHelper::CacheFindObj('statuses', 'name', 'Draft')['id'];
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::User();
        $view_all = $user->admin ? true : $user->role->permissions['purchase_order'] ?? 0 > 4;
        $dept_id = CacheHelper::CacheFindObj('departments', 'head_id', $user->staff_id ?? 0) ?? CacheHelper::CacheFindObj('departments', 'acting_head_id', $user->staff_id ?? 0) ?? -1;
        $sort = $request->input('sort', 'description');
        $sort_direction = $request->input('sort_direction', 'asc');
        $page = $request->query('page', 1);
        session()->put('currentPage', $page);

        switch($sort)
        {
            case 'department': $sort = 'departments.name'; break;
            case 'status': $sort = 'status.name'; break;
            case 'priority': $sort = 'priority.name'; break;
        } 

        $days90 = Carbon::now()->subDays(90);
        $date = $days90;
        $date_required = $days90;
        $field = str_replace(' ', '_', strtolower($request->field));
        if($field === 'date')
        {
            try{
                $date = Carbon::createFromFormat('m/d/Y', $request->search);
            }
            catch(\Exception $e){
                //echo $e;
            }
        }
        else if($field === 'date_required')
        {
            try{
                $date_required = Carbon::createFromFormat('m/d/Y', $request->search);
            }
            catch(\Exception $e){
                //echo $e;
            }        
        }
        $complete_id = CacheHelper::CacheFindObj('statuses', 'name', 'Complete')['id'];
        $approved = ($request->approved === 'true' || $request->complete === 'true');
        session()->put('approved', $request->approved);
        session()->put('complete', $request->complete);
        
        $purchase_orders = PurchaseOrder::whereDate('date', '>=', $date)
            ->where('status_id', ($request->complete === 'true' ? '=': '<>'), $complete_id)
            ->join('departments as department', 'purchase_orders.department_id', 'department.id')
            ->join('categories as priority', 'purchase_orders.priority_id', 'priority.id')
            ->join('categories as status', 'purchase_orders.status_id', 'status.id')
            ->leftJoin('purchase_order_approvals as approval', 'purchase_orders.id', 'approval.purchase_order_id')
            ->where(fn($g) => $g->whereNull('approval.id')->orWhere('approval.approved', '=', ($approved ? 1 : 0)))
            ->when($field === 'po#', fn($q) => $q->where('purchase_orders.id', '=', $request->id))
            ->when($field === 'department', fn($q) => $q->where('purchase_orders.department_id', '=', $request->id))
            ->when($field === 'description', fn($q) => $q->where('purchase_orders.description', 'LIKE', '%' . $request->search . '%'))
            ->when($field === 'status', fn($q) => $q->where('purchase_orders.status_id', '=', $request->id))
            ->when($field === 'priority', fn($q) => $q->where('purchase_orders.priority_id', '=', $request->id))
            ->when($field === 'total', fn($q) => $q->where('purchase_orders.total', '=', $request->search))
            ->when($field === 'date', fn($q) => $q->whereDate('purchase_orders.date', '=', $date))
            ->when($field === 'date_required', fn($q) => $q->whereDate('purchase_orders.date_required', '=', $date_required))
            ->when($field === 'text', fn($q) => $q->where(fn($g) => $g->where('purchase_orders.id', '=', $request->search)->orWhere('purchase_orders.description', 'LIKE', '%' . $request->search . '%')))
            ->when($view_all === false, fn($q) => $q->where(fn($g) => $g->where('purchase_orders.user_id', '=', $user->id)->orWhere('purchase_orders.department_id', '=', $dept_id)))
            ->select('purchase_orders.*')
            ->with('department:id,name')
            ->with('priority:id,name')
            ->with('status:id,name')
            ->orderBy($sort, $sort_direction)
            ->paginate(30)->withQueryString();

        $orders = PurchaseOrder::when($view_all === false, fn($q) => $q->where('user_id', '=', $user->id)->orWhere('department_id', '=', $dept_id))
            ->orderBy('date', 'desc')
            ->take(100)
            ->get(['id', 'description', 'date', 'date_required', 'total'])->toArray();

        $contacts = CacheHelper::Cache('xeroContacts');
        if($contacts === XeroApi::reAuth)
            return to_route('xero_api.auth');

        return Inertia::render('PurchaseOrder/Index', [
            'purchase_orders' => $purchase_orders,
            'departments' => CacheHelper::Cache('departments'),
            'priorities' => CacheHelper::Cache('priorities'),
            'statuses' => CacheHelper::Cache('statuses'),
            'orders' => $orders,
            'suppliers' => $contacts
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $page = session('currentPage');
        $approved = session('approved');
        $complete = session('complete');
        $details = [];
        $user = CacheHelper::User();;
                
        $defaultDepts = array_column(CacheHelper::CacheFind('deptUsers', 'user_id', [$user->id]), 'dept_id');
        $canEdit = $user->admin ? true : $user->role->permissions['purchase_order'] ?? 0 >= 5;
        $departments = [];
        if($canEdit == false)
            $departments = CacheHelper::CacheFind('departments', 'id', $defaultDepts);
        else
            $departments = CacheHelper::Cache('departments');

        $contacts = CacheHelper::Cache('xeroContacts');
        if($contacts === XeroApi::reAuth)
            return to_route('xero_api.auth');

        return Inertia::render('PurchaseOrder/Create', [
            'departments' => $departments,
            'priorities' => CacheHelper::Cache('priorities'),
            'statuses' => CacheHelper::CacheFind('statuses', 'name', ['Awaiting Approval', 'Draft']),
            'accounts' => CacheHelper::Cache('xeroAccounts'),
            'suppliers' => $contacts,
            'details' => $details,
            'currentPage' => $page,
            'defaultDepts' => $defaultDepts,
            'approved' => $approved,
            'complete' => $complete
        ]);
    }    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        $page = session('currentPage');

        $purchase_order = $this->upsert_purchase_order($request, null);
        
        return to_route('purchase_order.show', ['page' => $page, 'purchase_order' => $purchase_order->id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(PurchaseOrder $purchase_order)
    {
        $page = session('currentPage');
        $approved = session('approved');
        $complete = session('complete');
        $purchase_order->load('department:id,name', 'status:id,name', 'priority:id,name',        
            'details:id,purchase_order_id,item_description,qty,price,xero_account_id,status_id,amount', 
            'details.xero_account:id,name,annual_budget,used_budget,pending_budget', 'details.status:id,name', 'approval',
            'approval.department_user:id,first_name,last_name', 'approval.department_status:id,name',
            'approval.business_user:id,first_name,last_name', 'approval.business_status:id,name', 'approval.purchase_order:id,description' );

        return Inertia::render('PurchaseOrder/Show', [
            'purchase_order' => $purchase_order,
            'statuses' => CacheHelper::CacheFind('statuses', 'name', ['Approved', 'Denied']),
            'currentPage' => $page,
            'approved' => $approved,
            'complete' => $complete
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PurchaseOrder $purchase_order)
    {   
        $page = session('currentPage');
        $approved = session('approved');
        $complete = session('complete');
        $purchase_order->load('department:id,name', 'status:id,name', 'priority:id,name',
            'details:id,purchase_order_id,item_description,qty,price,xero_account_id,status_id,amount', 
            'details.xero_account:id,name,annual_budget,used_budget,pending_budget', 'details.status:id,name', 'approval',
            'approval.department_user:id,first_name,last_name', 'approval.department_status:id,name',
            'approval.business_user:id,first_name,last_name', 'approval.business_status:id,name' );
        $user = CacheHelper::User();;
                
        $defaultDepts = array_column(CacheHelper::CacheFind('deptUsers', 'user_id', [$user->id]), 'dept_id');
        $canEdit = $user->admin ? true : $user->role->permissions['purchase_order'] ?? 0 >= 5;
        $departments = [];
        if($canEdit == false)
            $departments = CacheHelper::CacheFind('departments', 'id', $defaultDepts);
        else
            $departments = CacheHelper::Cache('departments');

        $exclude = ['Complete'];
        if($purchase_order->approval === null || $purchase_order->approval->approved !== 1)
        {
            array_push($exclude, 'Delivered', 'Ordered', 'Back Ordered', 'Approved', 'Denied');
        }

        $contacts = CacheHelper::Cache('xeroContacts');
        if($contacts === XeroApi::reAuth)
            return to_route('xero_api.auth');
        $google_api = CacheHelper::CacheObj('googleApi');
        if($google_api->is_valid() === GoogleApi::reAuth)
            return to_route('google_api.auth');

        return Inertia::render('PurchaseOrder/Edit', [
            'purchase_order' => $purchase_order,
            'departments' => $departments,
            'priorities' => CacheHelper::Cache('priorities'),
            'statuses' => CacheHelper::CacheExclude('statuses', 'name', $exclude),
            'accounts' => CacheHelper::Cache('xeroAccounts'),
            'suppliers' => $contacts,
            'currentPage' => $page,
            'approved' => $approved,
            'complete' => $complete
        ]);
    }

    /**
     * Downloads a Rendered PDF View of this Purchase Order and it's approvals.
     */
    public function downloadPdf(PurchaseOrder $purchase_order)
    {
        // Load the Blade view or an HTML string
        return Pdf::view('pdf.document', ['data' => $purchase_order])
            ->format('a4')
            ->download('document.pdf');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PurchaseOrder $purchase_order)
    {
        $page = session('currentPage');
        
        $this->upsert_purchase_order($request, $purchase_order);

        return to_route('purchase_order.show', ['page' => $page, 'purchase_order' => $purchase_order->id]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, PurchaseOrder $purchase_order)
    {    
        if($purchase_order->approval_id != null)
        {
            $purchase_order->update([
                'approval_id' => null
            ]);
        }

        $update_accounts = [];

         //Set Status and Update Budget Spent in Cache
        foreach($purchase_order->details as $det)
        {
            $xero_account = CacheHelper::CacheFindObj('xeroAccounts', 'id', $det['xero_account_id']);
            if($xero_account != null)
            {
                $xero_account['pending_budget'] -= $det['amount'];
                $update_accounts[$xero_account['id']] = $xero_account;

                CacheHelper::Cache('xeroAccounts', false, $xero_account);
            }
        }

        //Update Budget Spent in Database
        if($update_accounts != [])
        {
            DBHelper::BulkUpdateTable('xero_accounts', array_values($update_accounts), ['code', 'name', 'department_id', 'annual_budget', 'used_budget', 'pending_budget']);
        }

        $purchase_order->delete();

        return back()->with('success','Purchase Order Deleted.');
    }

        /**
     * Update the specified resource in storage.
     */
    public function complete(Request $request, PurchaseOrder $purchase_order)
    {
        $this->complete_purchase_order($request, $purchase_order);

        return back()->with('success', $purchase_order->description . ' is now Complete.');
    }

    public function deliver(Request $request, PurchaseOrder $purchase_order)
    {
        $delivered_id = CacheHelper::CacheFindObj('statuses', 'name', 'Delivered')['id'];
        $purchase_order->update([
            'status_id' => $delivered_id,
        ]);

        foreach($purchase_order->details as $det)
        {
            $det->update([
                'status_id' => $delivered_id
            ]);
        }

        $create_user = User::where('id', '=', $purchase_order->user_id)->first();
        $notification = new Notification();
        $notification->setEmail($this->approval_notification_id, 'Approvals', 'Purchase Order #' . $purchase_order->id . ': ' . $purchase_order->description . ' Delivered!', '', '', $purchase_order->HTML(), 'mail.purchase_order_notification', $purchase_order);

        MailHelper::SendNotificationToUser($create_user, $notification);

        return back()->with('success', $purchase_order->description . ' has been Delivered.');
    }

    public function ordered(Request $request, PurchaseOrder $purchase_order)
    {
        $ordered_id = CacheHelper::CacheFindObj('statuses', 'name', 'Ordered')['id'];
        $purchase_order->update([
            'status_id' => $ordered_id,
        ]);

        foreach($purchase_order->details as $det)
        {
            $det->update([
                'status_id' => $ordered_id
            ]);
        }

        return back()->with('success', $purchase_order->description . ' has been Ordered.');
    }

    private function complete_purchase_order(Request $request, PurchaseOrder $purchase_order)
    {
        $complete_id = CacheHelper::CacheFindObj('statuses', 'name', 'Complete')['id'];

        //Create Bill in Xero
        $invoice = $purchase_order->to_xero_invoice();
        $xero_api = new XeroApiController();
        $request = new Request(['endpoint' => 'Invoices', 'options' => '', 'object' => $invoice]);
        $api = CacheHelper::CacheObj('xeroApi');
        $api_data = $xero_api->update($api, $request);
        //Sync Budget to Xero
        //Get Budget Spent Xero

        $purchase_order->update([
            'status_id' => $complete_id,
            'xero_invoice_id' => $api_data['api_data']['Invoices'][0]['InvoiceID']
        ]);

        $update_accounts = [];

        //Set Status and Update Budget Spent in Cache
        foreach($purchase_order->details as $det)
        {
            $xero_account = CacheHelper::CacheFindObj('xeroAccounts', 'id', $det->xero_account_id);
            if($xero_account != null)
            {
                $xero_account['used_budget'] += $det->amount;
                $xero_account['pending_budget'] -= $det->amount;
                $update_accounts[$xero_account['id']] = $xero_account;

                CacheHelper::Cache('xeroAccounts', false, $xero_account);
            }
            $det->update([
                'status_id' => $complete_id
            ]);
        }

        //Update Budget Spent in Database
        if($update_accounts != [])
        {
            DBHelper::BulkUpdateTable('xero_accounts', array_values($update_accounts), ['code', 'name', 'department_id', 'annual_budget', 'used_budget', 'pending_budget']);
        }
    }

    /**
     * Upsert a purchase order object from the $request, create if $purchase_order is null and assign else update if $purchase_order is passed.
     */
    private function upsert_purchase_order(Request $request, ?PurchaseOrder $purchase_order)
    {
        $messages = [
            'priority_id.gt' => 'Please select a priority for the Purchase Order.',
            'status_id.gt' => 'Please select a status for the Purchase Order.',
            'total.gt' => 'The Purchase Order Total must be more than 0.',
            'details.*.xero_account_id.gt' => 'Please select an account for each Item to post to.',
            'details.*.status_id.gt' => 'Please select a Status for each Item to update to.'
        ];

        $request->validate([
            'department_id' => 'required|int',
            'description' => 'required|string|max:255',            
            'date' => 'required|date',
            'date_required' => 'required|date',            
            'priority_id' => 'required|int|gt:0',
            'status_id' => 'required|int|gt:0',
            'total' => 'required|numeric|gt:0',
            'details' => 'required|array|min:1',
            'details.*.item_description' => 'required|string|max:255',
            'details.*.qty' => 'required|int|gt:0',            
            'details.*.price' => 'required|numeric|gt:0',
            'details.*.xero_account_id' => 'required|int|gt:0',
            'details.*.status_id' => 'required|int|gt:0',
            'details.*.amount' => 'required|numeric|gt:0',
        ], $messages);

        $old_details = [];
        $old_detail_ids = [];
        if($purchase_order !== null)
        {
            $old_details = PurchaseOrderDetail::where('purchase_order_id', $purchase_order->id);
            $old_detail_ids = $old_details->pluck('id')->toArray();
            $old_details = $old_details->get(['id', 'xero_account_id', 'amount'])->toArray();
        }

        $override_status_id = $this->should_reset_approval($request, $purchase_order);
        if($request->status_id === $this->awaiting_id)
            $override_status_id = $this->awaiting_id;

        if($purchase_order === null)
        {
            $user = Auth::User();
            $purchase_order = PurchaseOrder::create([            
                'department_id' => $request->department_id,
                'description' => $request->description,
                'date' => $request->date,
                'date_required' => $request->date_required,
                'priority_id' => $request->priority_id,
                'status_id' => $override_status_id ?? $request->status_id,
                'user_id'=> $user->id,
                'approval_id' => null,
                'total' => $request->total,
                'xero_account_id' => null,
                'xero_contact_id' => $request->xero_contact_id,
            ]);
        }
        else
        {
            $purchase_order->update([            
                'department_id' => $request->department_id,
                'description' => $request->description,
                'date_required' => $request->date_required,
                'priority_id' => $request->priority_id,
                'status_id' => $override_status_id ?? $request->status_id,
                'total' => $request->total,
                'xero_contact_id' => $request->xero_contact_id,
            ]);
        }

        $xero_accounts = [];

        foreach($old_details as $old_det)
        {
            $xero_account = CacheHelper::CacheFindObj('xeroAccounts', 'id', $old_det['xero_account_id']);
            $xero_account['pending_budget'] -= $old_det['amount'];
            $xero_accounts[$xero_account['id']] = $xero_account;

            CacheHelper::Cache('xeroAccounts', false, $xero_account);            
        }

        foreach($request->details as $det)
        {
            if($det['id'] > 0)
            {
                if (($key = array_search($det['id'], $old_detail_ids)) !== false) {
                    unset($old_detail_ids[$key]);
                }

                $upd = PurchaseOrderDetail::where('id', $det['id']);

                $chg = $upd->update([
                    'item_description' => $det['item_description'],
                    'qty' => $det['qty'],                    
                    'price' => $det['price'],
                    'xero_account_id' => $det['xero_account_id'],
                    'status_id' => $override_status_id ?? $det['status_id'],
                    'amount' => $det['amount'],
                ]);
            }
            else
            {
                PurchaseOrderDetail::create([
                    'purchase_order_id' => $purchase_order->id,
                    'item_description' => $det['item_description'],
                    'qty' => $det['qty'],                    
                    'price' => $det['price'],
                    'xero_account_id' => $det['xero_account_id'],
                    'status_id' => $override_status_id ?? $det['status_id'],
                    'amount' => $det['amount'],
                ]);
            }
            $xero_account = CacheHelper::CacheFindObj('xeroAccounts', 'id', $det['xero_account_id']);
            $xero_account['pending_budget'] += $det['amount'];
            $xero_accounts[$xero_account['id']] = $xero_account;

            CacheHelper::Cache('xeroAccounts', false, $xero_account);
        }

        PurchaseOrderDetail::destroy($old_detail_ids);

        //Update Budget Spent in Database
        if($xero_accounts != [])
        {
            DBHelper::BulkUpdateTable('xero_accounts', array_values($xero_accounts), ['code', 'name', 'department_id', 'annual_budget', 'used_budget', 'pending_budget']);
        }

        $app = $this->create_approval($purchase_order);
        if($purchase_order->approval_id === null && $app !== null)
        {
            $purchase_order->update([
                'approval_id' => $app->id
            ]);
        }

        return $purchase_order;
    }

    private function should_reset_approval(Request $request, ?PurchaseOrder $purchase_order)
    {
        $pass_id = $request->status_id === $this->draft_id ? $this->draft_id : $this->awaiting_id;
        if($purchase_order === null) //New Purchase Order, Reapprove
        {
            return $pass_id;
        }
        else if((double)$purchase_order->total !== (double)$request->total) //Mismatched Totals, Reapprove
        {
            return $pass_id;
        }
        else
        {
            $po_details = $purchase_order->details->toArray();
            foreach($request->details as $det)
            {
                $target_id = $det['id'];
                $found = array_values(array_filter($po_details, function ($detail) use ($target_id) {
                    return $detail['id'] == $target_id;
                }));
                if(count($found) === 1 && 
                    (
                        $found[0]['qty'] !== $det['qty']
                     || $found[0]['price'] !== $det['price']
                     || $found[0]['item_description'] !== $det['item_description']
                     || $found[0]['xero_account_id'] !== $det['xero_account_id']
                    )
                ) //Something Changed, Reapprove
                {
                    return $pass_id;
                }
                else if(count($found) === 0) //New Record, Reapprove
                {
                    return $pass_id;
                }
            }
            //No changes
            return null;
        }
    }

    /**
     * Creates and returns an approval for the passed $purchase_order
     */
    private function create_approval(PurchaseOrder $purchase_order)
    {      
        if($purchase_order->status_id === $this->awaiting_id)
        {
            //Create Approval
            $upd = PurchaseOrderApproval::where('purchase_order_id', '=', $purchase_order->id)->first();            
            $department = Department::where('id', '=', $purchase_order->department_id)->first();
            $dept_staff_id = $department?->acting_head_id ?? $department->head_id;
            $dept_user = User::where('staff_id', '=', $dept_staff_id)->first();
            $busi_user = User::where('email', '=', 'business.mgr@fia.edu.ph')->first();
            $order_user = User::where('email', '=', 'office.assistant@fia.edu.ph')->first();
            $create_user = User::where('id', '=', $purchase_order->user_id)->first();
            if($upd === null)
            {
                $upd = PurchaseOrderApproval::create([
                    'department_id' => $purchase_order->department_id,
                    'purchase_order_id' => $purchase_order->id,
                    'department_user_id' => $dept_user->id,
                    'department_status_id' => $this->awaiting_id,
                    'date_department_approved' => null,
                    'business_user_id' => $busi_user->id,
                    'business_status_id' => $this->awaiting_id,
                    'date_business_approved' => null,
                    'approved' => false
                ]);
            }
            else
            {
                $upd->update([
                    'department_id' => $purchase_order->department_id,
                    'purchase_order_id' => $purchase_order->id,
                    'department_user_id' => $dept_user->id,
                    'department_status_id' => $this->awaiting_id,
                    'date_department_approved' => null,
                    'business_user_id' => $busi_user->id,
                    'business_status_id' => $this->awaiting_id,
                    'date_business_approved' => null,
                    'approved' => false
                ]);
            }

            $sql = 'insert into user_notifications (user_id, notification_id) select u.id, a.id FROM users u JOIN notifications a ON a.id = ? AND u.id IN (?,?,?,?)  
                WHERE NOT EXISTS(SELECT 1 FROM user_notifications u2 WHERE u2.user_id = u.id AND u2.notification_id = a.id)';            

            DB::insert($sql, [$this->approval_notification_id, $dept_user->id, $busi_user->id, $order_user->id, $create_user->id]);

            CacheHelper::Cache('userNotifications', true);

            $notification = new Notification();
            $upd->purchase_order = $purchase_order;
            $notification->setEmail($this->approval_notification_id, 'Approvals', 'Purchase Order Approval #' . $upd->purchase_order->id . ': ' . $upd->purchase_order->description, '', '', $upd->HTML(), 'mail.approval_notification', $upd);

            MailHelper::SendNotificationToUser($dept_user, $notification);

            return $upd;
        }
        if($purchase_order->status_id === $this->draft_id)
        {
            $order_user = User::where('email', '=', 'office.assistant@fia.edu.ph')->first();
            $create_user = User::where('id', '=', $purchase_order->user_id)->first();
            if($create_user->id !== $order_user->id)
            {
                $notification = new Notification();
                $notification->setEmail($this->approval_notification_id, 'Approvals', 'Purchase Order Draft #' . $purchase_order->id . ': ' . $purchase_order->description . ' Review', '', '', $purchase_order->HTML('is awaiting draft review.'), 'mail.purchase_order_notification', $purchase_order);

                MailHelper::SendNotificationToUser($order_user, $notification);
            }
        }
    }
}
