<div>
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col">
            <h5 class="fw-500 text-white">{{$lang->data['stock_report'] ?? 'Stock Report'}}</h5>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header p-4">
                    <div class="row">
                        <div class="col-md-4">
                            <label>{{$lang->data['start_date'] ?? 'Start Date'}}</label>
                            <input type="date" class="form-control" wire:model="from_date">
                        </div>
                        <div class="col-md-4">
                            <label>{{$lang->data['end_date'] ?? 'End Date'}}</label>
                            <input type="date" class="form-control" wire:model="to_date">
                        </div>
                        <div class="col-md-4">
                            @if(Auth::user()->user_type==1)
                                <label>{{$lang->data['outlate_name'] ?? 'Outlet name'}}</label>
                                <select class="form-control" wire:model="outlet">
                                    <option value="0">Choose Outlet</option>
                                    @foreach($outlets as $outletss)
                                        <option value="{{ $outletss->id }}">{{ $outletss->outlet_name }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive mb-4 table-wrapper-scroll-y my-custom-scrollbar">
                        <table class="table table-bordered align-items-center mb-0 ">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 17%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['outlet_name'] ?? 'Outlet Name'}}</th>
                                    <th style="width: 30%" class="text-uppercase text-secondary text-xs  opacity-7">{{$lang->data['Stock'] ?? 'Stock'}}</th>
                                    <th style="width: 20%" class="text-uppercase text-secondary text-xs  opacity-7">{{$lang->data['delivered'] ?? 'Delivered'}}</th>
                                </tr>
                            </thead>
                        <tbody>
                            @foreach($orders as $row)
                                @php
                                    $stock = \App\Models\Order::where('outlet_id', $row->outlet_id)->whereIn('status', [2,3,4,5,6,7,8])->count();
                                    $delivered = \App\Models\Order::where('outlet_id', $row->outlet_id)->where('status',9)->count();
                                    $stock_garment = \App\Models\OrderDetails::with('order')
                                    ->whereHas('order', function ($query) use ($row) {
                                        $query->whereIn('status', [2, 3, 4, 5, 6, 7, 8])->where('outlet_id', $row->outlet_id);
                                    })
                                    ->sum('service_quantity');
                                @endphp

                                <tr>
                                    <td style="width: 15%" >
                                        <p class="text-xs px-3 mb-0">
                                            <span class="font-weight-bold">{{$row->outlet->outlet_name ?? ''}}</span>
                                        </p>
                                    </td>

                                    <td style="width: 30%" >
                                        <p class="text-xs px-3 font-weight-bold mb-0">Total Stock : {{ $stock }}</p>
                                        <p class="text-xs px-3 font-weight-bold mb-0">Total Pieces : {{ $stock_garment }}</p>
                                    </td>
                                    <td style="width: 20%" >
                                        <a data-bs-toggle="modal" wire:click="viewdelivered({{ $row->outlet_id }})" data-bs-target="#deliveryorder" type="button" class="text-xs px-3 font-weight-bold mb-0">Total Delivered : {{ $delivered }}</a>
                                        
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
                        <div class="col-auto">
                            <button type="button" wire:click="downloadFile()" class="btn btn-success me-2 mb-0">{{$lang->data['download_report'] ?? 'Download Report'}}</button>
                            <a href="{{url('admin/reports/print-report/stock/'.$from_date.'/'.$to_date.'/'.$outlet)}}" target="_blank">
                                <button type="submit" class="btn btn-warning mb-0">{{$lang->data['print_report'] ?? 'Print Report'}}</button>
                            </a>
                        </div>
                    </div>

                    <div wire:ignore.self class="modal fade" id="deliveryorder" tabindex="-1" role="dialog" aria-labelledby="deliveryorder" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h6 class="modal-title fw-600">
                                        Delivered Order</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form>
                                    <div class="modal-body">
                                        <div class="row g-3 align-items-center">
                                            <div class="col-md-12">
                                               
                                               @php
                                                    $delivered_order = \App\Models\Order::where('outlet_id', $outletid)->where('status',9)->get();
                                                @endphp
                                                <table class="table table-bordered align-items-center mb-0 ">
                                                    <thead class="bg-light">
                                                        <tr>
                                                            <th class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['order_number'] ?? 'Order Number'}}</th>
                                                            <th class="text-uppercase text-secondary text-xs  opacity-7">{{$lang->data['customer'] ?? 'Customer Name'}}</th>
                                                        </tr>
                                                    </thead>
                                                <tbody>
                                                @foreach($delivered_order as $dlvr)
                                                <tr>
                                                    <td>
                                                        <p class="text-xs px-3 mb-0">{{ $dlvr->order_number }}</p>
                                                    </td> 
                                                    <td>
                                                        <p class="text-xs px-3 mb-0">{{ $dlvr->customer_name }}</p>
                                                    </td>   
                                                </tr>
                                                @endforeach
                                                </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ $lang->data['cancel'] ?? 'Cancel' }}</button>
                                        <button type="submit" class="btn btn-primary" wire:click.prevent="update()">{{ $lang->data['save'] ?? 'Save' }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
</div>