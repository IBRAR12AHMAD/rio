<!doctype html>
<html>
  <head>
    <meta name="viewport" content="width=device-width" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Password Reset Code</title>

    <!-- Start of CSS -->
    <style>
      / GLOBAL RESETS /
      img {
        border: none;
        -ms-interpolation-mode: bicubic;
        max-width: 100%;
        text-align: center;
      }

      body {
        background-color: #eaebed;
        font-family: sans-serif;
        -webkit-font-smoothing: antialiased;
        font-size: 14px;
        line-height: 1.4;
        margin: 0;
        padding: 0;
        -ms-text-size-adjust: 100%;
        -webkit-text-size-adjust: 100%;
      }

      table {
        border-collapse: separate;
        mso-table-lspace: 0pt;
        mso-table-rspace: 0pt;
        min-width: 100%;
        width: 100%;
      }

      table td {
        font-family: sans-serif;
        font-size: 14px;
        vertical-align: top;
      }

      .body {
        background-color: #eaebed;
        width: 100%;
      }

      .container {
        display: block;
        Margin: 0 auto !important;
        max-width: 580px;
        padding: 10px;
        width: 580px;
      }

      .content {
        box-sizing: border-box;
        display: block;
        Margin: 0 auto;
        max-width: 580px;
        padding: 10px;
      }

      .main {
        background: #ffffff;
        border-radius: 3px;
        width: 100%;
      }

      .header {
        padding: 20px 0;
      }

      .wrapper {
        box-sizing: border-box;
        padding: 20px;
      }

      .content-block {
        padding-bottom: 10px;
        padding-top: 10px;
      }

      .footer {
        clear: both;
        Margin-top: 10px;
        text-align: center;
        width: 100%;
      }

      .footer td,
      .footer p,
      .footer span,
      .footer a {
        color: #9a9ea6;
        font-size: 12px;
      }

      h1, h2, h3, h4 {
        color: #06090f;
        font-family: sans-serif;
        font-weight: 400;
        line-height: 1.4;
        margin: 0;
        margin-bottom: 30px;
      }

      h1 {
        font-size: 35px;
        font-weight: 300;
        text-align: center;
        text-transform: capitalize;
      }

      p, ul, ol {
        font-family: sans-serif;
        font-size: 14px;
        font-weight: normal;
        margin: 0;
        margin-bottom: 15px;
      }

      a {
        color: #ec0867;
        text-decoration: underline;
      }

      .btn-primary a {
        background-color: #ec0867;
        border-color: #ec0867;
        color: #ffffff;
      }

      @media only screen and (max-width: 620px) {
        table[class=body] h1 {
          font-size: 28px !important;
          margin-bottom: 10px !important;
        }

        table[class=body] p,
        table[class=body] ul,
        table[class=body] ol,
        table[class=body] td,
        table[class=body] span,
        table[class=body] a {
          font-size: 16px !important;
        }

        table[class=body] .wrapper,
        table[class=body] .article {
          padding: 10px !important;
        }

        table[class=body] .container {
          padding: 0 !important;
          width: 100% !important;
        }
      }
    </style>
    <!-- End of CSS -->
  </head>
  <body class="">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="body">
      <tr>
        <td>&nbsp;</td>
        <td class="container">
          <div class="header">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
              <tr>
                <td align="center" style="text-align: center;">
                  <a href="https://riphah.edu.pk/">
                    <img src="http://obe.riphah.edu.pk/public/assets/img/riphah-logo.png" height="40" alt="Riphah International University">
                  </a>
                </td>
              </tr>
            </table>
          </div>
          <div class="content">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
              <tr>
                <td>
                  <p>Dear User,</p>
                  <p>You recently requested to reset your password. Please find your reset code below: <strong>{{ $resetCode }}</strong></p>
                  <p>Use this code to reset your password.</p>
                  <p>To proceed, click the Continue button to navigate to the password reset page, where you can enter the code and complete the reset process.</p>
                  <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="padding-bottom: 50px;">
                    <tr>
                      <td align="center">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                          <tr>
                            <td>
                              <a href="{{ $resetPasswordUrl }}" target="_blank" style="padding: 10px 20px 10px 20px; background-color:#294e73;color: white;text-decoration: auto;">Continue</a>
                            </td>
                          </tr>
                        </table>
                      </td>
                    </tr>
                  </table>
                  <p>If you did not request this, please ignore this email.</p>
                </td>
              </tr>
            </table>
            <div class="footer" style="text-align: left;">
              <p>Best Regards,</p>
              <p><strong>Riphah International University</strong></p>
            </div>
        </td>
        <td>&nbsp;</td>
      </tr>
    </table>
  </body>
</html>
