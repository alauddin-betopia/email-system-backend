<?php

namespace App\Imports;

use App\Models\BatchImportDetail;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use App\Helpers\CompositeDuplicateHelper;
use App\Models\Contact;

class BatchImportExcelImport implements OnEachRow, WithHeadingRow, WithChunkReading, SkipsEmptyRows
{
    protected $batchId;
    protected $userId;
    protected $company_id;
    protected $branch_id;
    protected $department_id;
    protected $designation_id;
    protected $buffer = [];
    protected $bufferSize = 500; // adjust per your DB capacity

    public function __construct(int $batchId, $userId = null, $company_id, $branch_id, $department_id, $designation_id)
    {
        $this->batchId = $batchId;  
        $this->userId = $userId;
        $this->company_id = $company_id;
        $this->branch_id = $branch_id;
        $this->department_id = $department_id;
        $this->designation_id = $designation_id;
    }

    public function onRow(Row $row)
    {
        $rowData = $row->toArray();
        $rowIndex = $row->getIndex(); // Get current row number

        // Get company_id from row data
        $companyId = $rowData['company_id'] ?? null;

        // Check for duplicate email within the same company
        $duplicateCheck = CompositeDuplicateHelper::check([
            'email' => $rowData['email'] ?? null
        ], $companyId);

        // If duplicate found, collect error
        if ($duplicateCheck['exists']) {
            $this->errors[] = [
                'row_number' => $rowIndex,
                'email' => $rowData['email'] ?? null,
                'company_id' => $companyId,
                'message' => $duplicateCheck['errors']['duplicate_email'] ?? 'Duplicate email found'
            ];

            // Skip this row from processing
            return;
        }

        $duplicateStatus = $duplicateCheck['exists'] ? 'true' : 'false';
        $validationErrors = $duplicateCheck['errors']
            ? json_encode($duplicateCheck['errors'])
            : null;

        $mapped = [
            'name'               => trim($rowData['name'] ?? ''),
            'photo'              => $rowData['photo'] ?? null,
            'phone_number'       => $rowData['phone_number'] ?? null,
            'email'              => trim($rowData['email'] ?? ''),
            'address'            => $rowData['address'] ?? null,
            'date_of_birth'      => isset($rowData['date_of_birth']) ? date('Y-m-d', strtotime($rowData['date_of_birth'])) : null,
            'date_of_joining'    => isset($rowData['date_of_joining']) ? date('Y-m-d', strtotime($rowData['date_of_joining'])) : null,
            'employee_code'      => $rowData['employee_code'] ?? null,

            'company_id'         => $this->company_id,
            'branch_id'          => $this->branch_id,
            'department_id'      => $this->department_id,
            'designation_id'     => $this->designation_id,
            
            'created_by'         => $this->userId,
            'updated_by'         => null,
            'status'             => Contact::STATUS_ACTIVE,
            'duplicate_status'   => $duplicateStatus,
            'validation_errors'  => $validationErrors,
            'created_at'         => now(),
            'updated_at'         => now(),
            'raw_data'          => json_encode($rowData),
            'batch_import_id'    => $this->batchId            
        ];

        $this->buffer[] = $mapped;

        if (count($this->buffer) >= $this->bufferSize) {
            $this->flushBuffer();
        }
    }

    protected function flushBuffer()
    {
        if (empty($this->buffer)) {
            return;
        }

        // Bulk insert to reduce queries
        BatchImportDetail::insert($this->buffer);

        // clear buffer
        $this->buffer = [];
    }

    /**
     * Called at the end of the import - ensure remaining buffer flush.
     * Maatwebsite Excel doesn't provide a hook here for OnEachRow; but chunking ensures onRow runs per chunk,
     * and when chunk ends, process finishes. But to be safe, we'll rely on __destruct to flush leftover rows.
     */
    public function __destruct()
    {
        $this->flushBuffer();
    }

    public function chunkSize(): int
    {
        // This controls how many rows are read per chunk by the reader (memory safe).
        return 1000;
    }

    protected function castBoolean($value)
    {
        if (is_null($value)) return null;
        $v = strtolower(trim((string)$value));
        return in_array($v, ['1', 'true', 'yes', 'y', 't'], true) ? 1 : 0;
    }
}
