<div>
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col">
            <h5 class="fw-500 text-white">{{ $lang->data['garment_report'] ?? 'Garment Report - (' . $garment_name->service_name . ')' }}</h5>
        </div>
        <div class="col-auto">
            <a data-bs-toggle="modal" wire:click="goBack" class="btn btn-icon btn-3 btn-white text-primary mb-0">
                <i class="fa fa-arrow-left me-2"></i> {{ $lang->data['back'] ?? 'Back to Garment Report' }}
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header p-4">
                <div>
                    
                </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive mb-4 table-wrapper-scroll-y my-custom-scrollbar">
                        <table class="table table-bordered align-items-center mb-0 ">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 20%" class="text-uppercase text-secondary text-xs  opacity-7">{{$lang->data['customer'] ?? 'Customer Name'}}</th>
                                    <th style="width: 30%" class="text-uppercase text-secondary text-xs  opacity-7">{{$lang->data['order_number'] ?? 'Order Info'}}</th>
                                    <th style="width: 10%" class="text-uppercase text-secondary text-xs  opacity-7">{{$lang->data['garment_amount'] ?? 'Garment Amount'}}</th>
                                    <th style="width: 10%" class="text-uppercase text-secondary text-xs  opacity-7">{{$lang->data['order_amount'] ?? 'Order Amount'}}</th>
                                    <th style="width: 10%" class="text-uppercase text-secondary text-xs  opacity-7">{{$lang->data['qty'] ?? 'Quantity'}}</th>
                                    <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['outlet'] ?? 'Outlet'}}</th>
                                </tr>
                            </thead>
                            <tbody>
                            @if($ordDetDet)
                                @foreach($ordDetDet as $row)
                                    <tr>
                                        @php
                                            $a="/admin/service/edit/".$row->service_id;
                                        @endphp
                                        <td style="width: 20%" >
                                            <p class="text-xs px-3 mb-0">
                                                <span class="font-weight-bold">{{ $row->order->customer_name }}</span><br>
                                                <span class="font-weight-bold">{{ $row->order->phone_number }}</span>
                                            </p>
                                        </td>
                                        <td style="width: 30%" >
                                            <p class="text-xs px-3 mb-0">
                                            <span class="font-weight-bold">Order Id: {{$row->order->order_number}}</span><br>
                                            <span class="font-weight-bold">Order Date: {{ date('d/m/Y', strtotime($row->order->order_date)) }}</span><br>
                                            <span class="font-weight-bold">Delivery Date: {{date('d/m/Y', strtotime($row->order->delivery_date))}}</span>
                                            </p>
                                        </td>
                                        @php
                                            $amount = App\Models\OrderDetails::where('order_id', $row->order->id)->where('service_id', $row->service_id)->sum(\DB::raw('service_quantity * service_price'));
                                        @endphp
                                        <td style="width: 10%" >
                                            <p class="text-xs px-3 font-weight-bold mb-0"> {{getCurrency()}}{{ $amount }}</p>
                                        </td>
                                        <td style="width: 10%" >
                                            <p class="text-xs px-3 font-weight-bold mb-0"> {{getCurrency()}}{{number_format($row->order->total,2)}}</p>
                                        </td>
                                        <td style="width: 10%" >
                                            <p class="text-xs px-3 font-weight-bold mb-0">{{ $row->service_quantity }}</p>
                                        </td>
                                        @php
                                            $outlet = App\Models\Outlet::where('id', $row->order->outlet_id)->first();
                                        @endphp
                                        <td style="width: 20%" >
                                            <p class="text-xs px-3 font-weight-bold mb-0">{{ $outlet->outlet_name }}</p>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
