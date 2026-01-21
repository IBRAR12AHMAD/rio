<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Application Request Created Successfully | Riphah International University</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body style="margin:0;padding:0;background-color:#f4f4f4;font-family:Arial,Helvetica,sans-serif;color:#333333;">
  <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
    <tr>
      <td align="center" style="padding:20px 10px;">
        <table width="700" cellpadding="0" cellspacing="0" role="presentation" style="max-width:700px;width:100%;background:white;border-radius:6px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,0.1);">
          <tr>
            <td align="center" style="padding:24px 20px 0;">
              <img src="http://obe.riphah.edu.pk/public/assets/img/riphah-logo.png" alt="Riphah Logo" width="180" height="70" style="display:block;border:0;outline:none;text-decoration:none;">
            </td>
          </tr>
          <tr>
            <td style="padding:24px 30px 16px;background-color:#ffffff;">
              <p style="margin:0 0 12px;font-size:22px;color:#1f2937;">Application Created Successfully</p>
              <p style="margin:0 0 12px;color:#444444;font-size:15px;">
                Dear {{ $user->FullName }},
              </p>
              <p>Assalamu Alykum</p>
              <p style="margin:0 0 14px;color:#444444;font-size:15px;line-height:1.5;">
                Your application has been successfully registered in RIO system and is now undergoing the approval process.
              </p>
              <p style="margin:0 0 20px;color:#444444;font-size:14px;">
                <strong>Submission Date:</strong> {{ $creationDate ?? now()->format('d-m-Y H:i') }}
              </p>
              <!-- CTA button -->
              {{-- <table cellpadding="0" cellspacing="0" role="presentation" style="margin:0 0 18px;">
                <tr>
                  <td align="left">
                    <a href="{{ $ctaUrl ?? route('login') }}" target="_blank"
                       style="display:inline-block;padding:10px 18px;background-color:#294e73;color:#ffffff;text-decoration:none;border-radius:4px;font-weight:600;">
                      Continue
                    </a>
                  </td>
                </tr>
              </table> --}}
              <!-- signature -->
              <div style="margin-top:8px;color:#555555;font-size:14px;">
                <p style="margin:0 0 6px;">Regards,</p>
                <p style="margin:0;font-weight:600;color:#6b2b6b;">Rio Office</p>
                <p style="margin:2px 0 0;color:#666666;">IIMCT | Riphah International University</p>
              </div>
            </td>
          </tr>
          <tr>
            <td style="padding:18px 30px 24px;background-color:#f4f4f4;text-align:center;font-size:12px;color:#666666;">
              <p style="margin:0 0 6px;">This is an automated notification. Please do not reply to this email.</p>
              <p style="margin:0;">&copy; {{ date('Y') }} Riphah International University. All rights reserved.</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
