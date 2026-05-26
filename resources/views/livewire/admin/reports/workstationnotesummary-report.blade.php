<div>
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col">
            <h5 class="fw-500 text-white">{{$lang->data['workstationnote_report'] ?? 'Workstation Note Summary Report'}}</h5>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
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
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered align-items-center mb-0">
                            <thead class="bg-light">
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
                        </table>
                    </div>
                    <div class="table-responsive mb-4 table-wrapper-scroll-y my-custom-scrollbar">
                        <table class="table table-bordered align-items-center mb-0 ">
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
                                        <p class="text-xs px-3 mb-0 text-center">{{ $service->pieces }}</p>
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
                        <div class="col-auto">
                            <button type="button" wire:click="downloadFile()" class="btn btn-success me-2 mb-0">{{$lang->data['download_report'] ?? 'Download Report'}}</button>
                            <a href="{{url('admin/reports/print-report/workstationnotesummary/'.$reports_id)}}" target="_blank">
                                <button type="submit" class="btn btn-warning mb-0">{{$lang->data['print_report'] ?? 'Print Report'}}</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>