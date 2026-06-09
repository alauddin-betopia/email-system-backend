<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $campaign->subject ?? $campaign->name }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI',
                Roboto, Helvetica, Arial, sans-serif;
        }

        table {
            border-spacing: 0;
            width: 100%;
        }

        img {
            border: 0;
            outline: none;
            text-decoration: none;
            max-width: 100%;
        }

        .container {
            max-width: 600px;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            margin: 20px auto;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #007bff;
            padding: 20px;
            text-align: center;
        }

        .header img {
            max-width: 150px;
        }

        .header h1 {
            color: #ffffff;
            font-size: 24px;
            margin: 0;
        }

        .body {
            padding: 30px 40px;
            color: #333333;
            font-size: 16px;
            line-height: 1.6;
        }

        .body h2 {
            color: #111111;
            margin-top: 20px;
        }

        .body p {
            margin-bottom: 16px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #28a745;
            color: #ffffff !important;
            font-weight: bold;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }

        .btn:hover {
            background-color: #218838;
        }

        .attachment-notice {
            background-color: #e7f3ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 20px 0;
            font-size: 14px;
        }

        .signature {
            margin-top: 30px;
            font-size: 14px;
            color: #555555;
            line-height: 1.5;
        }

        .footer {
            background-color: #f8f9fa;
            padding: 20px 40px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
            border-top: 1px solid #e9ecef;
        }

        .footer a {
            color: #6c757d;
            text-decoration: underline;
        }

        @media screen and (max-width: 600px) {

            .body,
            .footer {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
@php
use App\Models\Settings;

$companyId = $campaign->company_id ?? null;
$settings = Settings::where('company_id', $companyId)->first();
// $companyId = 1;
// $settings = Settings::where('company_id', $companyId)->first();
Log::info('Settings:', $settings ? $settings->toArray() : []);
@endphp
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
                                {{-- <p>Dear  {{ $contact->name ?? 'there' }},</p> --}}

                                {{-- Main email content --}}
                                {!! $body !!}

                                {{-- Optional Call-to-Action --}}
                                @if(!empty($ctaUrl ?? '') && !empty($ctaText ?? ''))
                                <p>
                                    <a href="{{ $ctaUrl }}" class="btn">{{ $ctaText }}</a>
                                </p>
                                @endif
                                    <img src="https://campaign.betopialimited.com/emails-link/open/{{ $recipient->id ?? 0 }}/campaign" width="1" height="1"
                                        style="display:none!important;" alt="" class="mail-open" />

                                {{-- Attachment Notice --}}
                                {{-- @if($campaign->attachments && $campaign->attachments->count() > 0)
                                <div class="attachment-notice">
                                    <strong>Attachments:</strong> This email contains {{ $campaign->attachments->count() }} file(s).
                                    Please check your email client to download them.
                                </div>
                                @endif --}}

                                {{-- Professional Signature --}}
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
                                <p>&copy; {{ date('Y') }} {{ config('app.name', 'Company') }}. All rights reserved.</p>

                            </td>
                        </tr>

                    </table>
                </td>
            </tr>
        </table>
    </center>

</body>

</html>
