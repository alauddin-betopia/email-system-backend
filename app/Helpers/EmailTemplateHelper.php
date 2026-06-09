<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class EmailTemplateHelper
{
    public static function render(string $body, array $data = []): string
    {
        foreach ($data as $key => $value) {
            $body = str_replace('{{' . $key . '}}', $value, $body);
            // Log::info('Rendered email body -###- '.$value , ['body' => $body]);
        }

        return $body;
    }

    public static function defaultVariables($contact = null, $campaign = null,$recipient=null): array
    {
        return [
            'name'           => $contact->name ?? 'User',
            'email'          => $contact->email ?? '',
            'date'           => Carbon::now()->format('d M Y'),
            'company_name'   => config('app.name'),
            'campaign_name'  => $campaign->name ?? '',
        ];
    }

    function is_super_admin(): bool
    {
        $roleIds = auth()->user()->roles->pluck('id')->toArray();
        return in_array(1, $roleIds); // 1 = super admin ID
    }
}
