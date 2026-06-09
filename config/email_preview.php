<?php
return [
    // Provider: postmark | mailgun | spamassassin | none
    'spamcheck_provider' => env('SPAMCHECK_PROVIDER', 'none'),
    'spamcheck_api_key' => env('SPAMCHECK_API_KEY', null),
    'mail_test_tag' => env('MAIL_TEST_TAG', 'test'),
];
