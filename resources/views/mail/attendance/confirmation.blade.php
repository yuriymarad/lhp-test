<x-mail::message>
# You're registered, {{ $attendeeName }}!

Thanks for registering for **{{ $title }}**. We've saved your spot.

@if ($whenLabel)
**When:** {{ $whenLabel }}
@endif
@if ($whereLabel)
**Where:** {{ $whereLabel }}
@endif

We'll send you a reminder as the event gets closer.

See you there,<br>
{{ config('app.name') }}
</x-mail::message>
