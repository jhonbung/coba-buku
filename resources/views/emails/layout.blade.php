<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $emailTitle ?? 'Bianca Veana Official Bookstore' }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F6F1EA; font-family: 'Segoe UI', Tahoma, Arial, sans-serif; color: #1F2937;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #F6F1EA; padding: 28px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 600px; background-color: #FFFFFF; border-radius: 12px; overflow: hidden; border: 1.5px solid #D8B77E;">
          <!-- Header -->
          <tr>
            <td style="background: #172B49; padding: 26px 28px; text-align: center; border-bottom: 2px solid #C6A16B;">
              <div style="font-size: 20px; font-weight: 700; letter-spacing: 3px; color: #FFFFFF; font-family: Georgia, serif;">BIANCA VEANA</div>
              <div style="font-size: 11px; letter-spacing: 2px; color: #DFBA7D; margin-top: 4px; text-transform: uppercase;">Official Author &amp; Bookstore</div>
            </td>
          </tr>

          <!-- Content -->
          <tr>
            <td style="padding: 28px 28px 22px; font-size: 14px; line-height: 1.65; color: #334155;">
              @yield('content')
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background-color: #FAF7F2; padding: 18px 28px; border-top: 1px solid #EBD4B2; font-size: 12px; color: #64748B; text-align: center; line-height: 1.6;">
              <strong style="color: #172B49;">Bianca Veana Official Bookstore</strong><br>
              Jl. Lawu No. 284, Mega Metropolitan Cinere<br>
              WhatsApp CS: <a href="https://wa.me/62817752901" style="color: #172B49; font-weight: 600; text-decoration: none;">0817752901</a> &bull;
              Email: <a href="mailto:biancanovelbook@gmail.com" style="color: #172B49; text-decoration: none;">biancanovelbook@gmail.com</a>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
