@php
use App\Models\Settings;

$companyId = $campaign->company_id ?? null;
$settings = Settings::where('company_id', $companyId)->first();
// Optional logging as per your original code
Log::info('Settings:', $settings ? $settings->toArray() : []);
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $campaign->subject ?? $campaign->name }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Base Reset */
        body, table, td, a { text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
        table { border-collapse: collapse !important; }
        body { height: 100% !important; margin: 0 !important; padding: 0 !important; width: 100% !important; background-color: #f1f5f9; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; }

        /* Template Layout */
        .wrapper { width: 100%; table-layout: fixed; background-color: #f1f5f9; padding-bottom: 40px; padding-top: 40px; }
        .main { background-color: #ffffff; margin: 0 auto; width: 100%; max-width: 600px; border-collapse: collapse; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }

        /* Header Section - Centered & White */
        .header { background-color: #ffffff; padding: 32px 40px; text-align: center; }
        .header img { max-height: 48px; width: auto; margin: 0 auto !important; display: block; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 700; color: #1e293b; letter-spacing: -0.025em; text-align: center; }

        /* Line Separator */
        .divider { border: 0; border-top: 1px solid #e2e8f0; margin: 0; }

        /* Body Content */
        .content { padding: 40px; background-color: #ffffff; }
        .body-text { color: #475569; font-size: 16px; line-height: 1.6; margin-bottom: 32px; }
        
        /* Button Style */
        .btn-container { margin-bottom: 32px; }
        .btn { background-color: #4f46e5; border-radius: 8px; color: #ffffff !important; display: inline-block; font-size: 16px; font-weight: 600; line-height: 1; padding: 16px 32px; text-decoration: none; transition: background-color 0.2s; }

        /* Thanking / Signature Section */
        .signature-section { padding: 24px 40px; background-color: #f8fafc; border-top: 1px solid #f1f5f9; }
        .signature-text { color: #334155; font-size: 15px; line-height: 1.5; }
        .signature-text strong { color: #4f46e5; }
        .signature-text a { color: #4f46e5; text-decoration: none; font-weight: 500; }

        /* Footer */
        .footer { padding: 40px; text-align: center; color: #94a3b8; font-size: 13px; background-color: #000000 }
        .footer p { margin: 8px 0; }
        .footer a { color: #64748b; text-decoration: underline; }

        @media screen and (max-width: 600px) {
            .content, .header, .signature-section { padding: 25px !important; }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <table class="main" role="presentation" cellpadding="0" cellspacing="0">
            <!-- Header Section -->
            <tr>
                <td class="header" align="center">
                    @if(!empty($settings->app_logo))
                        <img src="{{ $settings->app_logo }}" alt="{{ $settings->app_name ?? 'Company' }}" style="margin: 0 auto;">
                    @else
                        <h1 style="text-align: center;">{{ $settings->app_name ?? 'Company' }}</h1>
                    @endif
                </td>
            </tr>

            <!-- Line Separator -->
            <tr>
                <td><hr class="divider"></td>
            </tr>

            <!-- Body Section -->
            <tr>
                <td class="content">
                    <div class="body-text">
                        {!! $body !!}
                    </div>

                    {{-- Call-to-Action --}}
                    @if(!empty($ctaUrl ?? '') && !empty($ctaText ?? ''))
                        <div class="btn-container">
                            <a href="{{ $ctaUrl }}" class="btn">{{ $ctaText }}</a>
                        </div>
                    @endif

                    {{-- Tracking Pixel for Campaign --}}
                    <img src="https://campaign.betopialimited.com/emails-link/open/{{ $recipient->id ?? 0 }}/campaign"
                         width="1" height="1" style="display:none!important;" alt="" class="mail-open" />
                </td>
            </tr>

            <!-- Thanking / Professional Signature Section -->
            <tr>
                <td class="signature-section">
                    <div class="signature-text">
                        Best regards,<br>
                        <strong>{{ $settings->app_name ?? 'Company' }}</strong><br>
                        <span style="color: #64748b;">{{ $settings->app_title ?? '' }}</span><br>
                        <div style="margin-top: 8px;">
                            Email: <a href="mailto:{{ $settings->mail_from_address ?? '' }}">{{ $settings->mail_from_address ?? '' }}</a><br>
                            {{-- Website: <a href="{{ config('app.url') }}">{{ $settings->app_name ?? 'Company' }}</a> --}}
                        </div>
                    </div>
                </td>
            </tr>

            <!-- Footer Section -->
            <tr>
                <td class="footer">
                    <p>&copy; {{ date('Y') }} {{ config('app.name', 'Company') }}. All rights reserved.</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>