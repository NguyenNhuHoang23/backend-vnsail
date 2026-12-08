<x-mail::message>
# New contact form message

Someone submitted the contact form on the website.

**Guest**
- Name: {{ $contact->name ?: '—' }}
- Email: {{ $contact->email }}
- Phone: {{ $contact->phone }}
- Source: {{ $contact->source ?: 'website' }}

@if ($contact->message)
**Message**
{{ $contact->message }}
@endif

You can reply directly to this email to reach the customer.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
