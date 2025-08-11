@component('mail::message')
# New Contact Form Submission

**Name:** {{ $formData['name'] }}
**Email:** {{ $formData['email'] }}
**Subject:** {{ $formData['subject'] }}

---

**Message:**

@component('mail::panel')
{{ $formData['message'] }}
@endcomponent


Thanks,<br>
{{ config('app.name') }}
@endcomponent

