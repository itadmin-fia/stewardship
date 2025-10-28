<x-mail::message>
{!! html_entity_decode($notification->html) !!}

<x-mail::button :url="$notification->context->approval_link()">
Review Purchase Order Approval
</x-mail::button>

Thanks,<br>

Business Office<br>
<a href="tel:+63822263103">(+ 63 82) 226-3103</a><br>

If you would like to stop receiving Hotlunch order notifications by email, <a href="{{$unsubscribe_link}}">please click here to unsubscribe</a>. 
</x-mail::message>
