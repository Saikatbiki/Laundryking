<div>
    <!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
    <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>{{$lang->data['sales_report'] ?? 'Refer Report'}}</title>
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


    	$query = \App\Models\Customer::query();

    	$query->whereDate('created_at', '>=', $from_date)
    	->whereDate('created_at', '<=', $to_date);

    	$query->whereHas('referredBy', function($q) {
        	//$q->where('name', 'like', '%' . $search . '%');
    	})->with('referredBy');

    	$query->where(function ($query) {
		    $query->where('referrel_customer_id', '!=', 0)
		          ->Where('referrel_customer_id', '!=', NULL);
		});

		$referlist = $query->latest()->get();

        
    @endphp
    <h3 class="fw-500 text-dark">{{$lang->data['sales_report'] ?? 'Refer Report'}}</h3>
    <table width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td class="col"> <label>{{$lang->data['start_date'] ?? 'Start Date'}}: </label>
                {{ \Carbon\Carbon::parse($from_date)->format('d/m/Y') }}
            </td>
            <td class="col">
                <label>{{$lang->data['end_date'] ?? 'End Date'}}: </label>
                {{ \Carbon\Carbon::parse($to_date)->format('d/m/Y') }}
            </td>
        </tr>
    </table>
    <br /> <br />
    <table class="table table-bordered align-items-center mb-0" style="width:100%">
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

    <br> 
    </body>
    </html>
</div>