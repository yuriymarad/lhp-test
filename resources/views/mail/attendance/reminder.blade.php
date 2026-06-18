<x-mail::message>
# {{ $title }} is coming up

Hi {{ $attendeeName }}, this is a reminder that **{{ $title }}** starts in **{{ $leadLabel }}**.

@if ($whenLabel)
**When:** {{ $whenLabel }}
@endif
@if ($whereLabel)
**Where:** {{ $whereLabel }}
@endif

We look forward to seeing you,<br>
{{ config('app.name') }}
</x-mail::message>
