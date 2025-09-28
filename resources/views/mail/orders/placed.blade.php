<x-mail::message>
    # Order places successfully

    Thank you for your order. Your order number is: {{ $order->id }}

    <x-mail::button :url="$url">
        View Order
    </x-mail::button>

    Thanks,
    {{ config('app.name') }}
</x-mail::message>
