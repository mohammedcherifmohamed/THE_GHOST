{!! __('site.layout.form_strings.mail_heading') !!}

{!! __('site.layout.form_strings.mail_label_name') !!}{!! $inquiry['name'] !!}
{!! __('site.layout.form_strings.mail_label_company') !!}{!! $inquiry['company'] ?? '-' !!}
{!! __('site.layout.form_strings.mail_label_email') !!}{!! $inquiry['email'] !!}
{!! __('site.layout.form_strings.mail_label_phone') !!}{!! $inquiry['phone'] !!}

{!! __('site.layout.form_strings.message') !!}:
{!! $inquiry['message'] !!}
