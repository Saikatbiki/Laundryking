<div>
    <div class="row align-items-center justify-content-between mb-4">
        <div class="col">
            <h5 class="fw-500 text-white">{{$lang->data['workstationnote_report'] ?? 'Workstation Note Report'}}</h5>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header p-4">
                    <div class="row">
                        <div class="col-md-4">
                            <label>{{$lang->data['search_note'] ?? 'Search Note'}}</label>
                            <input type="text" class="form-control" placeholder="{{ $lang->data['search_here'] ?? 'Search here' }}" wire:model="search">
                        </div>
                        <div class="col-md-4">
                            <label>{{$lang->data['start_date'] ?? 'Start Date'}}</label>
                            <input type="date" class="form-control" wire:model="from_date">
                        </div>
                        <div class="col-md-4">
                            <label>{{$lang->data['end_date'] ?? 'End Date'}}</label>
                            <input type="date" class="form-control" wire:model="to_date">
                        </div>

                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive mb-4 table-wrapper-scroll-y my-custom-scrollbar">
                        <table class="table table-bordered align-items-center mb-0 ">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 22%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['outlet_id'] ?? 'Outlet'}}</th>
                                    <th style="width: 12%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['report_date'] ?? 'Report Date'}}</th>
                                    <th style="width: 10%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['workshop_id'] ?? 'Workshop '}}</th>
                                    <th style="width: 10%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['report_id'] ?? 'Report Id'}}</th>
                                    <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['note'] ?? 'Note'}}</th>
                                    <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['created_by'] ?? 'Created By'}}</th>
                                    <th style="width: 10%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['created_by'] ?? 'Action'}}</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($workshop_report as $rows)
                                <tr>
                                    @php
                                        $outlet = App\Models\Outlet::where('id',$rows->outlet_id)->first();
                                    @endphp
                                    <td style="width: 10%">
                                        <p class="text-xs px-3 mb-0">
                                            <span class="text-xs px-3 mb-0">{{$outlet->outlet_name ??''}}</span>
                                        </p>
                                    </td>
                                    <td style="width: 15%">
                                        <p class="text-xs px-3 mb-0">
                                            <span class="text-xs px-3 mb-0">{{$rows->created_at??''}}</span>
                                        </p>
                                    </td>
                                    @php
                                        $workstation = App\Models\Workstation::where('id',$rows->workshop_id)->first();
                                    @endphp
                                    <td style="width: 10%">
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
                                    <td style="width: 20%">
                                        <a href="{{url('admin/reports/workstation-note-summary/'.$rows->id)}}" target="_blank">
                                            <button type="button" class="btn btn-primary">View</button>
                                        </a>
                                    </td>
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
                            <a href="{{url('admin/reports/print-report/workstationnote/'.$from_date.'/'.$to_date.'/'.$workstation)}}" target="_blank">
                                <button type="submit" class="btn btn-warning mb-0">{{$lang->data['print_report'] ?? 'Print Report'}}</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>