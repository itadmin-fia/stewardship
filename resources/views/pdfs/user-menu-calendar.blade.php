<!DOCTYPE html>
<html>
<head>
	<title>{{ $startDate }} Menu Orders</title>
	<style>
        * {
            padding: 0;
            margin:0;
        }
        html {
            font-size: 12px;
            font-family: Helvetica, Arial, sans-serif;
        }
        table {
            table-layout: fixed;
            border-collapse: collapse;
        }
        .w-full {
            width: 100%;
        }
        .th {
            font-size: 1rem;
            border-bottom: 2px solid #3490dc;
            padding: .5rem 1rem;
        }
        .td {
            font-size: 1rem;
            padding: 1rem 1rem;
            border: 1px solid #e3eefb;
            vertical-align: top;
        }
        .sub-td {
            font-size: .85rem;
            padding: .25rem;
            vertical-align: middle;
        }
        .text-left {
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .mb-1 {
            margin-bottom: .25rem;
        }

        .py-1 {
            padding-top: .5rem;
            padding-bottom: .5rem;
        }
        .px-2 {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        .mt-2 {
            margin-top: 1rem;
        }

        .mt-10 {
            margin-top: 2rem;
        }
        thead { display: table-header-group; }
        tfoot { display: table-row-group; }
        tr { page-break-inside: avoid; }
        .wysiwyg-content ol:has(li[data-list="bullet"]) {
            list-style-type: disc;
            list-style-position: inside;
        }
        .wysiwyg-content {
            background-color: #eeeeee;
            padding: 1rem;
        }

        .wysiwyg-content ol {
            list-style-type: decimal;
            list-style-position: inside;
        }
        
    </style>
</head>
<body>
	
	<div class="px-2">

        <h1>{{ $startDate }} Menu Orders</h1>
    

        <table class="mt-10 w-full">
            <thead>
                <tr>
                    @if(!$menu->disable_weekends)
                        <th width="80" class="text-left th">Sunday</th>
                    @endif
                    <th width="80" class="text-left th">Monday</th>
                    <th width="80" class="text-left th">Tuesday</th>
                    <th width="80" class="text-left th">Wednesday</th>
                    <th width="80" class="text-left th">Thursday</th>
                    <th width="80" class="text-left th">Friday</th>
                    @if(!$menu->disable_weekends)
                        <th width="80" class="text-left th">Sat</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($days as $week)
                        <tr>
                            @foreach($week['days'] as $day)
                            
                                <td width="80" class="text-left td">
                                    @if($day)
                                    <div class="mb-1">
                                        <p class="mb-1">{{ $day['date'] }}</p>
                                        <h3 class="mb-1">{{ $day['menu_item']['name'] }}</h3>
                                        <div class="wysiwyg-content">
                                            {!! $day['description'] !!}
                                        </div>
                                    </div>
                                    <div class="">
                                        <table class="w-full">
                                        @foreach($day['staff'] as  $staff)
                                            @if($staff['meal_type'])
                                                
                                                <tr>
                                                    <td class="sub-td">{{ $staff['name'] }}</td>
                                                    <td class="sub-td text-right">{{ $staff['meal_type'] }}</td>
                                                </tr>
                                                
                                            @endif
                                        @endforeach
                                        @foreach($day['students'] as  $student)
                                            @if($student['meal_type'])
                                                <tr>
                                                    <td class="sub-td">{{ $student['name'] }}</td>
                                                    <td class="sub-td text-right">{{ $student['meal_type'] }}</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                        </table>
                                    </div>
                                    @endif
                                </td>
                            
                            @endforeach  
                        </tr>
                @endforeach
                
            </tbody>
        </table>

    </div>

</body>

</html>