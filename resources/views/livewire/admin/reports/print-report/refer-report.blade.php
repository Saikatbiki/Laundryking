<div>
    <!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>{{$lang->data['sales_report'] ?? 'Refer Report'}}</title>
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
    </div>
    <div class="row">
        <div class="col-12">
            <h5 class="fw-500">{{$lang->data['sales_report'] ?? 'Refer Report'}}</h5>
        </div>
        <div class="row">
            <div class="col-md-4">
                <label>{{$lang->data['start_date'] ?? 'Start Date'}} :</label>
                {{ \Carbon\Carbon::parse($from_date)->format('d/m/Y') }}
            </div>
            <div class="col-md-4">
                <label>{{$lang->data['end_date'] ?? 'End Date'}} : </label>
                {{ \Carbon\Carbon::parse($to_date)->format('d/m/Y') }}
            </div>
            
        </div>
        <div class="col-12">
            <div class="card mb-4 shadow-none">
                <div class="card-header p-4">
                </div>
                <div class="card-body p-0">
                    <div class="">
                        <table class="table table-bordered align-items-center mb-0 ">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['date'] ?? 'Date'}}</th>
                                    <th style="width: 20%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['customer'] ?? 'Referred by Customer'}}</th>
                                   
                                    <th style="width: 13%" class="text-uppercase text-secondary text-xs opacity-7">{{$lang->data['gross_total'] ?? 'Refer Amount'}}</th>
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
                    
                </div>
            </div>
        </div>
    </div>
    </body>
    </html>
</div>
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