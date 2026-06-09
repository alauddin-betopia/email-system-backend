<?php
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class CampaignSchedule extends Model
{
    protected $fillable = [
        'campaign_id',
        'schedule_type',
        'scheduled_at',
        'recurring_type',
        'recur_datetime',
        'timezone',
        'status',
        'next_run_at',
    ];

    // ---------------------------------------
    // SCHEDULE TYPE CONSTANTS
    // ---------------------------------------
    const TYPE_ONE_TIME  = 'one_time';
    const TYPE_RECURRING = 'recurring';

    const TYPES = [
        self::TYPE_ONE_TIME,
        self::TYPE_RECURRING,
    ];

    // ---------------------------------------
    // RECURRING TYPE CONSTANTS
    // ---------------------------------------
    const RECUR_DAILY   = 'daily';
    const RECUR_WEEKLY  = 'weekly';
    const RECUR_MONTHLY = 'monthly';
    const RECUR_YEARLY  = 'yearly';

    const RECUR_TYPES = [
        self::RECUR_DAILY,
        self::RECUR_WEEKLY,
        self::RECUR_MONTHLY,
        self::RECUR_YEARLY,
    ];

    // ---------------------------------------
    // CASTS
    // ---------------------------------------
    protected $casts = [
        'scheduled_at' => 'datetime',
        'next_run_at'  => 'datetime',
        'status'       => 'boolean',
    ];

    // ---------------------------------------
    // RELATIONSHIPS
    // ---------------------------------------
    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    // ---------------------------------------
    // ACCESSORS & MUTATORS
    // ---------------------------------------
    public function setScheduledAtAttribute($value)
    {
        if ($value && $this->timezone) {
            $this->attributes['scheduled_at'] = Carbon::parse($value, $this->timezone)->setTimezone('UTC');
        } else {
            $this->attributes['scheduled_at'] = $value;
        }
    }

    /**
     * Get the scheduled_at attribute in the schedule's timezone
     *
     * @param  mixed  $value
     * @return \Carbon\Carbon
     */
    public function getScheduledAtAttribute($value)
    {
        $date = Carbon::parse($value, 'UTC');
        return $this->timezone ? $date->setTimezone($this->timezone) : $date;
    }

    /**
     * Set the next_run_at attribute in UTC
     *
     * @param  mixed  $value
     * @return void
     */
    public function setNextRunAtAttribute($value)
    {
        if ($value && $this->timezone) {
            $this->attributes['next_run_at'] = Carbon::parse($value, $this->timezone)->setTimezone('UTC');
        } else {
            $this->attributes['next_run_at'] = $value;
        }
    }

    /**
     * Get the next_run_at attribute in the schedule's timezone
     *
     * @param  mixed  $value
     * @return \Carbon\Carbon
     */
    public function getNextRunAtAttribute($value)
    {
        $date = Carbon::parse($value, 'UTC');
        return $this->timezone ? $date->setTimezone($this->timezone) : $date;
    }

    /**
     * Boot the model
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();

        // Set default timezone if not provided
        static::creating(function ($model) {
            if (empty($model->timezone)) {
                $model->timezone = config('app.timezone', 'UTC');
            }
        });
    }

    public function scopeVisibleTo($query)
    {
        if (!is_super_admin()) {
            $query->where('created_by', auth()->id());
        }

        return $query;
    }
}
