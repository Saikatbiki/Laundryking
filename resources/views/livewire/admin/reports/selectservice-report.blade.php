<div>
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col">
            <h5 class="fw-500 text-white">{{ $lang->data['service_report'] ?? 'Service Report - (' . $service_name->service_type_name . ')' }}</h5>
        </div>
        <div class="col-auto">
            <a data-bs-toggle="modal" wire:click="goBack" class="btn btn-icon btn-3 btn-white text-primary mb-0">
                <i class="fa fa-arrow-left me-2"></i> {{ $lang->data['back'] ?? 'Back to Service Report' }}
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header p-4">
                    <div class="row">
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive mb-4 table-wrapper-scroll-y my-custom-scrollbar">
                        <table class="table table-bordered align-items-center mb-0 ">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['customer_name'] ?? 'Customer Name'}}</th>
                                    <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['order_id'] ?? 'Order Info'}}</th>
                                    <th style="width: 10%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['service_amount'] ?? 'Service Amount'}}</th>
                                    <th style="width: 10%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['amount'] ?? 'Order Amount'}}</th>
                                    <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['quantity'] ?? 'Quantity'}}</th>
                                    <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['outlet'] ?? 'Outlet'}}</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($ordDetDet as $rows)
                                <tr>
                                    @php
                                        $servc_type = \App\Models\ServiceType::where('id', $rows->service_type_id)->where('is_active',1)->first();
                                        $id = $rows -> id;
                                        $a="/admin/service/type";
                                    @endphp
                                    
                                    <td style="width: 20%">
                                        <p class="text-xs px-4 mb-0">
                                            <span class="font-weight-bold">{{$rows->order->customer_name}}</span><br>
                                            <span class="font-weight-bold">{{$rows->order->phone_number}}</span>
                                        </p>
                                    </td>
                                    <td style="width: 20%">
                                        <p class="text-xs px-4 mb-0">
                                            @if($servc_type)
                                                <span class="font-weight-bold">Order Id: {{$rows->order->order_number}}</span><br>
                                                <span class="font-weight-bold">Order Date: {{ date('d/m/Y', strtotime($rows->order->order_date)) }}</span><br>
                                                <span class="font-weight-bold">Delivery Date: {{date('d/m/Y', strtotime($rows->order->delivery_date))}}</span>
                                            @endif
                                        </p>
                                    </td>
                                    @php
                                    $query = \App\Models\OrderDetails::query();
                                        $query->whereHas('service', function($q) {
                                            if($this->category){
                                                $q->where('service_category_id', $this->category);
                                            }
                                        });
                                        $query->whereHas('order', function($q) {
                                            if(Auth::user()->user_type==2){
                                                $q->whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date)->where('outlet_id', Auth::user()->outlet_id);
                                            }else{
                                                if($this->outlet){
                                                    $q->whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date)->where('outlet_id', $this->outlet);
                                                }else{
                                                    $q->whereDate('order_date', '>=', $this->from_date)->whereDate('order_date', '<=', $this->to_date);
                                                }
                                            }
                                        });

                                         $price = $query->where('service_type_id', $rows->service_type_id)->where('order_id', $rows->order->id)->first();
                                    @endphp
                                    <td style="width: 20%">
                                        <p class="text-xs px-4 mb-0">
                                            <span class="font-weight-bold">{{getCurrency()}}{{number_format($rows->service_price ,2)}}</span>
                                        </p>
                                    </td>
                                    <td style="width: 20%">
                                        <p class="text-xs px-4 mb-0">
                                            <span class="font-weight-bold">{{getCurrency()}}{{number_format($rows->order->total ,2)}}</span>
                                        </p>
                                    </td>
                                    <td style="width: 20%">
                                        <p class="text-xs px-4 mb-0">
                                            <span class="font-weight-bold">{{$rows->service_quantity}}</span>
                                        </p>
                                    </td>
                                    @php 
                                        $outlet_name = \App\Models\Outlet::where('id',$rows->order->outlet_id)->first();
                                    @endphp
                                    <td style="width: 20%">
                                        <p class="text-xs px-4 mb-0">
                                            <span class="font-weight-bold">{{$outlet_name->outlet_name ?? ''}}</span>
                                        </p>
                                    </td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                    <div class="row align-items-center px-4 mb-3">
                        <div class="col">
                        </div>
                        <div class="col">
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>