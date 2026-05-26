
@php
    $printer_type = getPrinterType();
@endphp

        <!DOCTYPE html
        PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{$lang->data['print_invoice'] ?? 'Print Invoice'}}</title>
    <link href="https://fonts.googleapis.com/css?family=Calibri:400,700,400italic,700italic">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<style>
    @page {
        size: 3in 2in;
        margin: 0;
        height: 100%;
    }

     body {
        margin: 0;
        font-family: Calibri;
        font-size: 3.5vw; /* Adjust as needed */
    }
    .ordernum{
        font-size: 5.5vw; /* Adjust as needed */
    }

    

    .invoice-card {
       /* display: flex;
        flex-direction: column;
        width: 2.8in; /* Adjusted width for spacing and borders */
        padding: 10px;
        border-radius: 5px;
        margin: 0 auto;*/
    }

     @media print {
        .wrapper, .container, .packaging, .invoice-card {
            margin: 0;
            padding: 0;
            page-break-inside: avoid;
        }

        .invoice-card {
            border: none; /* Remove borders or ensure consistency */
        }

        p {
            margin: 0;
            padding: 0;
        }

        .withgarmentpc {
            display: flex;
            align-items: center;
            justify-content: center;
        }
    }

    /* Add any other styles you need here */
</style>
</head>
<body>
<div class="wrapper" style="margin-bottom:0px;">
    <div class="container">
        <div class="packaging" style="display: flex; align-items: center; gap: 5px; padding-top: 20px; justify-content: center;">
            <div class="leftside">
                @php
                    $generatorPNG = new Picqer\Barcode\BarcodeGeneratorPNG();
                @endphp
                {{--<div style=" padding-bottom: 8px;">
                    <img style="width: 80%; margin:0px auto; display:block; margin-bottom:5px;" src="data:image/png;base64,{{ base64_encode($generatorPNG->getBarcode($orderdetails->garment_tag_id, $generatorPNG::TYPE_CODE_128)) }}">
                </div>--}}
                <div class="withgarmentpc" style="margin-bottom: 0px; display: flex; align-items: center;">
                   {!! QrCode::size(100)->generate($orderdetails->garment_tag_id) !!}
                </div>
            </div>

            <div class="rightside">
                <div class="invoice-card"  style=" margin-bottom:0px; padding-bottom: 0px;">
                    @if($orderdetails)
                        @php
                            $service = \App\Models\Service::where('id', $orderdetails->order_details->service_id)->first();
                        @endphp
                        @if($tag_id==1)
                            <h3 class="ordernum" style="text-align: center; margin: 0px 0px 0px;"><b>{{ $orderdetails->garment_tag_id }}  </b></h3>
                        @endif
                            <p style="text-align: center; margin: 0px 0px 0px; font-weight: bold; font-size: 14px;">@if($orderdetails->order_details->order->delivery_type_id > 1) [ UR ] @endif</p>
                         

                        @php
                        $orderDetails = \App\Models\OrderDetailsDetail::where('order_id', $orderdetails->order_details->order->id)->get();
                        $totalOrderDetails = $orderDetails->count();
                        $garmentTagId = $orderdetails->garment_tag_id; // The specific garment_tag_id you're looking for
                        $rowNumber = 0;

                        foreach ($orderDetails as $index => $detail) {
                            if ($detail->garment_tag_id === $garmentTagId) {
                                $rowNumber = $index + 1; // Add 1 because $index starts at 0
                                break;
                            }
                        }
                        @endphp

                        @if($customer==1)
                            <p style="text-align: center; text-transform:uppercase; margin:0px;">{{$orderdetails->order_details->order->customer_name}}</p>
                        @endif
                        
                        @if($order_status==1)
                            @if ($orderdetails->status == 0)
                                <a style="text-align: center; text-transform:uppercase; margin:0px;">{{ $lang->data['pending'] ?? 'Pending' }}</a>
                            @elseif($orderdetails->status == 1)
                                <a style="text-align: center; text-transform:uppercase; margin:0px;"style="background:#83ce2d;">{{ $lang->data['confirm'] ?? 'Confirm' }}</a>
                            @elseif($orderdetails->status == 2)
                                <a style="text-align: center; text-transform:uppercase; margin:0px;">{{ $lang->data['picked_up'] ?? 'Picked Up' }}</a>
                            @elseif($orderdetails->status == 3)
                                <a style="text-align: center; text-transform:uppercase; margin:0px;"style="background:#FF597B;">{{ $lang->data['to_be_processed'] ?? 'To be Processed' }}</a>
                            @elseif($orderdetails->status == 4)
                                <a style="text-align: center; text-transform:uppercase; margin:0px;">{{ $lang->data['in_transit'] ?? 'In Transit' }}</a>
                            @elseif($orderdetails->status == 5)
                                <a style="text-align: center; text-transform:uppercase; margin:0px;">{{ $lang->data['processing'] ?? 'Processing' }}</a>
                            @elseif($orderdetails->status == 6)
                                <a style="text-align: center; text-transform:uppercase; margin:0px;">{{ $lang->data['sent_to_store'] ?? 'Sent to Store' }}</a>
                            @elseif($orderdetails->status == 7)
                                <a style="text-align: center; text-transform:uppercase; margin:0px;">{{ $lang->data['ready'] ?? 'Ready' }}</a>
                            @elseif($orderdetails->status == 8)
                                <a style="text-align: center; text-transform:uppercase; margin:0px;">{{ $lang->data['out_for_delivery'] ?? 'Out for Delivery' }}</a>
                            @elseif($orderdetails->status == 9)
                                <a style="text-align: center; text-transform:uppercase; margin:0px;">{{ $lang->data['delivered'] ?? 'Delivered' }}</a>
                            @elseif($orderdetails->status == 10)
                                <a style="text-align: center; text-transform:uppercase; margin:0px;">{{ $lang->data['cancel'] ?? 'Cancel' }}</a>
                            @elseif($orderdetails->status == 11)
                                <a style="text-align: center; text-transform:uppercase; margin:0px;">{{ $lang->data['out_for_pickup'] ?? 'Out for Pickup' }}</a>
                            @endif
                        @endif
                        @if($servic==1)
                            <p style="text-align: center; text-transform:uppercase; margin:0px;">{{ $orderdetails->order_details->service_name }}</p>
                        @endif
                        
                        @php
                            $garment_name_master = \App\Models\MasterSettings::where('master_title', 'garment_name')->first();
                            $srvc = $garment_name_master->master_value;
                            $jsonData = json_decode($service->pair_of, true);
                            if (is_array($jsonData)) {
                                $commaSeparatedString = implode(', ', $jsonData);
                            } 

                        @endphp
                        @if($srvc==1)
                            <p style="text-align: center; text-transform:uppercase; margin:0px;">{{$orderdetails->garment_name}}</p>
                        @endif
                        @if($service->pair_of)
                            <!-- <p style="text-align: center; text-transform:uppercase; margin:0px;">{{$commaSeparatedString}}</p> -->
                        @endif
                        @php
                            $outletname = \App\Models\Outlet::where('id',$orderdetails->order_details->order->outlet_id)->first();
                        @endphp
                        @if($outlet==1)
                            <p style="text-align: center; text-transform:uppercase; margin:0px;">{{$outletname->outlet_name}}</p>
                        @endif
                        

                        @if($order_number==1)
                        @php $totlaorder = \App\Models\OrderDetailsDetail::where('order_id', $orderdetails->order_details->order->id)->count(); @endphp
                            <p style="text-align: center; text-transform:uppercase; margin:0px; position: absolute; top:22%; right: 14%"><b>{{ $rowNumber }}/{{ $totalOrderDetails }}</b></p>
                        @endif

                        @php
                            $customer = \App\Models\Customer::where('id', $orderdetails->order_details->order->customer_id)->first();
                        @endphp
                        @if($address==1 && $customer->address != NULL)
                            <p style="text-align: center; text-transform:uppercase; margin:0px;">{{$customer->address}}</p>
                        @endif
                        @if($delivery_date==1)
                            <p style="text-align: center;  margin:5px;">{{ \Carbon\Carbon::parse($orderdetails->order_details->order->delivery_date)->format('d/M/Y') }} <?php echo date('l', strtotime(\Carbon\Carbon::parse($orderdetails->order_details->order->delivery_date)->format('d/M/Y'))); ?></p>
                        @endif

                        
                    @else
                        {{"No order found"}}
                    @endif
                </div>
            </div>
        </div>
    </div>            
</div>
</body>
</html>



<script type="text/javascript">
    // "use strict";
    // window.onload = function() {
    //     window.open('', '', 'left=0,top=0,width=800,height=600,toolbar=0,scrollbars=0,status=0');
    //     window.print();
    //     setTimeout(function() {
    //         window.close();
    //     }, 1);
    // }
</script>