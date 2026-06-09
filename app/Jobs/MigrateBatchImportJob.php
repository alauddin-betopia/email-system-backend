<?php

namespace App\Jobs;

use App\Models\BatchImportDetail;
use App\Models\Contact;
use App\Models\MembershipType;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Helpers\CompositeDuplicateHelper;

class MigrateBatchImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $batchImportId;
    protected $batchImportDetailIds;
    protected $logChannel;

    public function __construct($batchImportId = null, $batchImportDetailIds = null)
    {
        $this->batchImportId = $batchImportId;
        $this->batchImportDetailIds = $batchImportDetailIds;

        $name = $batchImportId
            ? "batch_{$batchImportId}"
            : "rows_" . implode('_', $batchImportDetailIds);

        $this->logChannel = "migration_" . $name;

        Log::info("Dispatched Migration Job | batch_import_id = {$batchImportId} | detail_ids = " . json_encode($batchImportDetailIds));
    }

    public function handle()
    {
        $this->initializeLogChannel();

        Log::channel($this->logChannel)->info("===== Migration Started =====");

        // MODE 1 → Full batch
        if ($this->batchImportId) {
            $query = BatchImportDetail::where('batch_import_id', $this->batchImportId)
                ->where(function ($x) {
                    $x->where('duplicate_status', '!=', true)
                      ->orWhereNull('duplicate_status');
                })
                ->where(function ($q) {
                    $q->whereNull('upload_status')
                      ->orWhereIn('upload_status', ['pending', 'failed']);
                });
        }
        // MODE 2 → Only selected rows
        else {
            $query = BatchImportDetail::whereIn('id', $this->batchImportDetailIds)
                ->where(function ($x) {
                    $x->where('duplicate_status', '!=', true)
                      ->orWhereNull('duplicate_status');
                })
                ->where(function ($q) {
                    $q->whereNull('upload_status')
                      ->orWhereIn('upload_status', ['pending', 'failed']);
                });
        }

        $query->chunk(200, function ($rows) {
            foreach ($rows as $row) {
                Log::channel($this->logChannel)->info("Processing Row ID {$row->id}");

                $errors = [];

                try {
                    DB::beginTransaction();

                    /** 1 — Validate mandatory fields */
                    if (!$row->name) {
                        $errors[] = ["field" => "name", "error" => "Name is required"];
                    }

                    if (!$row->email) {
                        $errors[] = ["field" => "email", "error" => "Email is required"];
                    }

                    /** 2 — Duplicate check (Composite Helper) */
                    $duplicateCheck = CompositeDuplicateHelper::check([
                        'email' => $row->email
                    ], $row->company_id);

                    if ($duplicateCheck['exists']) {
                        // Mark as duplicate & SKIP migration
                        $row->update([
                            'duplicate_status' => true,
                            'upload_status' => 'failed',
                            'validation_errors' => json_encode($duplicateCheck['errors']),
                            'duplicate_of_contact_id' => $duplicateCheck['contact_id'] ?? null,
                            'duplicate_reason' => $duplicateCheck['message'] ?? 'Duplicate email found'
                        ]);

                        DB::commit();

                        Log::channel($this->logChannel)->warning(
                            "Row {$row->id} SKIPPED (Duplicate Email Detected in Company {$row->company_id})"
                        );

                        continue;
                    }

                    /** 3 — If validation failed → mark as failed */
                    if (!empty($errors)) {
                        $row->update([
                            'upload_status' => 'failed',
                            'validation_errors' => json_encode($errors)
                        ]);
                        DB::commit();

                        Log::channel($this->logChannel)->error(
                            "Row {$row->id} FAILED validation → " . json_encode($errors)
                        );
                        continue;
                    }

                    /** 4 — Create Contact */
                    $contact = new Contact();
                    $contact->uuid = $row->uuid ?? (string) Str::uuid();
                    $contact->code = $row->code ?? $this->generateContactCode();
                    $contact->name = $row->name;
                    $contact->photo = $row->photo;
                    $contact->phone_number = $row->phone_number;
                    $contact->email = $row->email;
                    $contact->address = $row->address;
                    $contact->date_of_birth = $row->date_of_birth;
                    $contact->date_of_joining = $row->date_of_joining;
                    $contact->employee_code = $row->employee_code;
                    
                    // Foreign keys
                    $contact->department_id = $row->department_id;
                    $contact->designation_id = $row->designation_id;
                    $contact->company_id = $row->company_id;
                    $contact->branch_id = $row->branch_id;
                    
                    // Status and audit fields
                    // $contact->status = $row->status ?? Contact::STATUS_ACTIVE;
                    $contact->status = 1;
                    $contact->created_by = $row->created_by;
                    $contact->updated_by = null;
                    
                    // Link to batch import detail
                    $contact->batch_import_detail_id = $row->id;
                    
                    $contact->created_at = now();
                    $contact->updated_at = now();
                    
                    $contact->save();

                    Log::channel($this->logChannel)->info(
                        "Migrated Row {$row->id} Contact created → ID: {$contact->id}, Code: {$contact->code}, Email: {$contact->email}"
                    );

                    /** 5 — Mark row as migrated successfully */
                    $row->update([
                        'upload_status' => 'migrated',
                        'validation_errors' => null
                    ]);

                    DB::commit();

                    Log::channel($this->logChannel)->info("Row {$row->id} MIGRATED → Contact ID {$contact->id}");
                    
                } catch (\Exception $e) {
                    DB::rollBack();

                    $errors[] = ["field" => "system", "error" => $e->getMessage()];
                    $row->update([
                        'upload_status' => 'failed',
                        'validation_errors' => json_encode($errors)
                    ]);

                    Log::channel($this->logChannel)->error("Row {$row->id} FAILED → {$e->getMessage()}");
                }
            }
        });

        Log::channel($this->logChannel)->info("===== Migration Completed =====");
    }

    /**
     * Generate a unique contact code
     */
    protected function generateContactCode(): string
    {
        return 'CONT-' . strtoupper(uniqid());
    }

    private function initializeLogChannel()
    {
        config([
            "logging.channels.{$this->logChannel}" => [
                'driver' => 'single',
                'path' => storage_path("logs/{$this->logChannel}.log"),
                'level' => 'debug',
            ]
        ]);
    }
}