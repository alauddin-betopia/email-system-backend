<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $permissions = [
            ['name' => 'ai-summary', 'guard_name' => 'api', 'module' => 'ai', 'page_url' => 'email', 'backend_url' => 'email/summarize'],
            ['name' => 'ai-reply', 'guard_name' => 'api', 'module' => 'ai', 'page_url' => 'email', 'backend_url' => 'email/generate-reply'],
            ['name' => 'ai-rewrite', 'guard_name' => 'api', 'module' => 'ai', 'page_url' => 'email-template', 'backend_url' => 'email/rewrite'],
            ['name' => 'ai-compose', 'guard_name' => 'api', 'module' => 'ai', 'page_url' => 'email-template', 'backend_url' => 'email/compose'],
        ];

        foreach ($permissions as $perm) {
            DB::table('permissions')->updateOrInsert(
                ['name' => $perm['name'], 'guard_name' => $perm['guard_name']],
                $perm
            );
        }

        $role = DB::table('roles')->where('name', 'Super Admin')->first();
        if ($role) {
            $existing = DB::table('role_has_permissions')
                ->whereIn('permission_id', function ($q) {
                    $q->select('id')->from('permissions')->where('module', 'ai');
                })
                ->where('role_id', $role->id)
                ->pluck('permission_id')
                ->toArray();

            $newIds = DB::table('permissions')
                ->where('module', 'ai')
                ->whereNotIn('id', $existing)
                ->pluck('id')
                ->toArray();

            foreach ($newIds as $pid) {
                DB::table('role_has_permissions')->insert([
                    'permission_id' => $pid,
                    'role_id' => $role->id,
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('permissions')->where('module', 'ai')->delete();
    }
};
