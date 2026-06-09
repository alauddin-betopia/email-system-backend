<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $permissions = [
            ['name' => 'backup-view', 'guard_name' => 'api', 'module' => 'backup', 'page_url' => 'backups', 'backend_url' => 'backup/get'],
            ['name' => 'backup-create', 'guard_name' => 'api', 'module' => 'backup', 'page_url' => 'backups', 'backend_url' => 'backup/trigger'],
            ['name' => 'backup-delete', 'guard_name' => 'api', 'module' => 'backup', 'page_url' => 'backups', 'backend_url' => 'backup/destroy/{id}'],
            ['name' => 'backup-download', 'guard_name' => 'api', 'module' => 'backup', 'page_url' => 'backups', 'backend_url' => 'backup/download/{id}'],
            ['name' => 'backup-schedule-manage', 'guard_name' => 'api', 'module' => 'backup', 'page_url' => 'backups', 'backend_url' => 'backup/schedule'],
        ];

        foreach ($permissions as $perm) {
            DB::table('permissions')->updateOrInsert(
                ['name' => $perm['name'], 'guard_name' => $perm['guard_name']],
                $perm
            );
        }

        $role = DB::table('roles')->where('name', 'Super Admin')->first();
        if ($role) {
            $permIds = DB::table('permissions')
                ->where('module', 'backup')
                ->whereNotIn('id', function ($q) use ($role) {
                    $q->select('permission_id')
                      ->from('role_has_permissions')
                      ->where('role_id', $role->id);
                })
                ->pluck('id')
                ->toArray();

            foreach ($permIds as $pid) {
                DB::table('role_has_permissions')->insert([
                    'permission_id' => $pid,
                    'role_id' => $role->id,
                ]);
            }
        }

        Artisan::call('permission:cache-reset');
    }

    public function down(): void
    {
        DB::table('permissions')->where('module', 'backup')->delete();
        Artisan::call('permission:cache-reset');
    }
};
