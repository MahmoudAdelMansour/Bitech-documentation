@component('mail::message')
    ًHello {{ $developer->name }}

    Attention: Only **5 orders** left in your current subscription.

    We recommend that you renew your subscription before your balance expires so that you can continue using our services without interruption.

    Thank you<br>
    {{ config('app.name') }}
@endcomponent
