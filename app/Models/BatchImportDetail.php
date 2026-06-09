<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BatchImportDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'batch_import_details';

    protected $fillable = [
        'batch_import_id',
        'uuid',
        'code',
        'name',
        'photo',
        'phone_number',
        'email',
        'address',
        'date_of_birth',
        'date_of_joining',
        'employee_code',
        'department_id',
        'designation_id',
        'company_id',
        'branch_id',
        'status',
        'upload_status',
        'duplicate_status',
        'validation_errors',
        'duplicate_of_contact_id',
        'duplicate_reason',
        'raw_data',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'date_of_joining' => 'date',
        'duplicate_status' => 'boolean',
        'validation_errors' => 'array',
        'raw_data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the batch import that owns this detail
     */
    public function batchImport()
    {
        return $this->belongsTo(BatchImport::class, 'batch_import_id');
    }

    /**
     * Get the department associated with this detail
     */
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /**
     * Get the designation associated with this detail
     */
    public function designation()
    {
        return $this->belongsTo(Designation::class, 'designation_id');
    }

    /**
     * Get the company associated with this detail
     */
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    /**
     * Get the branch associated with this detail
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    /**
     * Get the contact that this detail is a duplicate of
     */
    public function duplicateOfContact()
    {
        return $this->belongsTo(Contact::class, 'duplicate_of_contact_id');
    }

    /**
     * Get the user who created this record
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this record
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope a query to only include non-duplicate records
     */
    public function scopeWithoutDuplicates($query)
    {
        return $query->where('duplicate_status', false);
    }

    /**
     * Scope a query to only include duplicate records
     */
    public function scopeOnlyDuplicates($query)
    {
        return $query->where('duplicate_status', true);
    }

    /**
     * Scope a query to filter by upload status
     */
    public function scopeByUploadStatus($query, $status)
    {
        return $query->where('upload_status', $status);
    }
}