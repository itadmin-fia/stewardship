<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;
use App\Helpers\CacheHelper;

class LeaveRequest extends Model
{
    protected $fillable = [
        'user_id', 
        'leave_type_id', 
        'department_id',
        'start_date', 
        'end_date', 
        'total_days', // Now essential for storing decimal values like 0.5 or 0.125
        'reason', 
        'status_id', 
        'approver_id', 
        'approved_date'
    ];

    protected $casts = [
        // Changed to datetime to capture the time component
        'start_date' => 'datetime:m/d/Y H:i',
        'end_date' => 'datetime:m/d/Y H:i',
        'approved_date' => 'datetime:m/d/Y H:i',
        'total_days' => 'decimal:2',
    ];

    protected $appends = [
        'formatted_start_date',
        'formatted_end_date',
    ];

    public function getFormattedStartDateAttribute()
    {
        return Carbon::parse($this->start_date)
            ->timezone(CacheHelper::User()->timezone ?? 'Asia/Manila')
            ->format('F, j Y g:i A');
    }

    public function getFormattedEndDateAttribute()
    {
        return Carbon::parse($this->end_date)
            ->timezone(CacheHelper::User()->timezone ?? 'Asia/Manila')
            ->format('F, j Y g:i A');
    }

    public function getStartDateFormAttribute()
    {
        return Carbon::parse($this->start_date)
            ->timezone(CacheHelper::User()->timezone ?? 'Asia/Manila')
            ->format('Y-m-d\TH:i');
    }

    public function getEndDateFormAttribute()
    {
        return Carbon::parse($this->end_date)
            ->timezone(CacheHelper::User()->timezone ?? 'Asia/Manila')
            ->format('Y-m-d\TH:i');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function leave_type(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'status_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /**
     * Define the dynamic form structure.
     */
    public static function formInputGroups(): array
    {
        return [
            [
                'group_label' => 'Period & Type',
                'inputs' => [
                    [
                        'name' => 'department_id',
                        'label' => 'Department',
                        'type' => 'select',
                        'required' => true,
                    ],
                    [
                        'name' => 'leave_type_id',
                        'label' => 'Leave Type',
                        'type' => 'select',
                        'required' => true,
                    ],
                    [
                        'name' => 'start_date',
                        'label' => 'Start Date & Time',
                        'type' => 'datetime-local', // Allows selection of specific time
                        'required' => true,
                    ],
                    [
                        'name' => 'end_date',
                        'label' => 'End Date & Time',
                        'type' => 'datetime-local',
                        'required' => true,
                    ],
                ],
            ],
            [
                'group_label' => 'Additional Information',
                'inputs' => [
                    [
                        'name' => 'reason',
                        'label' => 'Reason',
                        'type' => 'textarea',
                        'required' => false,
                    ],
                ],
            ],
        ];
    }

    public function HTML()
    {
        $strOut = "";
        $mod = "";
        switch($this->status->id)
        {
            case CacheHelper::awaiting_id(): $mod = 'is awaiting your review'; break;
            case CacheHelper::approved_id(): $mod = 'has been approved by ' . $this->approver->full_name; break;
            case CacheHelper::denied_id(): $mod = 'was denied by ' . $this->approver->full_name . '. Please review your request with them.'; break;
        }
        try
        {
            $strOut = <<<EOF
            Leave Request for {$this->user->full_name} from {$this->formatted_start_date} to {$this->formatted_end_date} {$mod}.

            EOF;
        }
        catch(\Throwable $e)
        {
            $strOut = $e->getMessage();
        }

        return $strOut;
    }

    public function approval_link()
    {
        $strOut = URL::signedRoute('leave_request.index', ['approved' => 'false', 'calendar' => 'false', 'leave_request' => $this->id]);
        return $strOut;
    }

    public function button_text()
    {
        return 'View Leave Request ' . $this->status->name;
    }
}