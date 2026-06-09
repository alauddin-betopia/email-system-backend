<?php

namespace App\Jobs;

use App\Imports\BatchImportExcelImport;
use App\Models\BatchImport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class ProcessBatchImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $batchId;
    public $filePath;
    public $userId;

    public $company_id;
    public $branch_id;
    public $department_id;
    public $designation_id;


    /**
     * Create a new job instance.
     *
     * @param int $batchId
     * @param string $filePath  // storage path (disk local) e.g. storage/app/uploads/file.xlsx
     */
    public function __construct(int $batchId, string $filePath,
    $userId = null, $company_id, $branch_id, $department_id, $designation_id,  )
    {
        $this->batchId = $batchId;
        $this->filePath = $filePath;
        $this->userId = $userId;
        $this->company_id = $company_id;
        $this->branch_id = $branch_id;
        $this->department_id = $department_id;
        $this->designation_id = $designation_id;
    }

    public function handle()
    {
        $batch = BatchImport::find($this->batchId);
        if (!$batch) {
            Log::error("ProcessBatchImportJob: batch not found: {$this->batchId}");
            return;
        }

        try {
            // Use the import class to read and insert rows chunked
            $import = new BatchImportExcelImport($this->batchId, $this->userId, $this->company_id, $this->branch_id, $this->department_id, $this->designation_id);

            // Excel::import expects path relative to storage disk or a SplFile object.
            // If you stored file with Storage::putFile('uploads', $file) -> returns path
            Excel::import($import, $this->filePath, 'local'); // 'local' disk by default

            // update batch stats (optional)
            // $count = $batch->details()->count();
            // $batch->total_records = $count;
            // $batch->status = 'processed';
            $batch->save();

        } catch (\Exception $e) {
            Log::error("ProcessBatchImportJob error for batch {$this->batchId}: " . $e->getMessage());
            $batch->status = 'failed';
            $batch->save();
        }
    }
}
