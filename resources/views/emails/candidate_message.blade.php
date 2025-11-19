<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $subjectLine }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <h2>Hello {{ $candidate->name }},</h2>

    <p>{!! nl2br(e($messageBody)) !!}</p>

    <p>Best regards,<br>Your Company</p>
</body>
</html>
