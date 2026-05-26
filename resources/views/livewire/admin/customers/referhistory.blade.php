<div>
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col">
            <h5 class="fw-500 text-white">{{ $lang->data['expense'] ?? 'Wallet History' }}</h5>
        </div>
        <div class="col-auto">
           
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
                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead class="bg-light">
                            <tr>
                                <th class="text-uppercase text-secondary text-xs opacity-7">{{ $lang->data['date'] ?? 'Date' }}</th>
                                <th class="text-uppercase text-secondary text-xs opacity-7 ps-2">{{ $lang->data['amount'] ?? 'Customer Name' }}</th>

                                <th class="text-uppercase text-secondary text-xs opacity-7 ps-2">{{ $lang->data['amount'] ?? 'Received Amount' }}</th>
                                <th class="text-uppercase text-secondary text-xs opacity-7 ps-2">{{ $lang->data['amount'] ?? 'Deducted Amount' }}</th>

                                <th class="text-uppercase text-secondary text-xs  opacity-7">{{ $lang->data['towards'] ?? 'Remarks' }}</th>
                                
                            </tr>
                            </thead>
                            <tbody>
                            @if(count($logdetails) >0)
                                @foreach ($logdetails as $row)
                                    <tr>
                                        <td>
                                            <p class="text-sm px-3 mb-0">{{ date('d/m/Y', strtotime($row->created_at)) }}</p>
                                        </td>
                                        <td>
                                            <p class="text-sm font-weight-bold mb-0">{{ $row->customer->name }}<br>{{ $row->customer->phone }}</p>
                                        </td>
                                        <td>
                                            <p class="text-sm px-3 mb-0">{{ getCurrency() }}{{number_format($row->receive_amount,2)}}</p>
                                        </td>
                                        <td class="text-sm px-3 mb-0">
                                            {{ getCurrency() }}{{number_format($row->deducted_amount,2)}}
                                        </td>
                                        <td>
                                            <p class="text-sm mb-0 text-uppercase">{{ $row->remarks }}</p>
                                        </td>
                                        
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" style="text-align: center;">
                                        <?php echo "No data found"; ?>
                                    </td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                         
                    </div>
                </div>
            </div>
        </div>
    </div>

    
</div>