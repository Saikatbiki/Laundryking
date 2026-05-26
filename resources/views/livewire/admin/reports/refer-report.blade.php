<div>
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col">
            <h5 class="fw-500 text-white">{{$lang->data['refer_report'] ?? 'Refer Report'}}</h5>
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
                        <!-- <div class="col-md-4">
                        	<label>{{$lang->data['search'] ?? 'Search'}}</label>
                           <input type="text" class="form-control" wire:model="search" placeholder="Search by Customer Name & Phone Number">
                        </div> -->
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive mb-4 table-wrapper-scroll-y my-custom-scrollbar">
                        <table class="table table-bordered align-items-center mb-0 ">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['date'] ?? 'Date'}}</th>
                                    <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['customer'] ?? 'Referred by Customer'}}</th>
                                    <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['customer'] ?? 'Customer'}}</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
	                            @foreach($referlist as $row)
	                            	
	                                <tr>
	                                    <td style="width: 20%" >
	                                        <p class="text-xs px-3  mb-0">
	                                            {{\Carbon\Carbon::parse($row->created_at)->format('d/m/Y')}}
	                                        </p>
	                                    </td>
	                                    
	                                    <td style="width: 20%" >
	                                        <p class="text-xs px-3 mb-0">
	                                        	<span class="font-weight-bold">{{ $row->referredBy->name ?? '' }}</span><br>
			                                    <span class="font-weight-bold">{{ $row->referredBy->phone ?? '' }}</span>   
	                                        </p>
	                                    </td>

	                                    <td style="width: 20%" >
	                                        <p class="text-xs px-3 mb-0">
	                                        	<span class="font-weight-bold">{{ $row->name ?? '' }}</span><br>
			                                    <span class="font-weight-bold">{{ $row->phone ?? '' }}</span>   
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
                        <div class="col">
                         
                        </div>
                        <div class="col-auto">
                            <button type="button" wire:click="downloadFile()" class="btn btn-success me-2 mb-0">{{$lang->data['download_report'] ?? 'Download Report'}}</button>
                            <a href="{{url('admin/reports/print-report/refer/'.$from_date.'/'.$to_date)}}" target="_blank">
                                <button type="submit" class="btn btn-warning mb-0">{{$lang->data['print_report'] ?? 'Print Report'}}</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>