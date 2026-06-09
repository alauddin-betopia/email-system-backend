@php
use App\Models\Settings;

$companyId = $email->company_id ?? null;
$settings = Settings::where('company_id', $companyId)->first();
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $email->subject ?? '' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* your existing CSS here */
    </style>
</head>

<body>
    <center>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td align="center">
                    <table class="container" role="presentation" cellpadding="0" cellspacing="0">
                        <!-- Header -->
                        <tr>
                            <td class="header">
                                @if(!empty($settings->app_logo))
                                <img src="{{ $settings->app_logo }}" alt="{{ $settings->app_name ?? 'Company' }}">
                                @else
                                <h1>{{ $settings->app_name ?? 'Company' }}</h1>
                                @endif
                            </td>
                        </tr>

                        <!-- Body -->
                        <tr>
                            <td class="body">
                                {!! $body !!}

                                @if(!empty($ctaUrl ?? '') && !empty($ctaText ?? ''))
                                <p>
                                    <a href="{{ $ctaUrl }}" class="btn">{{ $ctaText }}</a>
                                </p>
                                @endif

                                <img src="https://campaign.betopialimited.com/emails-link/open/{{ $recipient->id ?? 0 }}/mail"
                                    width="1" height="1" style="display:none!important;" alt="" class="mail-open" />

                                <div class="signature">
                                    Best regards,<br>
                                    <strong>{{ $settings->app_name ?? 'Company' }}</strong><br>
                                    <strong>{{ $settings->app_title ?? '' }}</strong><br>
                                    Email: <a href="mailto:{{ $settings->mail_from_address ?? '' }}">{{
                                        $settings->mail_from_address ?? '' }}</a><br>
                                    Website: <a href="{{ config('app.url') }}">{{ $settings->app_name ?? 'Company'
                                        }}</a>
                                </div>
                            </td>
                        </tr>

                        <!-- Footer -->
                        <tr>
                            <td class="footer">
                                <p>&copy; {{ date('Y') }} {{ $settings->app_name ?? 'Company' }}. All rights reserved.
                                </p>
                            </td>
                        </tr>

                    </table>
                </td>
            </tr>
        </table>
    </center>
</body>

</html>
