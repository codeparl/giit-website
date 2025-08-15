@component('mail::message')

# Application Received – Global Institute of IT & Business

@component('mail::panel')
Dear {{ $data['name'] }}<br>

Thank you for applying to the Global Institute of IT & Business (GIIT).
We have successfully received your application for {{ $data['course'] }}<br>

Our admissions team will review your submission and contact you within 5 working days regarding the next steps.
If additional documents or information are required, we will notify you via email or phone.<br><br>


For any inquiries, please reach us at:
📧 Email: admissions@giit.ac.ug
📞 Phone: +256 702 945 602<br><br>


We appreciate your interest in joining GIIT and look forward to welcoming you to our community of innovators and leaders.


@endcomponent


Best regards,
Admissions Office<br>
{{ config('app.name') }}
@endcomponent

