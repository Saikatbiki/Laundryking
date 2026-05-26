<div>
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
        <style>
            @page {
               size: 2in 2in;
                margin: 0;
                height: 100%;
                margin: 0mm 0 0mm 0;
                orientation: portrait;

            }

            body {
                margin: 0px;
                font-family: Calibri;
            }

            @media screen {

                .header,
                .footer {
                    display: none;
                }
                .page-wrapper{
                    height: fit-content;
                }
            }
        </style>

    </head>
    <body>
        <div class="page-wrapper" >
            @php
                $i=1;
                $totalitemss = count($orderdetails);
            @endphp
            @foreach ($orderdetails as $item)
                @php
                    $service = \App\Models\Service::where('id', $item->order_details->service_id)->first();
                    $servicepices = $service->pieces;
                @endphp

                <div class="invoice-card">

                    @if($item->garment_name != '')

                        <div class="tag-generator">
                                     @php
                                        $generatorPNG = new Picqer\Barcode\BarcodeGeneratorPNG();
                                    @endphp
                                    <div class="withgarmentpc" style="padding-bottom: 0px; width: 7%; margin: 0px auto; margin-bottom: 10px; text-align:center;">
                                       {{-- <img style="margin:0px auto; display:block; margin-bottom:5px; width: 100%;" height="30px;" src="data:image/png;base64,{{ base64_encode($generatorPNG->getBarcode($item->garment_tag_id, $generatorPNG::TYPE_CODE_128)) }}">--}}

                                       {!! QrCode::size(100)->generate($item->garment_tag_id) !!}
                                    </div>
                                    

                                    <p style="font-size:26px; text-align:center;margin: 0px 0px 0px;"><b>{{ $item->garment_tag_id }}</b> </p>

                                    <h3 style='text-align:center; font-size: 18px; text-transform:uppercase; margin: 8px auto; margin-top: 0px; width: 50%;'>@if($delivery_type->id > 1) [ UR ] @endif</h3>
                                    
                                    <div style="position: relative;">
                                        <div style=" position: absolute; left: 0; top: 20px;transform: rotate(90deg);width: 80px; text-align: center;">{{$order->outlet->outlet_name ?? ""}}
                                        </div>
                                        <div style=" position: absolute; right: 0; top: 20px; transform: rotate(-90deg); width: 80px; text-align: center;">{{$order->outlet->outlet_name ?? ""}}</div>
                                    </div>
                                 @php
                                        $a=1;
                                        $addon = \App\Models\OrderAddonDetail::where('order_detail_id', $item->order_details->id)->get();
                                        
                                    @endphp
                                    
                                    <p class="custname" style="text-align:center; width:70px; text-transform:uppercase; margin: 0px auto; margin-bottom: 5px;">{{$customer->name}}</p>
                                    <h4 style="text-align:center; margin: 0px; font-size:16px; " class="item-title">
                                        <p style="text-align:center; width:90px; margin: 0px; display: inline-block;"><b>{{ $item->garment_name }}</b> <small><?php if($service->size !='') { ?> ({{$service->size}} in feet) <?php } ?></small></p>
                                         @if($item->order_details->color_code!="")
                                            <p style="text-align:center; font-weight:500; margin:5px 0;">{{ $item->order_details->color_code }}</p> 
                                        @endif
                                    </h4>
                                    
                                    <p style="text-align:center; text-transform:uppercase; margin:5px;">{{ $item->order_details->service_name }}</p>
                                    <div style="text-align: center; margin-bottom: 10px;"><span> ({{$i}} / {{ $totalitemss }}) </span></div>
                                   
                                    @if($addon)
                                        <p class="addon" style="text-align:center; text-transform:uppercase; font-size: 10px; margin:0px;">
                                            @if(count($addon) > $a) Addon : @endif
                                            @foreach($addon as $viewaddon)
                                                {{$viewaddon->addon_name}}
                                                @if(count($addon) > $a) , @endif  @php $a++; @endphp
                                            @endforeach
                                        </p>
                                    @endif
                                    
                                    
                                    @if($item->remarks != '')
                                        <p class="remark" style="font-size: 12px; width:100px; text-align: center; margin: 0px auto;"><small style="font-size: 12px; font-style: italic; text-align: center;display: block;">{{ $item->remarks }}</small></p>
                                    @endif

                                    <h3 style="text-align:center; text-transform:uppercase;">{{ \Carbon\Carbon::parse($order->delivery_date)->format('d/M/Y') }} {{ \Carbon\Carbon::parse($order->delivery_date)->format('l') }}</h3>

                                    
                                    <!-- <p style="text-align:center; text-transform:uppercase; margin:5px; font-size:12px; padding-bottom:10px;">{{ $item->order_details->brand }}</p> -->
                                   
                                    
                                </div>



                    @else

                        @if($servicepices > 1)
                            @for($j = 1; $j <= $servicepices; $j++)
                                <div class="tag-generator">
                                     @php
                                        $generatorPNG = new Picqer\Barcode\BarcodeGeneratorPNG();
                                    @endphp
                                    <div class="barcode" style="padding-bottom: 0px; width: 7%; margin: 0px auto; margin-bottom: 10px; text-align:center;">
                                        {{--<img style="margin:0px auto; display:block; margin-bottom:5px; width: 100%;" height="30px;" src="data:image/png;base64,{{ base64_encode($generatorPNG->getBarcode($order->order_number.'-'.$i, $generatorPNG::TYPE_CODE_128)) }}">--}}
                                        {!! QrCode::size(100)->generate($order->order_number.'-'.$i) !!}
                                    </div>
                                    

                                    <p style="font-size:26px; text-align:center;margin: 0px 0px 0px;"><b>{{ $order->order_number.'-'.$i }}</b> </p>

                                    <h3 style='text-align:center; font-size: 18px; text-transform:uppercase; margin: 8px auto; margin-top: 0px; width: 50%;'>@if($delivery_type->id > 1) [ UR ] @endif</h3>
                                    
                                    <div style="position: relative;">
                                        <div style=" position: absolute; left: 0; top: 20px;transform: rotate(90deg);width: 80px; text-align: center;">{{$order->outlet->outlet_name ?? ""}}
                                        </div>
                                        <div style=" position: absolute; right: 0; top: 20px; transform: rotate(-90deg); width: 80px; text-align: center;">{{$order->outlet->outlet_name ?? ""}}</div>
                                    </div>
                                 @php
                                        $a=1;
                                        $addon = \App\Models\OrderAddonDetail::where('order_detail_id', $item->order_details->id)->get();
                                        $jsonData = json_decode($service->pair_of, true);
                                        $firstElement = $jsonData[$j-1] ?? null;
                                    @endphp
                                    
                                    <p class="custname" style="text-align:center; width:70px; text-transform:uppercase; margin: 0px auto; margin-bottom: 5px;">{{$customer->name}}</p>
                                    <h4 style="text-align:center; margin: 0px; font-size:16px; " class="item-title">
                                        <p style="text-align:center; width:90px; margin: 0px; display: inline-block;"><b>{{ $service->service_name.'-'.$firstElement }}</b> <small><?php if($service->size !='') { ?> ({{$service->size}} in feet) <?php } ?></small></p>
                                         @if($item->order_details->color_code!="")
                                            <p style="text-align:center; font-weight:500; margin:5px 0;">{{ $item->order_details->color_code }}</p> 
                                        @endif
                                    </h4>
                                    
                                    <p style="text-align:center; text-transform:uppercase; margin:5px;">{{ $item->order_details->service_name }}</p>
                                    <div style="text-align: center; margin-bottom: 10px;"><span> ({{$i}} / {{ $totalitem }}) </span></div>
                                   
                                    @if($addon)
                                        <p class="addon" style="text-align:center; text-transform:uppercase; font-size: 10px; margin:0px;">
                                            @if(count($addon) > $a) Addon : @endif
                                            @foreach($addon as $viewaddon)
                                                {{$viewaddon->addon_name}}
                                                @if(count($addon) > $a) , @endif  @php $a++; @endphp
                                            @endforeach
                                        </p>
                                    @endif
                                    
                                    
                                    @if($item->remarks != '')
                                        <p class="remark" style="font-size: 12px; width:100px; text-align: center; margin: 0px auto;"><small style="font-size: 12px; font-style: italic; text-align: center;display: block;">{{ $item->remarks }}</small></p>
                                    @endif

                                    <h3 style="text-align:center; text-transform:uppercase;">{{ \Carbon\Carbon::parse($order->delivery_date)->format('d/M/Y') }} {{ \Carbon\Carbon::parse($order->delivery_date)->format('l') }}</h3>

                                    
                                    <!-- <p style="text-align:center; text-transform:uppercase; margin:5px; font-size:12px; padding-bottom:10px;">{{ $item->order_details->brand }}</p> -->
                                   
                                    
                                </div>
                            @endfor

                        @else
                            <div class="tag-generator">
                                @php
                                    $generatorPNG = new Picqer\Barcode\BarcodeGeneratorPNG();
                                @endphp
                                <div class="barcode" style="padding-bottom: 0px; width: 7%; margin: 0px auto; margin-bottom: 10px; text-align:center;">
                                        {{--<img style="margin:0px auto; display:block; margin-bottom:5px; width: 100%;" height="30px;" src="data:image/png;base64,{{ base64_encode($generatorPNG->getBarcode($order->order_number.'-'.$i, $generatorPNG::TYPE_CODE_128)) }}">--}}
                                        {!! QrCode::size(100)->generate($order->order_number.'-'.$i) !!}
                                    </div>
                                    

                                

                                <p style="font-size:26px; text-align:center;margin: 0px 0px 0px;">
                                    <b>{{ $order->order_number.'-'.$i }}</b> 
                                </p> 

                                <h3 style='text-align:center; font-size: 18px; text-transform:uppercase; margin: 8px auto; margin-top: 0px; width: 50%;'>@if($delivery_type->id > 1) [ UR ] @endif</h3>


                                <div style="position: relative;">
                                    <div style="
                                        position: absolute;
                                        left: 0;
                                        top: 20px;
                                        transform: rotate(90deg);
                                        width: 80px;
                                        text-align: center;
                                    ">{{$order->outlet->outlet_name ?? ""}}</div>
                                    <div style="
                                        position: absolute;
                                        right: 0;
                                        top: 20px;
                                        transform: rotate(-90deg);
                                        width: 80px;
                                        text-align: center;
                                    ">{{$order->outlet->outlet_name ?? ""}}</div>
                                </div>
                                
                                <p class="custname" style="text-align:center; width:70px; margin: 0px auto; margin-bottom: 5px; text-transform:uppercase; ">{{$customer->name}}</p>
                                <h4 style="text-align:center; margin: 0px; font-size:16px; " class="item-title">
                                    <p style="text-align:center; width:90px; margin: 0px; display: inline-block;"><b>{{ $service->service_name }}</b> <small><?php if($service->size !='') { ?> ({{$service->size}} in feet) <?php } ?></small></p>
                                    @if($item->order_details->color_code!="")
                                       <p style="text-align:center; font-weight:500; margin:5px 0;">{{ $item->order_details->color_code }}</p> 
                                    @endif
                                </h4>
                                
                                <p style="text-align:center; text-transform:uppercase; margin:5px 0;">{{ $item->order_details->service_name }}</p>
                                <div style="text-align: center; margin-bottom: 10px;"><span> ({{$i}} / {{ $totalitem }}) </span></div>
                                @php
                                    $a=1;
                                    $addon = \App\Models\OrderAddonDetail::where('order_detail_id', $item->order_details->id)->get();
                                @endphp
                                @if($addon)
                                    <p class="addon" style="text-align:center; text-transform:uppercase; font-size: 10px; margin:0px;">
                                        @if(count($addon) > $a) Addon : @endif
                                        @foreach($addon as $viewaddon)
                                            {{$viewaddon->addon_name}}
                                            @if(count($addon) > $a) , @endif  @php $a++; @endphp
                                        @endforeach
                                    </p>
                                @endif
                                
                                 @if($item->remarks != '')
                                   <p class="remark" style="font-size: 12px; width:100px; text-align: center; margin: 0px auto;"><small  style="font-size: 12px; font-style: italic; text-align: center;display: block;">{{ $item->remarks }}</small></p>
                                @endif

                                <h3 style="text-align:center; text-transform:uppercase;">{{ \Carbon\Carbon::parse($order->delivery_date)->format('d/M/Y') }} {{ \Carbon\Carbon::parse($order->delivery_date)->format('l') }}</h3>
                                
                               
                                <!-- <p style="text-align:center; text-transform:uppercase; margin:5px 0; font-size:12px; padding-bottom:10px;">{{ $item->order_details->brand }}</p> -->
                                
                                
                            </div>
                        @endif
                    @endif    
                </div>
                @php
                    $i++;
                @endphp
            @endforeach
        </div>
    </body>
    </html>

    <style>
