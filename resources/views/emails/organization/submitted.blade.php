<x-mail::message>
# Student Organization Account Application Received

Thank you for submitting your organization account application. Here are your details:

**Organization Name:** {{ $org->organization_name }}
**Abbreviation:** {{ $org->abbreviation }}
**President:** {{ $org->president_name }}
**Degree Program:** {{ $org->degree_program }}
**Year Level:** {{ $org->year_level }}
**Contact Number:** {{ $org->contact_number }}
**Email:** {{ $org->email }}
**Facebook Account:** {{ $org->facebook_account }}

Your application is now under review by the SAS Admin/Staff. You will receive another email once your account is approved and ready to use.

If you have questions, please contact SAS Admin.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
