<x-mail::message>
# {{ $isAdmin ? 'New check tour request' : 'Thanks for your check tour request' }}

@if ($isAdmin)
A customer requested a **check tour** review. Please follow up soon.
@else
We received your request to check this tour. Our team will contact you shortly.
@endif

**Guest**
- Name: {{ $booking->name }}
- Email: {{ $booking->email }}
- Phone: {{ $booking->phone }}
- Passengers: {{ $booking->pax_label ?: ($booking->adults.' adults / '.$booking->children.' children / '.$booking->infants.' infants') }}

**Tour**
- Cruise: {{ $booking->tour_name ?: '—' }}
- Option: {{ $booking->tour_option ?: '—' }}
- Estimated total: {{ $booking->total_price !== null ? '$'.$booking->total_price : '—' }}

**Schedule**
- Pickup: {{ $booking->pickup ?: '—' }} on {{ optional($booking->departure_date)->format('Y-m-d') ?: '—' }}
- Pickup bus / time: {{ $booking->pickup_bus ?: '—' }}
- Pickup address: {{ $booking->pickup_address ?: '—' }}
- Drop off: {{ $booking->dropoff ?: '—' }} on {{ optional($booking->end_date)->format('Y-m-d') ?: '—' }}
- Drop off bus / time: {{ $booking->dropoff_bus ?: '—' }}
- Drop off address: {{ $booking->dropoff_address ?: '—' }}

@if ($booking->messenger)
**Message**
{{ $booking->messenger }}
@endif

@if ($isAdmin)
<x-mail::button :url="rtrim(env('FRONTEND_URL', config('app.url')), '/').'/admin/bookings/'.$booking->id">
Open booking #{{ $booking->id }}
</x-mail::button>
@endif

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
