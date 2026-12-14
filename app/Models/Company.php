<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Company extends Model
{
    use HasFactory, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'code', 'email', 'phone', 'address', 'is_active', 'hrm_enabled', 'hrm_api_base_url'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('companies')
            ->setDescriptionForEvent(fn(string $eventName) => "Company '{$this->name}' has been {$eventName}");
    }

    protected $fillable = [
        'name',
        'code',
        'email',
        'phone',
        'address',
        'is_active',
        'hrm_enabled',
        'hrm_api_base_url',
        'hrm_last_synced_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'hrm_enabled' => 'boolean',
        'hrm_last_synced_at' => 'datetime',
    ];

    // Auto-deactivate branches and users when company is deactivated
    protected static function booted()
    {
        static::updated(function ($company) {
            if ($company->isDirty('is_active') && ! $company->is_active) {
                $company->branches()->update(['is_active' => false]);
                $company->users()->update(['is_active' => false]);
            }
        });
    }

    public function branches()
    {
        return $this->hasMany(Branch::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
