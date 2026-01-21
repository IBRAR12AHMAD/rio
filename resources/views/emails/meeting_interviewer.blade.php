<!DOCTYPE html>
<html>
<head>
    <title>Interview Scheduled - Organizer</title>
    <meta charset="UTF-8">
</head>
<body style="font-family: Arial, sans-serif; background-color: #f5f7fa; padding: 20px; margin: 0;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);">
        <tr>
            <td style="padding: 10px; text-align: center;">
                <img src="http://obe.riphah.edu.pk/public/assets/img/riphah-logo.png" alt="Riphah Logo" style="height: 50px;">
            </td>
        </tr>
        <tr>
            <td style="padding: 30px; padding-top: 17px;">
                <h2 style="color: #003366;">{{ $eventTitle }} Interview Scheduled</h2>
                <p style="font-size: 16px; color: #333;">Dear Interviewer,</p>
                <p style="font-size: 16px; color: #333;">Assalamu Alykum</p>

                <p style="font-size: 16px; color: #333;">You have been scheduled as the <strong>Organizer</strong> for an interview. Here are the details:</p>

                <p><strong>Start Time:</strong> {{ \Carbon\Carbon::parse($startTime)->format('d M Y, h:i A') }}</p>
                <p><strong>End Time:</strong> {{ \Carbon\Carbon::parse($endTime)->format('d M Y, h:i A') }}</p>

                <p style="margin-top: 30px; text-align: center;">
                    <a href="{{ $eventLink }}" target="_blank" style="display: inline-block; padding: 12px 24px; background-color: #007bff; color: #fff; font-weight: bold; text-decoration: none; border-radius: 5px;">
                        Manage Meeting
                    </a>
                </p>
            </td>
        </tr>
        <tr style="background-color: #f1f1f1;">
            <td style="padding: 20px; text-align: center; font-size: 12px; color: #999;">
                © {{ now()->year }} Riphah International University. All rights reserved.
            </td>
        </tr>
    </table>
</body>
</html>
