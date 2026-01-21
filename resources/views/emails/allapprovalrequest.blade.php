<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Application Approved</title>
</head>
<body>
    <p>Dear {{ $creator->name }},</p>
    <p>Assalamu Alykum</p>

    <p>We are pleased to inform you that your application 
    <strong>{{ $applicationform->id }}</strong> has been <b>fully approved</b> after all review steps.</p>

    <p>You can log in to the portal to review the final details.</p>

    <p>Regards,<br>
        Rio Office<br>
    Riphah International University</p>
</body>
</html>
