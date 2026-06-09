<?php

namespace App\Http\Services;

use App\Models\DatabaseBackup;
use App\Models\BackupSchedule;
use App\Jobs\RunDatabaseBackupJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseBackupService
{
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            $perPage = $request->get('per_page', 10);

            $query = DatabaseBackup::query();

            if (!$user->isSuperAdmin()) {
                $query->where('company_id', $user->company_id);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'ILIKE', "%{$search}%")
                      ->orWhere('status', 'ILIKE', "%{$search}%")
                      ->orWhere('type', 'ILIKE', "%{$search}%");
                });
            }

            $data = $query->orderBy('id', 'desc')->paginate($perPage);

            return response()->json(['data' => $data], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to fetch backups', 'error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $backup = $this->findBackup($id);
            if (!$backup) {
                return response()->json(['message' => 'Backup not found'], 404);
            }
            return response()->json(['data' => $backup], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function triggerManual(Request $request)
    {
        try {
            $user = Auth::user();
            $companyId = $user->isSuperAdmin()
                ? $request->get('company_id', $user->company_id)
                : $user->company_id;

            $name = $request->get('name', 'Manual Backup - ' . now()->format('Y-m-d H:i:s'));

            $backup = DatabaseBackup::create([
                'company_id' => $companyId,
                'created_by' => $user->id,
                'name' => $name,
                'type' => 'manual',
                'status' => 'pending',
                'database_driver' => config('database.default'),
                'database_name' => config('database.connections.' . config('database.default') . '.database'),
            ]);

            RunDatabaseBackupJob::dispatch($backup);

            return response()->json(['message' => 'Backup started', 'data' => $backup], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to trigger backup', 'error' => $e->getMessage()], 500);
        }
    }

    public function download($id)
    {
        try {
            $backup = $this->findBackup($id);
            if (!$backup) {
                return response()->json(['message' => 'Backup not found'], 404);
            }

            if ($backup->status !== 'completed' || !$backup->file_path) {
                return response()->json(['message' => 'Backup not ready for download'], 400);
            }

            $disk = config('backup.disk', 'local');
            if (!Storage::disk($disk)->exists($backup->file_path)) {
                return response()->json(['message' => 'Backup file not found on storage'], 404);
            }

            return Storage::disk($disk)->download($backup->file_path, $backup->name . '.sql.gz');
        } catch (\Exception $e) {
            return response()->json(['message' => 'Download failed', 'error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $backup = $this->findBackup($id);
            if (!$backup) {
                return response()->json(['message' => 'Backup not found'], 404);
            }

            if ($backup->file_path) {
                $disk = config('backup.disk', 'local');
                Storage::disk($disk)->delete($backup->file_path);
            }

            $backup->delete();

            return response()->json(['message' => 'Backup deleted'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete backup', 'error' => $e->getMessage()], 500);
        }
    }

    public function getSchedule()
    {
        try {
            $user = Auth::user();
            $companyId = $user->isSuperAdmin()
                ? request('company_id', $user->company_id)
                : $user->company_id;

            $schedule = BackupSchedule::where('company_id', $companyId)->first();

            return response()->json(['data' => $schedule], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to fetch schedule', 'error' => $e->getMessage()], 500);
        }
    }

    public function updateSchedule(Request $request)
    {
        try {
            $user = Auth::user();
            $companyId = $user->isSuperAdmin()
                ? $request->get('company_id', $user->company_id)
                : $user->company_id;

            $validated = $request->validate([
                'frequency' => 'required|in:daily,weekly,monthly',
                'time' => 'required|regex:/^\d{2}:\d{2}(:\d{2})?$/',
                'day_of_week' => 'nullable|integer|between:0,6',
                'day_of_month' => 'nullable|integer|between:1,31',
                'is_active' => 'boolean',
                'retention_days' => 'nullable|integer|min:1|max:3650',
                'timezone' => 'nullable|string|max:64',
            ]);

            $validated['company_id'] = $companyId;
            $validated['created_by'] = $user->id;

            if (!isset($validated['retention_days']) || !$validated['retention_days']) {
                $validated['retention_days'] = $this->parseDefaultRetention();
            }

            $schedule = BackupSchedule::updateOrCreate(
                ['company_id' => $companyId],
                $validated
            );

            $schedule->next_run_at = $this->calculateNextRun($schedule);
            $schedule->save();

            return response()->json(['message' => 'Schedule saved', 'data' => $schedule], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to save schedule', 'error' => $e->getMessage()], 500);
        }
    }

    public function runBackup(DatabaseBackup $backup): void
    {
        $backup->update(['status' => 'running', 'started_at' => now()]);

        try {
            $connection = config('database.default');
            $config = config('database.connections.' . $connection);

            $host = $config['host'] ?? '127.0.0.1';
            $port = $config['port'] ?? '5432';
            $database = $config['database'];
            $username = $config['username'];
            $password = $config['password'];

            $companyDir = 'backups/' . ($backup->company_id ?? 'system');
            $disk = config('backup.disk', 'local');

            Storage::disk($disk)->makeDirectory($companyDir);

            $filename = $companyDir . '/' . Str::slug($backup->name) . '_' . time() . '.sql.gz';
            $tempPath = sys_get_temp_dir() . '/' . basename($filename);

            if ($connection === 'pgsql') {
                $command = sprintf(
                    'PGPASSWORD=%s pg_dump -h %s -p %s -U %s -d %s --no-owner --no-acl -Z 9 -f %s 2>&1',
                    escapeshellarg($password),
                    escapeshellarg($host),
                    escapeshellarg($port),
                    escapeshellarg($username),
                    escapeshellarg($database),
                    escapeshellarg($tempPath)
                );
            } elseif ($connection === 'mysql') {
                $command = sprintf(
                    'mysqldump -h %s -P %s -u %s -p%s %s | gzip > %s 2>&1',
                    escapeshellarg($host),
                    escapeshellarg($port),
                    escapeshellarg($username),
                    escapeshellarg($password),
                    escapeshellarg($database),
                    escapeshellarg($tempPath)
                );
            } else {
                throw new \Exception("Unsupported database driver: {$connection}");
            }

            $output = [];
            $returnCode = 0;
            exec($command, $output, $returnCode);

            if ($returnCode !== 0) {
                throw new \Exception(implode("\n", $output));
            }

            if (!file_exists($tempPath)) {
                throw new \Exception('Backup file was not created');
            }

            $fileSize = filesize($tempPath);
            $stream = fopen($tempPath, 'r+');
            Storage::disk($disk)->writeStream($filename, $stream);
            fclose($stream);
            unlink($tempPath);

            $backup->update([
                'status' => 'completed',
                'file_path' => $filename,
                'file_size' => $fileSize,
                'completed_at' => now(),
                'logs' => $output,
            ]);
        } catch (\Exception $e) {
            $backup->update([
                'status' => 'failed',
                'error_output' => $e->getMessage(),
                'completed_at' => now(),
            ]);
        }
    }

    public function pruneOldBackups(): void
    {
        $schedules = BackupSchedule::where('is_active', true)->get();

        foreach ($schedules as $schedule) {
            $cutoff = now()->subDays($schedule->retention_days);

            DatabaseBackup::where('company_id', $schedule->company_id)
                ->where('status', 'completed')
                ->where('created_at', '<', $cutoff)
                ->chunk(50, function ($backups) {
                    foreach ($backups as $backup) {
                        if ($backup->file_path) {
                            $disk = config('backup.disk', 'local');
                            Storage::disk($disk)->delete($backup->file_path);
                        }
                        $backup->delete();
                    }
                });
        }

        $defaultRetention = $this->parseDefaultRetention();
        DatabaseBackup::whereNull('company_id')
            ->where('status', 'completed')
            ->where('created_at', '<', now()->subDays($defaultRetention))
            ->chunk(50, function ($backups) {
                foreach ($backups as $backup) {
                    if ($backup->file_path) {
                        $disk = config('backup.disk', 'local');
                        Storage::disk($disk)->delete($backup->file_path);
                    }
                    $backup->delete();
                }
            });
    }

    private function findBackup($id): ?DatabaseBackup
    {
        $user = Auth::user();
        $query = DatabaseBackup::query();

        if (!$user->isSuperAdmin()) {
            $query->where('company_id', $user->company_id);
        }

        return $query->find($id);
    }

    private function parseDefaultRetention(): int
    {
        $value = env('DEFAULT_PRUNE_OLD_BACKUP', '30_days');

        preg_match('/^(\d+)_(days|months)$/', $value, $matches);

        if (count($matches) !== 3) {
            return 30;
        }

        $num = (int) $matches[1];
        $unit = $matches[2];

        return $unit === 'months' ? $num * 30 : $num;
    }

    public function calculateNextRun(BackupSchedule $schedule): string
    {
        $timezone = $schedule->timezone ?? 'UTC';
        $time = $schedule->time;

        return match ($schedule->frequency) {
            'daily' => $this->nextDailyRun($time, $timezone),
            'weekly' => $this->nextWeeklyRun($time, $schedule->day_of_week ?? 0, $timezone),
            'monthly' => $this->nextMonthlyRun($time, $schedule->day_of_month ?? 1, $timezone),
            default => now()->addDay()->format('Y-m-d H:i:s'),
        };
    }

    private function nowInTz(string $timezone): \Carbon\Carbon
    {
        return now()->setTimezone($timezone);
    }

    private function nextDailyRun(string $time, string $timezone): string
    {
        $candidate = $this->nowInTz($timezone)->setTimeFromTimeString($time);
        return $candidate->isFuture()
            ? $candidate->setTimezone('UTC')->format('Y-m-d H:i:s')
            : $candidate->addDay()->setTimezone('UTC')->format('Y-m-d H:i:s');
    }

    private function nextWeeklyRun(string $time, int $dayOfWeek, string $timezone): string
    {
        $candidate = $this->nowInTz($timezone)->setTimeFromTimeString($time);
        if ($candidate->isFuture() && (int) $candidate->format('w') === $dayOfWeek) {
            return $candidate->setTimezone('UTC')->format('Y-m-d H:i:s');
        }
        return $this->nowInTz($timezone)->next($dayOfWeek)->setTimeFromTimeString($time)->setTimezone('UTC')->format('Y-m-d H:i:s');
    }

    private function nextMonthlyRun(string $time, int $dayOfMonth, string $timezone): string
    {
        $candidate = $this->nowInTz($timezone)->setTimeFromTimeString($time)->day($dayOfMonth);
        return $candidate->isFuture()
            ? $candidate->setTimezone('UTC')->format('Y-m-d H:i:s')
            : $candidate->addMonth()->setTimezone('UTC')->format('Y-m-d H:i:s');
    }
}
