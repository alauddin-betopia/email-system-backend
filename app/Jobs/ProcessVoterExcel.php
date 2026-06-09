<?php

namespace App\Jobs;

use App\Imports\VoterRegistrationImport;
use App\Models\VoterImportLog;
use Dotenv\Exception\ValidationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;
use Maatwebsite\Excel\Facades\Excel;

class ProcessVoterExcel implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filePath;
    protected $logId;

    public function __construct($filePath, $logId)
    {
        $this->filePath = $filePath;
        $this->logId = $logId;
    }

    // public function handle()
    // {
    //     $log = VoterImportLog::find($this->logId);
    //     $log->status = 'processing';
    //     $log->save();

    //     try {
    //         Excel::import(new VoterRegistrationImport($log), storage_path('app/' . $this->filePath));
    //         // Pass log instance if you want to store row-level info in import class
    //         // Excel::import(new VoterRegistrationImport($log), storage_path('app/' . $this->filePath));

    //         $log->status = 'completed';
    //     } catch (ValidationException $e) {
    //         $failures = [];
    //         foreach ($e->failures() as $failure) {
    //             $failures[] = [
    //                 'row' => $failure->row(),
    //                 'attribute' => $failure->attribute(),
    //                 'errors' => $failure->errors(),
    //                 'values' => $failure->values(),
    //             ];
    //         }
    //         $log->errors = $failures;
    //         $log->status = 'failed';
    //     } catch (\Exception $e) {
    //         $log->errors = [['exception' => $e->getMessage()]];
    //         $log->status = 'failed';
    //     } finally {
    //         $log->save();
    //         Storage::delete($this->filePath);
    //     }
    // }

    public function handle()
    {
        $log = VoterImportLog::find($this->logId);
        if (!$log) {
            // Handle case where log record might be missing
            return;
        }

        $log->status = 'processing';
        $log->save();

        try {
            // Get the absolute path to the stored file using the Storage facade
            // The 'local' disk typically points to storage/app/
            $absoluteFilePath = Storage::disk('local')->path($this->filePath);

            // You can add a quick debug here to verify the path
            // \Log::info("Attempting to import file from: " . $absoluteFilePath);
            // if (!file_exists($absoluteFilePath)) {
            //     \Log::error("File STILL does not exist at: " . $absoluteFilePath);
            //     throw new \Exception("File does not exist at expected path during job execution: " . $absoluteFilePath);
            // }

            Excel::import(new VoterRegistrationImport($log), $absoluteFilePath);

            $log->status = 'completed';
        } catch (ValidationException $e) {
            $failures = [];
            foreach ($e->failures() as $failure) {
                $failures[] = [
                    'row' => $failure->row(),
                    'attribute' => $failure->attribute(),
                    'errors' => $failure->errors(),
                    'values' => $failure->values(),
                ];
            }
            $log->errors = $failures;
            $log->status = 'failed';
        } catch (\Exception $e) {
            $log->errors = [['exception' => $e->getMessage()]];
            $log->status = 'failed';
        } finally {
            $log->save();

            // Delete the uploaded file after processing
            Storage::delete($this->filePath);
        }
    }
}