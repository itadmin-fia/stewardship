<x-mail::message>
# HOTLUNCH ORDER FOR {{ $menu->starts_at->format('F d') }} - {{ $menu->ends_at->format('F d Y') }}

Please click on the link below if you would like to place hotlunch orders for {{ $menu->starts_at->format('F d') }} - {{ $menu->ends_at->format('F d') }}.

<x-mail::button :url="route('user_menu_order.create', $menu->id)">
Create Hotlunch Order
</x-mail::button>

Thanks,<br>

Business Office<br>
<a href="tel:+63822263103">(+ 63 82) 226-3103</a><br>

If you would like to stop receiving Hotlunch order notifications by email, <a href="{{$unsubscribe_link}}">please click here to unsubscribe</a>. 
</x-mail::message>
