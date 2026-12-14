<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Task extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    public const STATUS_PENDING = 'pending';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';

    public const MODE_SOLO = 'solo';
    public const MODE_TEAM = 'team';

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'company_id',
                'branch_id',
                'title',
                'rate',
                'quantity',
                'comment',
                'status',
                'allocation_mode',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('tasks')
            ->setDescriptionForEvent(
                fn (string $eventName) => "Task '{$this->title}' has been {$eventName}"
            );
    }

    protected $fillable = [
        'company_id',
        'branch_id',
        'created_by',
        'title',
        'rate',
        'quantity',
        'comment',
        'status',
        'allocation_mode',
    ];

    protected $casts = [
        'rate'     => 'float',
        'quantity' => 'integer',
    ];

    protected $appends = [
        'total_amount',
    ];

    public function getTotalAmountAttribute(): float
    {
        return round(((float) $this->rate) * ((int) $this->quantity), 2);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function employees()
    {
        return $this->belongsToMany(User::class, 'task_user', 'task_id', 'user_id')
            ->withTimestamps();
    }
}
