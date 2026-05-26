<div>
    <!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>{{$lang->data['outlet_report'] ?? 'Workstation Note Summary Report'}}</title>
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
        $workshop_report = \App\Models\WorkshopReport::where('id',$reports_id)->first();
        $ordDetDet = \App\Models\OrderDetailsDetail::where('workshop_report_id', $workshop_report->report_id)->first();
            $lang = null;
            if (session()->has('selected_language')) {
                $lang = \App\Models\Translation::where('id', session()->get('selected_language'))->first();
            } else {
                $lang = \App\Models\Translation::where('default', 1)->first();
            }
    @endphp
    <h3 class="fw-500 text-dark">{{$lang->data['workstation_report'] ?? 'Workstation Note Summary Report'}}</h3>

    <div class="container">
        <div class="row">
            <div class="col-md-4">
                @php
                    $outlet_name = App\Models\Outlet::where('id',$workshop_report->outlet_id)->first();
                    $workstation_name = App\Models\Workstation::where('id',$workshop_report->workshop_id)->first();
                @endphp
                <label>{{$lang->data['start_date'] ?? 'Outlet'}} : {{$outlet_name->outlet_name}}</label><br>
                <label>{{$lang->data['end_date'] ?? 'Workstation'}} : {{$workstation_name->workstation_name}}</label><br>
                <label>{{$lang->data['end_date'] ?? 'Report Id'}} : {{$workshop_report->report_id}}</label>
            </div>

        </div>
    </div>
    <br>
    <table width="100%" cellpadding="0" cellspacing="0" border="0">
    </table>
    <table id="main" width="100%" cellpadding="0" cellspacing="0">
        <thead class="table-dark">
        <tr>
            <th style="width: 10%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['order_no'] ?? 'Order No'}}</th>
            <th style="width: 10%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['order_date'] ?? 'Order Date'}}</th>
            <th style="width: 10%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['delivery_date'] ?? 'Delivery Date'}}</th>
            <th style="width: 10%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['pcs'] ?? 'Pcs'}}</th>
            <th style="width: 15%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['garment_details'] ?? 'Garment Details'}}</th>
            <th style="width: 15%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['services'] ?? 'Services'}}</th>
            <th style="width: 15%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['defects'] ?? 'Defects'}}</th>
            <th style="width: 15%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['brand'] ?? 'Brand'}}</th>
        </tr>
        </thead>
        <tbody>
            @php
                $totalQuantity = 0;
            @endphp
        
            <tr>
                @php
                    $order_number = App\Models\Order::where('id', $ordDetDet->order_id)->first();
                @endphp
                <td style="width: 10%">
                    <p class="text-xs px-3 mb-0">
                        <span class="text-xs px-3 mb-0">{{ $order_number->order_number ??''}}</span>
                    </p>
                </td>
                <td style="width: 10%">
                    <p class="text-xs px-3 mb-0">{{ \Carbon\Carbon::parse($order_number->order_date)->format('d/m/Y') ?? '' }}</p>
                </td>
                <td style="width: 10%">
                    <p class="text-xs px-3 mb-0">{{ \Carbon\Carbon::parse($order_number->delivery_date)->format('d/m/Y') ?? '' }}</p>
                </td>
                @php
                 $ord_details = App\Models\OrderDetails::where('id', $ordDetDet->order_detail_id)->first();
                    $service = App\Models\Service::where('id', $ord_details->service_id)->first();

                    $workstation_date = App\Models\SystemLog::where('system_logable_id', $ordDetDet->id)->where('system_logable_type', 'App\Models\OrderDetailsDetail')
                        ->whereJsonContains('new_value', ['status' => 4])
                        ->pluck('created_at')
                        ->first();
                    @endphp
                <td style="width: 10%">
                    <p class="text-xs px-3 mb-0">{{ $service->pieces }}</p>
                </td>
                <td style="width: 15%; text-align: center;">
                        <p class="text-xs px-3 mb-0" style="text-wrap:wrap;">{{ $service->service_name }} {{$ord_details->color_code??'' }}</p>

                        <span class="badge bg-light text-dark">{{ \Carbon\Carbon::parse($workstation_date)->format('d/m/Y') ?? '' }}</span>
                </td>
                <td style="width: 15%">
                        <p class="text-xs px-3 mb-0">{{ $ord_details->service_name }}</p>
                </td>
                <td style="width: 15%">
                    <p class="text-xs px-3 mb-0" style="text-wrap:wrap;">{{ $ordDetDet->remarks }}</p>
                </td>
                <td style="width: 15%">
                    @php
                        $brand = App\Models\Brand::where('id', $ordDetDet->brand_id)->first();
                    @endphp
                    <p class="text-xs px-3 mb-0">{{ $brand->brand_name ?? 'No Brand' }}</p>
                </td>
            </tr>
        </tbody>
    </table>
    <br /> <br />
        <div class="row align-items-center px-4 mb-3">
                        
                        <div class="col">
                            @php
                                $order_pcs_quantity = App\Models\OrderDetailsDetail::where('order_id', $ordDetDet->order_id)->count();
                            @endphp
                            <span class="text-sm mb-0 fw-500">Total Order Pcs:</span> <span class="text-sm text-dark ms-2 fw-600 mb-0">{{ $order_pcs_quantity }}</span>
                        </div>
                        <div class="col">
                            
                        </div>
                        
                    </div>
    </body>
    </html>
</div>