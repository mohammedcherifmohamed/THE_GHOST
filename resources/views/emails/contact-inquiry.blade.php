<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="utf-8">
  <title>{{ __('site.layout.form_strings.mail_heading') }}</title>
</head>
<body style="margin:0;padding:24px;background-color:#f4f5f7;font-family:Arial,Helvetica,sans-serif;color:#11162C;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;border:1px solid #D8DCE8;overflow:hidden;">
    <tr>
      <td style="background:#11162C;color:#ffffff;padding:20px 24px;">
        <h1 style="margin:0;font-size:20px;line-height:1.3;">{{ __('site.layout.form_strings.mail_heading') }}</h1>
      </td>
    </tr>
    <tr>
      <td style="padding:24px;">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="6" style="border-collapse:collapse;font-size:15px;line-height:1.5;">
          <tr>
            <td style="width:140px;font-weight:bold;color:#4A5168;vertical-align:top;">{{ __('site.layout.form_strings.name') }}:</td>
            <td style="color:#11162C;">{{ $inquiry['name'] }}</td>
          </tr>
          <tr>
            <td style="width:140px;font-weight:bold;color:#4A5168;vertical-align:top;">{{ __('site.layout.form_strings.company') }}:</td>
            <td style="color:#11162C;">{{ $inquiry['company'] ?? '-' }}</td>
          </tr>
          <tr>
            <td style="width:140px;font-weight:bold;color:#4A5168;vertical-align:top;">{{ __('site.layout.form_strings.email') }}:</td>
            <td style="color:#11162C;"><a href="mailto:{{ $inquiry['email'] }}" style="color:#C02A4D;">{{ $inquiry['email'] }}</a></td>
          </tr>
          <tr>
            <td style="width:140px;font-weight:bold;color:#4A5168;vertical-align:top;">{{ __('site.layout.form_strings.phone') }}:</td>
            <td style="color:#11162C;">{{ $inquiry['phone'] }}</td>
          </tr>
        </table>

        <hr style="border:none;border-top:1px solid #D8DCE8;margin:20px 0;">

        <p style="margin:0 0 8px;font-weight:bold;color:#4A5168;font-size:14px;">{{ __('site.layout.form_strings.message') }}:</p>
        <div style="font-size:15px;line-height:1.6;color:#11162C;">{!! nl2br(e($inquiry['message'])) !!}</div>
      </td>
    </tr>
  </table>
</body>
</html>