@media print {
    .page-wrapper {
        margin: 5px auto; /* Center the content horizontally */
        text-align: center;
    }
    .invoice-card {
        margin: 5px auto; /* Center the invoice card horizontally with some margin */
        border: initial;
        border-radius: initial;
        width: 50mm;
        display: inline-block;
        text-align: left; /* Reset text alignment for content inside invoice card */
        padding: 0;
        font-size: 10px;
        line-height: 1.2; /* Adjust line height for vertically centered text */
        page-break-after: always; !important; /* Force a page break after each invoice card */
        page-break-inside: avoid; /* Avoid splitting the element across pages */
        display: block;
        
    }

    .tag-generator{
         page-break-after: always !important; /* Force a page break after each invoice card */
         page-break-inside: avoid; /* Avoid splitting the element across pages */
         display: grid;
         position: relative;
         height: auto !important;
         margin:0;
         padding: 0;
         line-height: 1;
       
    }

        .invoice-card + .invoice-card,
    .tag-generator + .tag-generator {
        margin-top: 0.05in; /* Reduce the top margin for the second and subsequent items */
    }

    .invoice-card:last-child,
    .tag-generator:last-child {
        page-break-after: auto !important; /* Remove the forced page break after the last item */
    }

    .invoice-card h4 {
        font-size: 12px !important;
    }

    .invoice-card h4 > p {
        max-width: 60% !important;
        margin: 0 auto !important;
    }

    .withgarmentpc img {
        width: 85% !important;
    }

    .barcode img {
        width: 80% !important;
    }

    

    p.addon{
        font-size: 12px;
    }

    p.remark span{
       margin-top: 5px; 
    }

    .withgarmentpc {
        width: 85% !important;
        margin: 0 auto !important;
    }

    .barcode {
        width: 80% !important;
        margin: 0 auto !important;
    }
    p span{
        font-size: 12px;
    }
    .remark {
    font-size: 12px;
    width: 100px;
    text-align: center;
    display: block; /* Use 'block' instead of 'inline' for block-level element behavior */
  }
    @page {
        size: 2in 3in;
        padding: 5px;
        font-size: 14px;
    }

    blockquote {
        display: block;
        page-break-before: avoid !important;
        page-break-inside: auto !important;
    }
    


}
    </style>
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