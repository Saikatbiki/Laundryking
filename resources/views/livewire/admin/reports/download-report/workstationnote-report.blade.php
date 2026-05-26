<div>
    <!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>{{$lang->data['outlet_report'] ?? 'Outlet Report'}}</title>
        <style>
            #main {
                border-collapse: collapse;
                line-height: 1rem;
                text-align: center;
            }
            th {
                background-color: rgb(101, 104, 101);
                Color: white;
                font-size: 0.75rem;
                line-height: 1rem;
                font-weight: bold;
                text-transform: uppercase;
                text-align: center;
                padding: 10px;
            }
            td {
                text-align: center;
                border: 1px solid;
                font-size: 0.75rem;
                line-height: 1rem;
            }
            .col {
                border: none;
                text-align: left;
                padding: 10px;
                font-size: 0.75rem;
                line-height: 1rem;
            }
        </style>
    </head>
    <body onload="">
    @php
        $workshop_report =App\Models\WorkshopReport::whereDate('created_at', '>=', $from_date)->whereDate('created_at', '<=', $to_date)->get();
            $lang = null;
            if (session()->has('selected_language')) {
                $lang = \App\Models\Translation::where('id', session()->get('selected_language'))->first();
            } else {
                $lang = \App\Models\Translation::where('default', 1)->first();
            }
    @endphp
    <h3 class="fw-500 text-dark">{{$lang->data['workstation_report'] ?? 'Workstation Note Summary Report'}}</h3>
    <table width="100%" cellpadding="0" cellspacing="0" border="0">

        <tr>
            <td class="col"> <label>{{$lang->data['start_date'] ?? 'Start Date'}}: </label>
                {{ \Carbon\Carbon::parse($from_date)->format('d/m/Y') }}</td>
            <td class="col"> <label>{{$lang->data['end_date'] ?? 'End Date'}}: </label>
                {{ \Carbon\Carbon::parse($to_date)->format('d/m/Y') }} </td>
        </tr>
    </table>
    <table id="main" width="100%" cellpadding="0" cellspacing="0">
        <thead class="table-dark">
        <tr>
            <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['outlet_id'] ?? 'Outlet'}}</th>
            <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['workshop_id'] ?? 'Workshop '}}</th>
            <th style="width: 10%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['report_id'] ?? 'Report Id'}}</th>
            <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['note'] ?? 'Note'}}</th>
            <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['created_by'] ?? 'Created By'}}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($workshop_report as $rows)
            <tr>
                @php
                    $outlet = App\Models\Outlet::where('id',$rows->outlet_id)->first();
                @endphp
                <td style="width: 20%">
                    <p class="text-xs px-3 mb-0">
                        <span class="text-xs px-3 mb-0">{{$outlet->outlet_name ??''}}</span>
                    </p>
                </td>
                @php
                    $workstation = App\Models\Workstation::where('id',$rows->workshop_id)->first();
                @endphp
                <td style="width: 20%">
                    <p class="text-xs px-3 mb-0">{{ $workstation->workstation_name ??'' }}</p>
                </td>
                <td style="width: 10%">
                    <p class="text-xs px-3 mb-0">{{ $rows->report_id ??'' }}</p>
                </td>
                <td style="width: 20%">
                    <p class="text-xs px-3 mb-0">{{ $rows->note ??'' }}</p>
                </td>
                @php
                    $created_by = App\Models\User::where('id',$rows->created_by)->first();
                @endphp
                <td style="width: 20%">
                    <p class="text-xs px-3 mb-0">{{ $created_by->name ??'' }}</p>
                </td>
        @endforeach
        </tbody>
    </table>
    <br /> <br />

    </body>
    </html>
</div>