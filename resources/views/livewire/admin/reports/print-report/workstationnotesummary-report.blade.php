<div>
    <!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>{{$lang->data['workstation_report'] ?? 'Workstation Report'}}</title>
        <link href="https://fonts.googleapis.com/css?family=Calibri:400,700,400italic,700italic">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700&display=swap" rel="stylesheet">
        <script src="{{ asset('assets/vendors/font-awesome/css/font-awesome.css') }}" crossorigin="anonymous"></script>
        <script src="{{ asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}" crossorigin="anonymous"></script>
        <link href="{{ asset('assets/vendors/font-awesome/css/font-awesome.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
        <link id="pagestyle" href="{{ asset('assets/css/argon-dashboard.min28b5.css?v=2.0.0') }}" rel="stylesheet" />
        <link id="pagestyle" href="{{ asset('assets/css/style.css') }}" rel="stylesheet" />
    </head>
    <body onload="">
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col">
            <h5 class="fw-500">{{$lang->data['workstationnote_report'] ?? 'Workstation Note Summary Report'}}</h5>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4 shadow-none">
                <div class="card-header p-4">
                    <div class="card-header p-4">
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
                </div>
                <div class="card-body p-0 shadow-none">
                    <div class="table-responsive">
                        <table class="table table-bordered align-items-center mb-0 ">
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
                            
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row align-items-center px-4 mb-3">
                        <!-- <div class="col">
                            <span class="text-sm mb-0 fw-500">Total Orders:</span> <span class="text-sm text-dark ms-2 fw-600 mb-0"></span>
                        </div> -->
                        <div class="col">
                            @php
                                $order_pcs_quantity = App\Models\OrderDetailsDetail::where('order_id', $ordDetDet->order_id)->count();
                            @endphp
                            <span class="text-sm mb-0 fw-500">Total Order Pcs:</span> <span class="text-sm text-dark ms-2 fw-600 mb-0">{{ $order_pcs_quantity }}</span>
                        </div>
                        <div class="col">
                            
                        </div>
                        
                    </div>
            </div>
        </div>
    </div>
    </body>
    </html>
</div>
<style type="text/css">
    @media print{@page {size: landscape}}
</style>
<script type="text/javascript">
    "use strict";
    window.onload = function() {
        window.open('', '', 'left=0,top=0,width=800,height=600,toolbar=0,scrollbars=0,status=0');
        window.print();
        setTimeout(function() {
            window.close();
        }, 1);
    }
</script>