<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupSchedule extends Model
{
    protected $fillable = [
        'company_id',
        'created_by',
        'frequency',
        'day_of_week',
        'day_of_month',
        'time',
        'timezone',
        'is_active',
        'last_run_at',
        'next_run_at',
        'retention_days',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_run_at' => 'datetime',
            'next_run_at' => 'datetime',
            'retention_days' => 'integer',
            'day_of_week' => 'integer',
            'day_of_month' => 'integer',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
