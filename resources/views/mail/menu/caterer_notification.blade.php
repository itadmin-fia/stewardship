<x-mail::message>
# HOTLUNCH ORDER FOR {{ $starts_at->format('F d') }} - {{ $ends_at->format('F d Y') }}

@foreach($selectedMenuItems as $selectedMenuItem)
<x-mail::panel>
{{ $selectedMenuItem->date->shiftTimezone('Asia/Manila')->format('m/d/Y') }}<br>
{{ $selectedMenuItem->menuItem->name }}<br>
{!! $selectedMenuItem->description !!}
<x-mail::table>
| Meal Type        | Count         |
| :--------------- | -------------:|
@foreach($selectedMenuItem->groupedMealTypes() as $name => $count)
| {{ str_replace('_', ' ', $name) }} | {{ $count }}  |
@endforeach
</x-mail::table>
</x-mail::panel>
<br>
<br>
@endforeach

Thanks,<br>

Business Office<br>
<a href="tel:+63822263103">(+ 63 82) 226-3103</a><br> 
</x-mail::message>
