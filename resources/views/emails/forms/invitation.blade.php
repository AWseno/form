<x-mail::message>
# You have been invited to complete a form

**{{ $form->title }}**

{{ $form->description }}

Please click the button below to access the form. This invitation is unique to you.

<x-mail::button :url="$url">
Go to Form
</x-mail::button>

Access Code: **{{ $invitation->code }}**

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
