{{-- @php
use App\Models\SettingSmtp;
use App\Models\SettingApplication;

$companyId = $email->company_id ?? null;
$setting_application = SettingApplication::where('company_id', $companyId)->first();
$setting_smtp = SettingSmtp::where('company_id', $companyId)->first();
@endphp --}}

@php
    use App\Models\SettingSmtp;
    use App\Models\SettingApplication;

    $companyId = $email->company_id ?? null;

    // Fetch SettingApplication
    if ($companyId) {
        $setting_application = SettingApplication::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->first();
        if (!$setting_application) {
            $setting_application = SettingApplication::withoutGlobalScopes()->first();
        }
    } else {
        $setting_application = SettingApplication::withoutGlobalScopes()->first();
    }

    // Fetch SettingSmtp
    if ($companyId) {
        $setting_smtp = SettingSmtp::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->first();
    } else {
        $setting_smtp = null;
    }

    // Fallback logos
    $headerLogo = $setting_application->app_logo ?? 'https://via.placeholder.com/32';
    $footerLogo = $setting_application->app_logo ?? 'https://via.placeholder.com/120x30?text=Betopia+Group';
@endphp


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $email->subject ?? '' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Base Reset */
        body,
        table,
        td,
        a {
            text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table,
        td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
            display: block;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f4f4f4;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        /* Template Layout */
        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #f4f4f4;
            padding-bottom: 40px;
            padding-top: 40px;
        }

        .main {
            background-color: #ffffff;
            margin: 0 auto;
            width: 100%;
            max-width: 600px;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        /* Header Section */
        .header {
            background-color: #ffffff;
            padding: 25px 40px;
        }

        .header-logo {
            max-height: 32px;
            width: auto;
            display: inline-block;
            vertical-align: middle;
            margin-right: 12px;
        }

        .header-title {
            font-size: 20px;
            font-weight: 600;
            color: #111827;
            display: inline-block;
            vertical-align: middle;
            margin: 0;
        }

        /* Line Separator */
        .divider {
            border: 0;
            border-top: 1px solid #eeeeee;
            margin: 0;
        }

        /* Body Content */
        .content {
            padding: 40px;
            background-color: #ffffff;
        }

        .body-text {
            color: #4b5563;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        /* Button Style */
        .btn-container {
            margin-top: 30px;
            margin-bottom: 10px;
        }

        .btn {
            background-color: #5c52e5;
            border-radius: 8px;
            color: #ffffff !important;
            display: inline-block;
            font-size: 16px;
            font-weight: 600;
            line-height: 1;
            padding: 16px 28px;
            text-decoration: none;
        }

        /* Static Footer */
        .footer {
            padding: 40px;
            background-color: #f9f9f9;
            border-top: 1px solid #eeeeee;
        }

        .footer-logo {
            max-height: 24px;
            opacity: 0.8;
        }

        .social-icons {
            text-align: right;
        }

        .social-icon {
            display: inline-block;
            margin-left: 8px;
        }

        .footer-details {
            color: #6b7280;
            font-size: 13px;
            line-height: 1.6;
            margin-top: 20px;
            text-align: left;
        }

        .footer-details p {
            margin: 4px 0;
        }

        .footer-links {
            margin-top: 20px;
            font-size: 13px;
            font-weight: 500;
            text-align: left;
        }

        .footer-links a {
            color: #3b82f6;
            text-decoration: none;
            margin-right: 10px;
        }

        .footer-links a:last-child {
            margin-right: 0;
        }

        @media screen and (max-width: 600px) {

            .content,
            .header,
            .footer {
                padding: 25px !important;
            }

            .social-icons {
                text-align: left;
                margin-top: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <table class="main" role="presentation" cellpadding="0" cellspacing="0">
            <!-- Header Section -->
            <tr>
                <td class="header" align="center">
                    <table width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td align="center">
                                @if(!empty($setting_application->app_logo))
                                    <img src="{{ $setting_application->app_logo }}" class="header-logo" alt="Logo">
                                @else
                                    <img src="https://via.placeholder.com/32" class="header-logo" alt="Logo">
                                @endif
                                {{-- <h1 class="header-title">Betopia Group</h1> --}}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <!-- Line Separator -->
            <tr>
                <td>
                    <hr class="divider">
                </td>
            </tr>

            <!-- Body Section -->
            <tr>
                <td class="content">
                    <div class="body-text">
                        {{-- <pre>{{ print_r($companyId, true) }}</pre>
                        <pre>{{ print_r($setting_application, true) }}</pre> --}}
                        {!! $body !!}
                    </div>

                    {{-- Call-to-Action --}}
                    @if(!empty($ctaUrl ?? '') && !empty($ctaText ?? ''))
                        <div class="btn-container">
                            <a href="{{ $ctaUrl }}" class="btn">{{ $ctaText }}</a>
                        </div>
                    @endif

                    {{-- Tracking Pixel for Mail --}}
                    <img src="https://campaign.betopialimited.com/emails-link/open/{{ $recipient->id ?? 0 }}/mail"
                        width="1" height="1" style="display:none!important;" alt="" />

                    @php
                        $pixelEnabled = config('email-tracking.tracking_pixel_enabled', false);
                        $pixelBaseUrl = config('email-tracking.tracking_pixel_url', '');
                    @endphp
                    @if($pixelEnabled && $pixelBaseUrl && isset($campaign) && isset($recipient))
                        <img src="{{ rtrim($pixelBaseUrl, '/') }}/campaign/{{ $campaign->id }}/{{ $recipient->id }}"
                             width="1" height="1" style="display:none!important;" alt="" />
                    @endif
                </td>
            </tr>

            <!-- Static Footer Section -->
            <tr>
                <td class="footer">
                    <table width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td align="left" valign="middle">
                                <img src="{{ $setting_application->app_logo ?? 'https://via.placeholder.com/120x30?text=Betopia+Group' }}"
                                    alt="Betopia Group" class="footer-logo">
                            </td>
                            <td align="right" valign="middle" class="social-icons">
                                <!-- Social links using simple images to mimic the screenshot -->
                                <a href="https://facebook.com/betopiagroup" class="social-icon"><img
                                        src="https://cdn-icons-png.flaticon.com/512/124/124010.png" width="24"
                                        alt="FB"></a>
                                <a href="https://linkedin.com/company/betopiagroup" class="social-icon"><img
                                        src="https://cdn-icons-png.flaticon.com/512/174/174857.png" width="24"
                                        alt="IN"></a>
                                <a href="https://youtube.com/@betopiagroup" class="social-icon"><img
                                        src="https://cdn-icons-png.flaticon.com/512/1384/1384060.png" width="24"
                                        alt="YT"></a>
                                <a href="https://twitter.com/betopiagroup" class="social-icon"><img
                                        src="https://cdn-icons-png.flaticon.com/512/5969/5969020.png" width="24"
                                        alt="X"></a>
                            </td>
                        </tr>
                    </table>

                    <div class="footer-details">
                        <p>&copy; {{ date('Y') }} Betopia Group. All rights reserved.</p>
                        <p>Level 6, 59 & 61, South Avenue, Lotus Kamal Tower-2</p>
                        <p>Gulshan Ave, Dhaka 1212.</p>
                        <p style="margin-top:15px; font-style: italic;">Betopia Group processes and analyzes your
                            activity in this email.</p>
                    </div>

                    <div class="footer-links">
                        <a href="https://betopiagroup.com">Betopia Group</a>
                        <a href="#">Privacy Policy</a> |
                        <a href="#">Terms</a> |
                        <a href="#">Help Center</a> |
                        <a href="#">Unsubscribe</a>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>