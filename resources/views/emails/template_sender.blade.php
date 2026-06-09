<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $subject ?? 'Email from ' . config('app.name') }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f9f9f9;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            border: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
<div class="email-container">

    <?php 
        $html_file = str_replace('{%name%}', $data['name'], $data['body']);
    ?>

    {!! $html_file !!}

</div>
</body>
</html>
