<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Branch extends Model
{
    use HasFactory, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['company_id', 'name', 'branch_code', 'phone', 'address', 'is_main_branch', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('branches')
            ->setDescriptionForEvent(fn(string $eventName) => "Branch '{$this->name}' has been {$eventName}");
    }

    protected $fillable = [
        'company_id',
        'name',
        'branch_code',
        'phone',
        'address',
        'is_main_branch',
        'is_active',
    ];

    protected $casts = [
        'is_main_branch' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Auto-deactivate users when branch is deactivated
    protected static function booted()
    {
        static::updated(function ($branch) {
            if ($branch->isDirty('is_active') && ! $branch->is_active) {
                $branch->users()->update(['is_active' => false]);
            }
        });
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
