<?php
namespace App\Http\Livewire\Admin\Orders;
use App\Models\Addon;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\OrderDetailsDetail;
use App\Models\DeliveryType;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\ServiceDetail;
use App\Models\ServiceType;
use App\Models\Translation;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Country;
use App\Models\ServiceAddon ;
use App\Models\MasterSettings;
use App\Models\Payment;
use App\Models\Voucher;
use App\Models\CustomerAddresses;
use App\Models\Outlet;
use App\Models\User;
use App\Models\Pincode;
use App\Http\Helper\CommonHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class AddOrders extends Component
{
    use WithFileUploads;
    public $services,$search_query, $service_types_id, $order_id,$inputs = [],$selservices = [],$customer,$date,$delivery_date,$discount,$paid_amount,$payment_type,$deliverytype,$deliverychrg,$getchrg,$showdeliverytype,$assignoutlet,$deliverychrgamnt,$deliveryday,$cutoffchrge,$cutoffamount, $allcolor, $addonsubtotal,$deliveryname,$orderhistory,$totalorderamount,$totalorderrecvd,$totalorderoutstanding,$order,$outlet,$delivery_outlet,$assigndeliveryoutlet,$getoutlet,$getoutletname,$pickupaddress,$deliveryaddress,$instruction,$workstation, $expresschrg,$expresschrge, $showdeliverytypes, $default_delivery_outlet;

    public $payment_notes, $length, $breadth, $totalarea,$utr_number, $payment_mode,$cgst, $sgst, $cgst_percentage, $sgst_percentage, $orderbalance,$alreadypaid_amount, $pay_amount, $note,  $service_types, $contrycode, $default_country_code = 91, $service, $inputi, $prices = [], $quantity = [], $selected_type, $addons, $brands, $addonKey, $selected_addons = [], $colors = [], $remarkmsg = [], $remarkImage =[], $assignaddon, $assignBrand, $assignColor, $addRemark, $brandKey, $remarkKey, $colorKey, $selected_color = [], $selected_brands = [], $otherbrand = [], $othercolor = [];

    public $customer_name, $phone, $service_addon, $email, $tax_no, $gst, $salutation, $dob,$address, $company_name, $company_address, $locality, $pin, $custdiscount, $rating, $selected_customer, $customers,$custname, $custid, $addressnew, $flat, $area, $landmark, $latitude, $longitude, $addtype, $other, $custpincode, $voucher, $voucherid, $voucherdiscount, $vouamnt, $vouchercode, $voucer_id, $voucher_code, $vouchr_amount, $getvoucher, $customer_query,$is_active = 1;

    public $total,$sub_total, $discnt, $brand_name, $other_brands,$dueamount,$extrapayamount, $wallet_amount, $cashback, $addon_total, $tax_percent, $tax,$balance, $flag = 0, $lang, $categories, $service_category_id, $pickupoption, $deliveryoption, $getdiscount, $getcashback, $salutations, $membershipimg;

    public $delivery = "";

    public $outletchoose, $showoutletName;
    public $showModal = true; // Modal state

    public function updatedOutletchoose()
    {
        
        if ($this->outletchoose) {
            $this->showModal = false;

            $this->showoutletName = Outlet::where('id', $this->outletchoose)->first();
        }
        if($this->outletchoose != ''){
            $this->services = Service::where('is_active',1)->where('outlet_id', $this->outletchoose)->latest()->get();
        }
        else{
            $this->services = [];
        }

        //dd($this->showModal);
        
    }


    /* render the page */
    public function render()
    {
        if($this->pickupoption == 2 && $this->pickupaddress > 0)
        {
            $pickupadd = CustomerAddresses::where('id', $this->pickupaddress)->first();
            $pickuppincode = $pickupadd->pincode;
            $selectoutlet = Pincode::where('pincode', $pickuppincode)->first();
            if($selectoutlet != '' && Auth::user()->user_type==2){
                $this->outlet = Auth::user()->outlet_id;
            }elseif($selectoutlet != '' && Auth::user()->user_type==1){
                $this->outlet = $this->outlet;
            }elseif($selectoutlet != ''){
                $this->outlet = $selectoutlet->outlet_id;
            }else{
                $this->dispatchBrowserEvent('alert', ['type' => 'error',  'message' => 'Outlet not found in this pincode! You can select outlet manually']);
                $this->outlet = '';
            }
        }

        if($this->deliveryoption == 2 && $this->pickupaddress == 0){
            $this->outlet = '';
        }

        $this->categories = ServiceCategory::where('is_active', 1)->get();

        // if($this->balance < 0){
        //     $this->paid_amount = 0;
        //     $this->payment_type = '';
        //     $this->balance = $this->sub_total;
        // }

        $this->contrycode =  $this->default_country_code;
        $this->salutations = Customer::$salutations;
       

        return view('livewire.admin.orders.add-orders');
    }

    /* process before render */
    public function mount()
    {
        $this->country_code = Country::get();

        $this->allcolor = Color::get();

        $this->showModal = true;

        $this->brands = Brand::where('is_active',1)->orderBy("brand_name", "asc")->get();
        $this->showdeliverytype = DeliveryType::where('is_active',1)->latest()->get();
        if(Auth::user()->user_type==2){
            $this->getoutlet = User::where('id',Auth::user()->id)->latest()->first();
            $this->assignoutlet = Outlet::where('is_active',1)->latest()->get();
            $this->assigndeliveryoutlet = Outlet::where('is_active',1)->latest()->get();
            $this->showModal = false;
            $this->showoutletName = Outlet::where('id', Auth::user()->outlet_id)->first(); 
            $this->outletchoose = Auth::user()->outlet_id;
        }else{
            $this->assignoutlet = Outlet::where('is_active',1)->latest()->get();
            $this->assigndeliveryoutlet = Outlet::where('is_active',1)->latest()->get();
        }
        $this->services = [];
        
        $this->date = Carbon::today()->toDateString();
        $this->service_types = collect();
        $this->addons = Addon::where('is_active',1)->latest()->get();
        $this->delivery_date = Carbon::today()->toDateString();

        $master_settings = MasterSettings::where('master_title', 'cgst_percentage')->where('is_active', 1)->first();
        $this->cgst_percentage = $master_settings->master_value;
        $master_settingss = MasterSettings::where('master_title', 'sgst_percentage')->where('is_active', 1)->first();
        $this->sgst_percentage = $master_settingss->master_value;

        // $this->tax_percent = getTaxPercentage();
        $this->generateOrderID();
        if(session()->has('selected_language')) {
            /* if session has selected language */
            $this->lang = Translation::where('id',session()->get('selected_language'))->first();
        } else{
            /* if session has no selected language */
            $this->lang = Translation::where('default',1)->first();
        }
    }

    public function reloadoutlet()
    {
        $this->showModal = true;
        $this->services = [];
    }

    
    public function updatedDeliveryoption($value)
    {
        if($value == 2 && Auth::user()->user_type==2){
            $this->delivery_outlet = Auth::user()->outlet_id;
        }elseif($value == 1 && Auth::user()->user_type==2){
            $this->delivery_outlet = Auth::user()->outlet_id;
        }else{
            $this->delivery_outlet = '';
        }
    }

    public function updatedDeliveryOutlet($value)
    {
        $this->delivery_outlet = $value;
    }

    public function updatedContrycode($value)
    {
        $this->default_country_code = $value;
    }

    public function hydrate()
    {
        $this->emit('tooltipHydrate');
    }

    public function showservice($id)
    {
        $query = Service::where('is_active', 1)->where('outlet_id', $this->outletchoose);
        if ($id){
            $query->where('service_category_id', $id);
        }
        if($this->search_query){
            $query->where('service_name', 'like' , '%'.$this->search_query.'%');
        }
        $this->services = $query->latest()->get();

        $this->service_category_id = $id;
    }

    public function assignBrand($key)
    {
        $this->brandKey = $key;
    }

    public function assignColor($key)
    {
        $this->colorKey = $key;
    }

    public function addRemark($key)
    {
        $this->remarkKey = $key;
    }

    public function storeRemark($key)
    {
        $this->remarkmsg[$key] = $this->remarkmsg[$key];
        $this->remarkImage[$key] = $this->remarkImage[$key];
    }

    public function changeColor($id) {
        $this->colors[$id]=$this->colors[$id];
    }

    public function assignAddon($key)
    {
        $this->addonKey = $key;
    }

    public function storeAssignAddon($key)
    {
        $this->selected_addons[$key] = $this->selected_addons[$key];

        $this->emit('closemodal');
        $this->calculateTotal();
    }

    public function storeAssignBrand($key)
    {
        $this->selected_brands[$key] = $this->selected_brands[$key];
        $this->emit('closemodal');
    }

    public function storeAssignColor($key)
    {
        $this->selected_color[$key] = $this->selected_color[$key];
        $this->emit('closemodal');
    }

    /* process while update element */
    public function updated($name,$value)
    {
        /* if updated value is empty set the value as null */
        if ( $value == '' ) data_set($this, $name, null);
        /* if updated elemtnt is search_query */
        if($name == 'search_query' && $value != ''){
            //$this->services = Service::where('service_name', 'like' , '%'.$value.'%')->latest()->get();

            $query = Service::where('is_active', 1)->where('service_name', 'like' , '%'.$value.'%')->where('outlet_id', $this->outletchoose);
            if ($this->service_category_id){
                $query->where('service_category_id', $this->service_category_id);
            }
            $this->services = $query->latest()->get();

            $this->search_query = $value;
        }elseif($name == 'search_query' && $value == ''){
            //$this->services = Service::latest()->get();

            $query = Service::where('is_active',1)->where('outlet_id', $this->outletchoose);
            if ($this->service_category_id){
                $query->where('service_category_id', $this->service_category_id);
            }
            $this->services = $query->latest()->get();

            $this->search_query = $value;
        }

        /* if the updated value is customer_query */
        if($name == 'customer_query' && $value != ''){
            $this->customers = Customer::where(function($query) use ($value) {
                $query->where('name', 'like', '%' . $value . '%')->orWhere('phone', 'like', '%' . $value . '%');
            })->where('is_active', 1)->latest()->limit(5)->get();
        }elseif($name == 'customer_query' && $value == ''){
            $this->customers = collect();
        }

        $this->calculateTotal();
    }

    public function updatedBreadth($value)
    {
        $len = $this->length;
        $brea = $value;
        if($this->length && $value){
            $totalarea = (float)$len*(float)$brea;
            $this->totalarea = $totalarea;
        }else{
            $this->totalarea = 0;
        }
    }

    public function updatedLength($value)
    {
        $len = $this->breadth;
        $brea = $value;

        if($this->breadth && $value){
            $totalarea = $len*$brea;
            $this->totalarea = $totalarea;
        }else{
            $this->totalarea = 0;
        }
    }

    /* select service */
    public function selectService($id)
    {
        $this->service_types_id = 0;
        $this->selected_type = '';
        $this->service = Service::where('id',$id)->first();
        $this->service_types_id = $this->service->type;
        $this->service_types = collect();
        /* if service is not empty */
        if($this->service)
        {
            $servicedetails = ServiceDetail::where('service_id',$id)->get();
            foreach($servicedetails as $row)
            {
                $servicetype = ServiceType::where('id',$row->service_type_id)->where('is_active',1)->first();
                if($servicetype) {
                    $servicetype->service_price = $row->service_price;
                    $this->service_types->push($servicetype);
                }
            }
            $this->service_addon = ServiceAddon::where('service_id', $id)->where('is_active', 1)->get();
        }
        if($this->service_types)
        {
            if(count($this->service_types ) > 0)
            {
                $first = $this->service_types->first();
                if($first)
                {
                    $this->selected_type = $first->id;
                }
            }
        }

        $this->calculateTotal();
    }

    /* select services*/
    public function addItem()
    {
        if($this->service){
            if($this->selected_type != ''){
                $this->add($this->inputi);
                $this->selservices[$this->inputi]['service'] = $this->service->id;
                $this->selservices[$this->inputi]['service_type'] = $this->selected_type;
                $this->selservices[$this->inputi]['service_addon'] = $this->service_addon;
                $this->selservices[$this->inputi]['length'] = $this->length;
                $this->selservices[$this->inputi]['breadth'] = $this->breadth;
                $servicedetail = ServiceDetail::where('service_id',$this->service->id)->where('service_type_id',$this->selected_type)->first();
                /* if service details is not empty */
                if($servicedetail)
                {
                    $this->prices[$this->inputi] = $servicedetail->service_price;
                }
                $this->emit('closemodal');
                $this->calculateTotal();
            }else{
                $this->addError('service_error','Select a service type');
                return 0;
            }
        }
        $this->length = "";
        $this->breadth = "";
    }

    /* add the item to array */
    public function add($i)
    {
        $this->inputi = $i + 1;
        $this->inputs[$this->inputi] = 1;
        $this->prices[$this->inputi] = 100;
        $this->service_types[$this->inputi] = '';
        $this->quantity[$this->inputi] = 1;
        $this->colors[$this->inputi] = '';
    }

    /* add other brand */
    public function addBrand()
    {
        if($this->otherbrand[$this->brandKey]){
            $brands = Brand::where('brand_name', $this->otherbrand[$this->brandKey])->first();
            if($brands == null){
                $brand = Brand::create([
                    'brand_name' => $this->otherbrand[$this->brandKey],
                    'is_active' => 1,
                ]);

                $this->selected_brands[$this->brandKey] = $brand->id;
            }
        }
        $this->emit('closemodal');
    }

    public function addColor()
    {
        if($this->othercolor[$this->colorKey]){
            $colors = Color::where('color_name', $this->othercolor[$this->colorKey])->first();
            if($colors == null){
                $color = Color::create([
                    'color_name' => $this->othercolor[$this->colorKey],
                ]);

                $this->selected_color[$this->colorKey] = $color->id;
            }
        }
        $this->emit('closemodal');
    }

    /* increase the count */
    public function increase($key)
    {
        /* if quantity of key is exist */
        if(isset($this->quantity[$key] ))
        {
            $this->quantity[$key]++;
            $this->calculateTotal();
        }
    }

    /* decrease the count */
    public function decrease($key)
    {
        /* is quantity of key is exist */
        if(isset($this->quantity[$key] ))
        {
            if($this->quantity[$key] > 1)
            {
                /* if quantity of key is >1 */
                $this->quantity[$key]--;
            }
            else{
                /* unset the details if quantity of key is 1 */
                unset($this->quantity[$key]);
                unset($this->prices[$key]);
                unset($this->service_types[$key]);
                unset($this->selservices[$key]);
                unset($this->selected_addons[$key]);
                unset($this->selected_brands[$key]);
                unset($this->selected_color[$key]);
            }
            $this->calculateTotal();
        }
    }

    /* create customer */
    public function createCustomer()
    {
        $refer_code = CommonHelper::myrefercode();

        $date_of_birth = Carbon::parse($this->dob)->toDateTimeString();
        $today = Carbon::today()->toDateString();
        if($this->dob && $date_of_birth > $today)
        {
            $this->dispatchBrowserEvent('alert', ['type' => 'error',  'message' => 'Date of birth not greater than current date .']);
            return 0;
        }

        /* validation */
        $this->validate([
            'customer_name' => 'required',
            'phone' => 'required|integer|unique:customers',
            'email' => 'unique:customers|nullable'
        ]);

        $customer = Customer::create([
            'salutation' => $this->salutation,
            'name' => $this->customer_name,
            'dob' => $this->dob,
            'country_code' => $this->contrycode,
            'phone' => $this->phone,
            'email' => $this->email,
            'tax_number' => $this->tax_no,
            'gst' => $this->gst,
            'company_name' => $this->company_name,
            'company_address' => $this->company_address,
            'locality' => $this->locality,
            'pin' => (int)$this->pin,
            'discount' => (int)$this->custdiscount,
            'rating' => (int)$this->rating,
            'address' => $this->address,
            'refer_code' => $refer_code,
            'is_active' => $this->is_active??0,
        ]);

        $customeraddress = CustomerAddresses::create([
            'customer_id' => $customer->id,
            'area' => $this->locality,
            'address' => $this->address,
            'address_type' => 'Home',
            'pincode' => (int)$this->pin,
        ]);

        $this->selected_customer = $customer;
        $this->emit('closemodal');
        $this->dob = '';
        $this->salutation = '';
        $this->customer_name = '';
        $this->phone = '';
        $this->email = '';
        $this->tax_no = '';
        $this->gst = '';
        $this->company_name = '';
        $this->company_address = '';
        $this->locality = '';
        $this->pin = '';
        $this->custdiscount = '';
        $this->rating = '';
        $this->address = '';
        $this->is_active = 1;

        $this->custid = $customer['id'];
        $this->custname = $customer['name'];
    }

    /* select customer */
    public function selectCustomer($id)
    {
        $this->selected_customer = Customer::where('id',$id)->first();
        $this->customer_query = '';
        $this->customers = collect();
        $this->orderhistory = Order::where('customer_id', $id)->Orderby('id', 'desc')->get();
        $this->totalorderamount = Order::where('customer_id', $id)->where('status', '!=', 10)->sum('total');
        $this->totalorderrecvd = Payment::with('orderz')
        ->where('customer_id', $id)
        ->whereHas('orderz', function ($query) {
            $query->where('status', '!=', 10);
        })
        ->sum('received_amount');

        if($this->totalorderamount > $this->totalorderrecvd)
        {
            $this->totalorderoutstanding = ($this->totalorderamount - $this->totalorderrecvd);
        }else
        {
            $this->totalorderoutstanding = '0';
        }

        
        $this->custid = $this->selected_customer['id'];
        $this->custname = $this->selected_customer['name'];

        $membership_check = Customer::where('id', $id)->first();
        if($membership_check->membership != NULL){
            $membership_checks = \App\Models\Membership::where('id',$membership_check->membership)->first();
            if($membership_checks){
                $this->membershipimg = $membership_checks->icon;
                if($membership_checks->discount_type == 1){
                    $this->discnt = $membership_checks->discount;
                }
                if($membership_checks->discount_type == 2){
                    $this->cashback = $membership_checks->discount;
                }
            }
        }
        else{
                $this->discnt = $membership_check->discount;
            }
    }

    public function updatedPickupoption($value)
    {
        if($value != 2){
            $this->pickupaddress = '';
            $this->outlet = Auth::user()->outlet_id;
        } else{
            $this->outlet = '';
        }
    }

    public function updatedGst($value)
    {
        if($value == '')
        {
            $this->company_name = '';
            $this->company_address = '';
        }
    }

    /*get delivery value */
    public function updatedDelivery($value)
    {
        if($value != 0){
            $this->deliverychrg = DeliveryType::where('id',$value)->first()->amount;
            $this->deliverytype = DeliveryType::where('id',$value)->first()->type;
            $this->deliveryday = DeliveryType::where('id',$value)->first()->delivery_in_days;
            $this->deliveryname = DeliveryType::where('id',$value)->first()->delivery_name;
            $this->delivery_date = $this->date;
            $this->delivery_date = date('Y-m-d', strtotime($this->delivery_date. ' + '. $this->deliveryday. 'days'));
            $this->cutoffamount = DeliveryType::where('id',$value)->first()->cut_off_amount;
            $this->cutoffchrge = DeliveryType::where('id',$value)->first()->cut_off_charge;
        }else{
            $this->deliverychrg = 0;
            $this->deliverychrgamnt = 0;
            $this->cutoffchrge = 0;
            $this->delivery_date = '';
        }
        $this->calculateTotal();
    }

    /* generate order Id */
    public function generateOrderID()
    {
        $master_setting = MasterSettings::where('master_title', 'order_prefix')->where('is_active', 1)->first();
        $default_number = $master_setting->master_value .'-';

        $code_prefix =$default_number;
        $ordernumber = Order::whereNull('parent_id')->Orderby('id', 'desc')->first();
        /*if order number is exist*/
        if($ordernumber && $ordernumber->order_number !=""){
            /* if invoice code not empty */
            $code=explode($default_number, $ordernumber->order_number);
            $new_code = $code[1] + 1;
            $new_code = str_pad($new_code, 4, "0", STR_PAD_LEFT);
            $this->order_id = $code_prefix.$new_code;
        }else{
            /* if order code is empty set start */
            $this->order_id = $code_prefix.'0001';
        }
    }

    /* calculate service total */
    public function calculateTotal()
    {
        $this->sub_total = 0;
        $this->addon_total = 0;

        foreach($this->prices as $key => $value) {
            if($this->selservices && $this->selservices[$key]['length'] > 0 && $this->selservices[$key]['breadth'] > 0){
                $this->sub_total += $value*$this->quantity[$key]*$this->selservices[$key]['length']*$this->selservices[$key]['breadth'];
            }else{
                $this->sub_total += $value*$this->quantity[$key];
            }
        }
        /* if any addons selected */
        if($this->selected_addons) {
            foreach($this->selected_addons as $keyAddon => $selectedAddons) {
                if($selectedAddons) {
                    foreach ($selectedAddons as $key => $value) {
                        if ($value === true) {
                            $addon = Addon::where('id', $key)->first();
                            $this->addon_total += $addon->addon_price * $this->quantity[$keyAddon];
                        }
                    }
                }
            }
        }
        $this->addonsubtotal = $this->sub_total + $this->addon_total;
        //membership discount

        if($this->custid != ''){
            $membership_customer = Customer::where('id', $this->custid)->first();
            $membership_check = \App\Models\Membership::where('id',$membership_customer->membership)->first();
            if($membership_check){
                $this->discount = $membership_check->discount;
            }else{
                $this->discount = 0;
            }
            if($this->addonsubtotal == 0){
                $this->deliverychrg = 0;
                $this->expresschrge =0;
                $this->deliverychrgamnt = 0;
                $this->cutoffchrge = 0;
                $this->delivery_date = '';
            }else{
                if($membership_check){
                    if($this->addonsubtotal >= $this->cutoffamount) {
                        if($this->deliverytype == 'Flat'){
                            $discountexchrg = ($this->deliverychrg * $membership_check->express_fee)/100;
                            $getdiscountbal = ($this->deliverychrg - $discountexchrg);
                            if($this->delivery==3){
                                $this->expresschrge = $getdiscountbal;
                            }else{
                                $this->expresschrge = $this->deliverychrg;
                            }
                            $this->deliverychrgamnt = 0;
                        }
                        if($this->deliverytype == 'Percentage'){
                            $previouschrge = ($this->sub_total + $this->addon_total) * $this->deliverychrg / 100;
                            $discountexchrg = ($previouschrge * $membership_check->express_fee)/100;
                            $getdiscountbal = ($previouschrge - $discountexchrg);
                            if($this->delivery==3){
                                $this->expresschrge = $getdiscountbal;
                            }else{
                                $this->expresschrge = $previouschrge;
                            }
                            $this->deliverychrgamnt = 0;
                        }
                    }
                    else{
                        if($this->deliverytype == 'Flat'){
                            $discountexchrg = ($this->deliverychrg * $membership_check->express_fee)/100;
                            $getdiscountbal = ($this->deliverychrg - $discountexchrg);
                            if($this->delivery==3){
                                $this->expresschrge = $getdiscountbal;
                            }else{
                                $this->expresschrge = $this->deliverychrg;
                            }
                            if($membership_check->delivery_fee == 1){
                                $this->deliverychrgamnt = $this->cutoffchrge;
                            }else{
                                $this->deliverychrgamnt = 0;
                            }

                        }
                        if($this->deliverytype == 'Percentage'){
                            //$this->expresschrge = ($this->sub_total + $this->addon_total) * $this->deliverychrg / 100;
                            $previouschrge = ($this->sub_total + $this->addon_total) * $this->deliverychrg / 100;
                            $discountexchrg = ($previouschrge * $membership_check->express_fee)/100;
                            $getdiscountbal = ($previouschrge - $discountexchrg);
                            if($this->delivery==3){
                                $this->expresschrge = $getdiscountbal;
                            }else{
                                $this->expresschrge = $previouschrge;
                            }
                            if($membership_check->delivery_fee == 1){
                                $this->deliverychrgamnt = $this->cutoffchrge;
                            }else{
                                $this->deliverychrgamnt = 0;
                            }
                        }
                    }
                }else{
                    if($this->addonsubtotal >= $this->cutoffamount) {
                        if($this->deliverytype == 'Flat'){
                            $this->expresschrge = $this->deliverychrg;
                            $this->deliverychrgamnt = 0;
                        }
                        if($this->deliverytype == 'Percentage'){
                            $this->expresschrge = ($this->sub_total + $this->addon_total) * $this->deliverychrg / 100;
                            $this->deliverychrgamnt = 0;
                        }
                    }
                    else{
                        if($this->deliverytype == 'Flat'){
                            $this->expresschrge = $this->deliverychrg;
                            $this->deliverychrgamnt = $this->cutoffchrge;

                        }
                        if($this->deliverytype == 'Percentage'){
                            $this->expresschrge = ($this->sub_total + $this->addon_total) * $this->deliverychrg / 100;
                            $this->deliverychrgamnt = $this->cutoffchrge;
                        }
                    }
                }
            }
        }


        $this->getdiscount = ($this->sub_total + $this->addon_total + $this->expresschrge)*($this->discnt)/100;

        $this->getcashback = ($this->sub_total + $this->addon_total + $this->expresschrge)*($this->cashback)/100;

        $this->total = $this->sub_total + $this->addon_total + $this->expresschrge - $this->getdiscount;

        $afterdis = $this->total + $this->deliverychrgamnt;
        $this->cgst = $afterdis * $this->cgst_percentage/100;
        $this->sgst = $afterdis * $this->sgst_percentage/100;
        // $this->tax = $afterdis * $this->tax_percent/100;
        $this->total = $afterdis + $this->cgst + $this->sgst;
        $this->balance = $this->total - $this->paid_amount;

        $now = date('Y-m-d');
        $getvoucher = Voucher::where('code', $this->voucher)->where('is_active', '=', 1)->where('valid_from', '<', $now)->where('valid_to', '>', $now)->first();

        if($getvoucher == '') {
            $this->vouamnt = 0;
        } else {
            $this->resetValidation('voucher');

            $this->voucherid = $getvoucher->id;
            $distype = $getvoucher->discount_type;
            $discountamt = $getvoucher->discount_amount;

            $userused = Order::where('customer_id', $this->custid)->where('voucher_id', $this->voucherid)->get();
            $useCount = count($userused);

            $totalused = Order::where('voucher_id', $this->voucherid)->get();
            $totaluseCount = count($totalused);
            $this->total = $this->sub_total + $this->addon_total + $this->deliverychrgamnt + $this->expresschrge - $this->getdiscount;

            if($distype == 1 && $useCount < $getvoucher->each_user_useable && $getvoucher->total_useable > $totaluseCount && $this->total > $getvoucher->cutoff_amount) {
                $this->getdiscount = ($this->sub_total + $this->addon_total + $this->expresschrge )*($this->discnt)/100;
                $this->total = $this->sub_total + $this->addon_total + $this->expresschrge - $this->getdiscount;

                $vouchermaxdiscount = $getvoucher->maximum_discount;
                $voucherpercentdiscount = $this->total * $getvoucher->discount_amount/100;

                if($voucherpercentdiscount > $vouchermaxdiscount){

                    $this->vouamnt = $vouchermaxdiscount;

                }else{

                    $this->vouamnt = $voucherpercentdiscount;
                }
                
                $this->voucherdiscount = $this->total - $this->vouamnt;

                $afterdiscount = $this->voucherdiscount + $this->deliverychrgamnt;

                $this->cgst = $afterdiscount * $this->cgst_percentage/100;
                $this->sgst = $afterdiscount * $this->sgst_percentage/100;
                // $this->tax = $afterdis * $this->tax_percent/100;
                $this->total = $afterdiscount + $this->cgst + $this->sgst;
                $this->balance = $this->total - $this->paid_amount;

            } elseif($distype == 2 &&  $useCount < $getvoucher->each_user_useable && $getvoucher->total_useable > $totaluseCount && $this->total > $getvoucher->cutoff_amount) {
                $this->getdiscount = ($this->sub_total + $this->addon_total + $this->expresschrge)*($this->discnt)/100;
                $this->total = ($this->sub_total + $this->addon_total + $this->expresschrge) - $this->getdiscount;
                $this->vouamnt = $getvoucher->discount_amount;
                $this->voucherdiscount = $this->total - $this->vouamnt;

                $afterdiscount = $this->voucherdiscount + $this->deliverychrgamnt;
                $this->cgst = $afterdiscount * $this->cgst_percentage/100;
                $this->sgst = $afterdiscount * $this->sgst_percentage/100;
                // $this->tax = $afterdis * $this->tax_percent/100;
                $this->total = $afterdiscount + $this->cgst + $this->sgst;
                $this->balance = $this->total - $this->paid_amount;

            } else{
                $this->addError('voucher','Voucher not valid');
                $this->total = $this->total + $this->cgst + $this->sgst;
                $this->vouamnt = 0;
            }
        }
    }

    public function updatedOutlet($value)
    {
        $workstation = Outlet::where('id', $value)->first();
        $this->workstation = $workstation->workstation_id ?? null;
    }

    /* save the order */
    public function save()
    {

        $receive_amount = \App\Models\Wallet::where('customer_id',$this->custid)->sum('receive_amount');
        $deduct_amount = \App\Models\Wallet::where('customer_id',$this->custid)->sum('deducted_amount');
        $wallet = $receive_amount - $deduct_amount;
        $redeem_amount = MasterSettings::where('master_title', 'reedem_amount')->where('is_active', 1)->first();
        $reedmamnt = $redeem_amount->master_value;
        $amount = 0;
        $this->calculateTotal();
        $this->validate([
            'payment_type' => 'required',
            'pickupoption' => 'required',
            'deliveryoption' => 'required',
        ]);

        /* if selected services > 0  send error alert*/
        if(!count($this->selservices) > 0)
        {
            $this->addError('error','Select a service');
            return 0;
        }

        if($this->pickupoption == null)
        {
            $this->addError('pickupoption','Select a pickup option');
            return 0;
        }

        if($this->deliveryoption == null)
        {
            $this->addError('deliveryoption','Select a delivery option');
            return 0;
        }

        // if($this->delivery_outlet == null)
        // {
        //     $this->addError('delivery_outlet','Select a delivery option');
        //     return 0;
        // }

        /* if wallet balance is less than reedem amount */
        if($wallet < $reedmamnt && $this->payment_type ==6)
        {
            $this->addError('error','Min use amount for Lk credit is.'.$reedmamnt);
            return 0;
        }



        if($this->paid_amount < 0)
        {
            $this->addError('paid_amount','Paid Amount cannot be less than 0.');
            return 0;
        }


        /* if customer not exist and has any balance to pay send the error alert */
        if($this->balance != 0 && $this->selected_customer == null)
        {
            $this->addError('paid_amount','The customer must be registered to use ledger.');
            return 0;
        }
        $orderdate = Carbon::parse($this->date)->toDateTimeString();
        $today = Carbon::today()->toDateString();
        $deliverydate = Carbon::parse($this->delivery_date)->toDateTimeString();

        if($orderdate < $today)
        {
            $this->dispatchBrowserEvent('alert', ['type' => 'error',  'message' => 'Can not create orders for old date.']);
            return 0;
        }

        if($deliverydate < $orderdate)
        {
            $this->dispatchBrowserEvent('alert', ['type' => 'error',  'message' => 'Delivery date can not be before the order date.']);
            return 0;
        }

        if($this->vouamnt != 0)
        {
            $this->voucer_id = $this->voucherid;
            $this->voucher_code = $this->vouchercode;
            $this->vouchr_amount = $this->vouamnt;
        }

        if($this->pickupaddress > 0)
        {
            $pickupadd = CustomerAddresses::where('id', $this->pickupaddress)->first();

            $pickupflat = $pickupadd->flat_number;
            $pickuparea = $pickupadd->area;
            $pickupaddr = $pickupadd->address;
            $pickuproute = $pickupadd->route_suggestion;
            $pickupaddress_type = $pickupadd->address_type;
            $pickupother = $pickupadd->other;
            $pickuplatitude = $pickupadd->latitude;
            $pickuplongitude = $pickupadd->longitude;
            $pickuppincode = $pickupadd->pincode;
        }

        if($this->deliveryaddress > 0)
        {
            $deliveryadd = CustomerAddresses::where('id', $this->deliveryaddress)->first();
            $deliveryflat = $deliveryadd->flat_number;
            $deliveryarea = $deliveryadd->area;
            $deliveryaddr = $deliveryadd->address;
            $deliveryroute = $deliveryadd->route_suggestion;
            $deliveryaddress_type = $deliveryadd->address_type;
            $deliveryother = $deliveryadd->other;
            $deliverylatitude = $deliveryadd->latitude;
            $deliverylongitude = $deliveryadd->longitude;
            $deliverypincode = $deliveryadd->pincode;
        }
        // status check for admin and outlet
        if(Auth::user()->user_type == 2 && $this->pickupoption == 1){
            $outlet_name = Outlet::where('id', Auth::user()->outlet_id)->first();
            $status = 2;
            $pickup_date = Carbon::parse($this->date)->toDateTimeString();
            $workstation_name = $outlet_name->workstation_id ?? '';
        }else{
            $status = 0;
            $workstation_name = $this->workstation;
        }

        $this->generateOrderID();

        if($this->flag == 0)
        {
            $order = Order::create([
                'order_number' => $this->order_id,
                'pickup_option' => (int)$this->pickupoption,
                'delivery_option' => (int)$this->deliveryoption,
                'outlet_id' => $this->outletchoose ?? 0,
                'delivery_outlet_id' => $this->outletchoose ?? 0,
                'workstation_id' => $workstation_name ?? 0,
                'customer_id' => $this->selected_customer->id ?? null,
                'customer_name' => $this->selected_customer->name ?? null,
                'voucher_id' => (int)$this->voucer_id,
                'voucher_code' => $this->voucher_code,
                'voucher_discount' => $this->vouchr_amount ?? 0,
                'phone_number' => $this->selected_customer->phone ?? null,
                'order_date' => Carbon::parse($this->date)->toDateTimeString(),
                'pickup_date' => $pickup_date ?? null,
                'delivery_type_id' => $this->delivery,
                'delivery_type' => $this->deliveryname,
                'delivery_date' => Carbon::parse($this->delivery_date)->toDateTimeString(),
                'pickup_address_id' => (int)$this->pickupaddress,
                'pickup_flat_number' => $pickupflat ?? null,
                'pickup_area' => $pickuparea ?? null,
                'pickup_address' => $pickupaddr ?? null,
                'pickup_route_suggestion' => $pickuproute ?? null,
                'pickup_address_type' => $pickupaddress_type ?? null,
                'pickup_other' => $pickupother ?? null,
                'pickup_latitude' => $pickuplatitude ?? null,
                'pickup_longitude' => $pickuplongitude ?? null,
                'pickup_pincode' => $pickuppincode ?? null,
                'delivery_address_id' => (int)$this->deliveryaddress,
                'delivery_flat_number' => $deliveryflat ?? null,
                'delivery_area' => $deliveryarea ?? null,
                'delivery_address' => $deliveryaddr ?? null,
                'delivery_route_suggestion' => $deliveryroute ?? null,
                'delivery_address_type' => $deliveryaddress_type ?? null,
                'delivery_other' => $deliveryother ?? null,
                'delivery_latitude' => $deliverylatitude ?? null,
                'delivery_longitude' => $deliverylongitude ?? null,
                'delivery_pincode' => $deliverypincode ?? null,

                'sub_total' => $this->sub_total,
                'addon_total' => $this->addon_total,
                'express_charge' => $this->expresschrge,
                'delivery_charge' => $this->deliverychrgamnt,
                'discount' => $this->discnt??0,
                'cashback_amount' => $this->getcashback ?? 0.00,
                'tax_percentage' => $this->tax_percent ?? 0,
                'tax_amount' => $this->tax ?? 0,

                'cgst_percentage' => $this->cgst_percentage ?? 0,
                'sgst_percentage' => $this->sgst_percentage ?? 0,
                'cgst_amount' => $this->cgst ?? 0,
                'sgst_amount' => $this->sgst ?? 0,

                'total' => $this->total,
                'note' => $this->payment_notes,
                'instruction' => $this->instruction,
                'status' => $status,
                'order_type' => 1,
                'created_by' => Auth::user()->id,
                'financial_year_id' => (int)getFinancialYearId(),
            ]);

            $i = 0;
            foreach($this->selservices as $key => $value)
            {
    

                if($this->selected_brands != [] && array_key_exists($key, $this->selected_brands)){
                    if($this->selected_brands == "Others"){
                        $selectedbrand = $this->otherbrand[$key];
                    }else{
                        $selectedbrand = $this->selected_brands[$key];
                    }
                    if($selectedbrand){
                        $brand = Brand::where('id', $selectedbrand)->first();
                        $select_brand = $selectedbrand;
                    }
                }

                if($this->selected_color != [] && array_key_exists($key, $this->selected_color)){
                    if($this->selected_color == "Others"){
                        $selectedcolor = $this->othercolor[$key];
                    }else{
                        $selectedcolor = $this->selected_color[$key];
                    }
                    if($selectedcolor){
                        $color = Color::where('id', $selectedcolor)->first();
                        $select_color = $selectedcolor;
                        }
                    }

                $service = Service::where('id',$value['service'])->first();
                $service_type = ServiceType::where('id',$value['service_type'])->first();
                $service_type_detail = ServiceDetail::where('service_type_id',$service_type->id)->first();

                $amount += $this->prices[$key];
                if($this->selservices[$key]['length'] > 0 && $this->selservices[$key]['breadth'] > 0){
                    $service_detail_total = $this->prices[$key]*$this->quantity[$key]*$this->selservices[$key]['length']*$this->selservices[$key]['breadth'];
                }else{
                    $service_detail_total = $this->prices[$key]*$this->quantity[$key];
                }

                $remarkImage = '';
                $images = [];
                if($this->remarkImage && array_key_exists($key, $this->remarkImage)) {
                    $image = $this->remarkImage[$key];
                    if($image) {
                        foreach ($image as $img) {
                            $imageName = time() . rand() . '.' . $img->getClientOriginalExtension();
                            $img->storeAs('uploads/reamrk', $imageName, 'public');
                            $images[] = $imageName;
                        }
                        $remarkImage = implode(",", $images);
                    }
                }

                $orderdetails = OrderDetails::create([
                    'order_id' => $order->id,
                    'service_id' => $service->id,
                    'service_type_id' => $service_type->id,
                    'service_name' => $service_type->service_type_name,
                    'service_quantity' => $this->quantity[$key],
                    'service_detail_total' => $service_detail_total,
                    'service_price' =>$this->prices[$key],
                    'color_id' => $color->id ?? '',
                    'color_code' => $color->color_name ?? '',
                    'brand' => $brand->brand_name ?? '',
                    'brand_id' =>  $select_brand ?? '',
                    'length' =>  $this->selservices[$key]['length'] ?? '',
                    'breadth' =>  $this->selservices[$key]['breadth'] ?? '',
                ]);
                for($j = 1; $j <= $this->quantity[$key]; $j++){

                    $service = Service::where('id', $orderdetails->service_id)->first();
                    $servicepices = $service->pieces;
                    if($servicepices > 1){
                        for($a = 1; $a <= $servicepices; $a++){

                            $jsonData = json_decode($service->pair_of, true);
                                    $firstElement = $jsonData[$a-1] ?? null;

                            OrderDetailsDetail::create([
                                'order_id' => $orderdetails->order_id,
                                'order_detail_id' => $orderdetails->id,
                                'garment_tag_id' => $this->order_id .'-'.($j+$i).'-'.$a,
                                'garment_name' => $service->service_name.'-'.$firstElement,
                                'image' => $remarkImage,
                                'remarks' => $this->remarkmsg[$key] ?? '',
                                'is_active' => 0,
                                'accepted' => 0,
                                'status' => $order->status,
                            ]);

                        }
                    }else{

                        OrderDetailsDetail::create([
                            'order_id' => $orderdetails->order_id,
                            'order_detail_id' => $orderdetails->id,
                            'garment_tag_id' => $this->order_id .'-'.($j+$i),
                            'garment_name' => $service->service_name,
                            'image' => $remarkImage,
                            'remarks' => $this->remarkmsg[$key] ?? '',
                            'is_active' => 0,
                            'accepted' => 0,
                            'status' => $order->status,
                        ]);

                    }
                }
                $i = $this->quantity[$key] + $i;

                if($this->selected_addons != [])
                {
                    if(isset($this->selected_addons[$key]))
                    {
                        foreach($this->selected_addons[$key] as $key => $value)
                        {
                            if($value === true)
                            {
                                $addon = Addon::where('id',$key)->first();
                                \App\Models\OrderAddonDetail::create([
                                    'order_id' => $order->id,
                                    'order_detail_id' => $orderdetails->id,
                                    'addon_id' => $addon->id,
                                    'addon_name' => $addon->addon_name,
                                    'addon_price' => $addon->addon_price,
                                ]);
                            }
                        }
                    }
                }
            }

            if($this->voucer_id){
                $this->getvoucher = Voucher::where('id',$this->voucer_id)->first();
                $usedvoucher = $this->getvoucher->total_used + 1 ;
                $this->getvoucher->total_used = $usedvoucher;
                $this->getvoucher->save();
            }

            if($this->paid_amount && ($this->payment_type !=6||$wallet > $this->paid_amount))
            {
                \App\Models\Payment::create([
                    'payment_date' => $this->date,
                    'customer_id' => $this->selected_customer->id ?? null,
                    'customer_name' => $this->selected_customer->name ?? null,
                    'order_id' => $order->id,
                    'payment_type' => $this->payment_type,
                    'payment_note' => $this->payment_notes,
                    'financial_year_id' => (int)getFinancialYearId(),
                    'received_amount' => $this->paid_amount,
                    'created_by' => Auth::user()->id,
                    'utr_number' => $this->utr_number,
                ]);
            }
            if($this->paid_amount && $this->payment_type ==6)
            {
                if($wallet < $this->paid_amount){
                    \App\Models\Payment::create([
                        'payment_date' => $this->date,
                        'customer_id' => $this->selected_customer->id ?? null,
                        'customer_name' => $this->selected_customer->name ?? null,
                        'order_id' => $order->id,
                        'payment_type' => $this->payment_type,
                        'payment_note' => $this->payment_notes,
                        'financial_year_id' => (int)getFinancialYearId(),
                        'received_amount' => $wallet,
                        'created_by' => Auth::user()->id,
                    ]);
                }
            }

            //for lk credits payment
            if($this->payment_type==6 && $this->paid_amount)
            {
                if($wallet > $reedmamnt){
                    if($wallet > $this->paid_amount){
                        \App\Models\Wallet::create([
                            'deducted_amount' => $this->paid_amount,
                            'order_id' => $order->id,
                            'customer_id' => $this->selected_customer->id ?? null,
                            'remarks' => 'Lk Credit transaction order placed',
                        ]);
                    }
                    if($wallet < $this->paid_amount){
                        \App\Models\Wallet::create([
                            'deducted_amount' => $wallet,
                            'order_id' => $order->id,
                            'customer_id' => $this->selected_customer->id ?? null,
                            'remarks' => 'Lk Credit transaction order placed',
                        ]);
                    }
                }
            }

            /* if balance is <0 send error alert*/
            if($this->balance < 0)
            {
                \App\Models\Wallet::create([
                    'receive_amount' => abs($this->balance),
                    'order_id' => $order->id,
                    'customer_id' => $this->selected_customer->id ?? null,
                    'remarks' => 'Extra Pay Create Order',
                ]);
            }

            $this->flag = 1;
            if($this->selected_customer)
            {
                $message = sendOrderCreateSMS($order->id,$this->selected_customer->id);
                if($message){
                    $this->dispatchBrowserEvent('alert', ['type' => 'error',  'message' => $message,'title'=>'SMS Error']);
                }
            }

            //dd($order);

            $this->dispatchBrowserEvent('alert', ['type' => 'success',  'message' => $order->order_number.' Was Successfully Created!']);
            $this->emit('printPage',$order->id);
        }
    }

    public function payment($id){
        $this->order = Order::where('id',$id)->first();
        $this->customer = Customer::where('id',$this->order->customer_id)->first();
        $this->customer_name = $this->customer->name ?? null;
        $this->paid_amount = Payment::where('order_id',$this->order->id)->sum('received_amount');
        $this->alreadypaid_amount = Payment::where('order_id',$this->order->id)->sum('received_amount');
        //$this->orderbalance = number_format($this->order->total - $this->paid_amount,2);
    }

    private function resetInputFields(){
        $this->orderbalance = '';
        $this->order = '';
        $this->customer = '';
        $this->flat = '';
        $this->area = '';
        $this->addressnew = '';
        $this->landmark = '';
        $this->latitude = '';
        $this->longitude = '';
        $this->addtype = '';
        $this->other = '';
        $this->custpincode = '';
        $this->pay_amount = '';
        $this->payment_mode = '';
    }

    public function addPayment($id) {

        $this->alreadypaid_amount = Payment::where('order_id',$this->order->id)->sum('received_amount');

        $wallet_rcv_amount = \App\Models\Wallet::where('customer_id', $this->order->customer_id)->sum('receive_amount');
        $wallet_deduct_amount = \App\Models\Wallet::where('customer_id', $this->order->customer_id)->sum('deducted_amount');
        $this->wallet_amount = ($wallet_rcv_amount - $wallet_deduct_amount) ?? 0;

        if($this->pay_amount < 0)
        {
            $this->addError('balance','Pls Provide Valid Amount.');
            return 0;
        }
        $reedem_amount = MasterSettings::where('master_title','reedem_amount')->first();
        $this->reedemamnt = $reedem_amount->master_value;
        if($this->payment_mode ==6){
            if($this->wallet_amount < $this->reedemamnt)
            {
                $this->addError('wallet_amount','Wallet amount should be greater than '.$this->reedemamnt);
                return 0;
            }
        }

        /* if the balance is > order total */
        if($this->pay_amount > $this->order->total - $this->alreadypaid_amount)
        {
            $this->dueamount = $this->order->total - $this->alreadypaid_amount;
            $this->extrapayamount = $this->pay_amount - $this->dueamount;

            if(($this->pay_amount > $this->dueamount) && $this->payment_mode == 6)
            {
                $this->addError('wallet_amount','You can not pay greater that due amount when using LK Credit');
                return 0;
            }
        }

        if($this->order->status == 4)
        {
            return 0;
        }
        $this->validate([
            'payment_mode' => 'required',
        ]);

        /* if any balance */
        $receive_amount = \App\Models\Wallet::where('customer_id',$this->customer->id)->sum('receive_amount');
        $deduct_amount = \App\Models\Wallet::where('customer_id',$this->customer->id)->sum('deducted_amount');
        $wallet = $receive_amount - $deduct_amount;
        if($this->pay_amount)
        {
            if($this->pay_amount && ($this->payment_mode !=6||$wallet > $this->pay_amount) && $this->extrapayamount == 0)
            {
                \App\Models\Payment::create([
                    'payment_date' => \Carbon\Carbon::today()->toDateString(),
                    'customer_id' => $this->customer->id ?? null,
                    'customer_name' => $this->customer->name ?? null,
                    'order_id' =>  $this->order->id,
                    'payment_type' => $this->payment_mode,
                    'financial_year_id' =>  getFinancialYearId(),
                    'received_amount' => $this->pay_amount,
                    'created_by' => Auth::user()->id,
                    'utr_number' => $this->utr_number,
                    'payment_note' => $this->note,
                ]);
            }
            if($this->pay_amount && $this->payment_mode ==6)
            {
                if($wallet < $this->pay_amount && $wallet>$this->reedemamnt){
                    \App\Models\Payment::create([
                        'payment_date' => \Carbon\Carbon::today()->toDateString(),
                        'customer_id' => $this->customer->id ?? null,
                        'customer_name' => $this->customer->name ?? null,
                        'order_id' =>  $this->order->id,
                        'payment_type' => $this->payment_mode,
                        'financial_year_id' =>  getFinancialYearId(),
                        'received_amount' => $wallet,
                        'created_by' => Auth::user()->id,
                    ]);
                }
            }

            //for lk credits payment
            if($this->payment_mode==6 && $this->pay_amount)
            {
                if($wallet >0){
                    if($wallet > $this->pay_amount){
                        \App\Models\Wallet::create([
                            'deducted_amount' => $this->pay_amount,
                            'customer_id' => $this->customer->id ?? null,
                            'remarks' => 'Add payment',
                        ]);
                    }
                    if($wallet < $this->pay_amount){
                        \App\Models\Wallet::create([
                            'deducted_amount' => $wallet,
                            'customer_id' => $this->customer->id ?? null,
                            'remarks' => 'Add payment',
                        ]);
                    }
                }
            }

            if($this->extrapayamount > 0 && $this->payment_mode !=6)
            {
                \App\Models\Payment::create([
                    'payment_date' => \Carbon\Carbon::today()->toDateString(),
                    'customer_id' => $this->customer->id ?? null,
                    'customer_name' => $this->customer->name ?? null,
                    'order_id' =>  $this->order->id,
                    'payment_type' => $this->payment_mode,
                    'financial_year_id' =>  getFinancialYearId(),
                    'received_amount' => $this->dueamount,
                    'created_by' => Auth::user()->id,
                    'utr_number' => $this->utr_number,
                ]);

                \App\Models\Wallet::create([
                    'receive_amount' => $this->extrapayamount,
                    'customer_id' => $this->customer->id ?? null,
                    'order_id' =>  $this->order->id,
                    'remarks' => 'Pay Extra Money',
                ]);
            }

            $this->resetInputFields();
            $this->emit('closemodal');
            $this->order = Order::where('id', $id)->first();
            $this->orderdetails = OrderDetailsDetail::where('order_id', $this->order->id)->get();
            $this->dispatchBrowserEvent('alert', ['type' => 'success',  'message' => 'Payment Updated has been updated!']);
        }

    }

    public function adbookstore()
    {

        $this->validate([
            'flat' => 'required',
            'area' => 'required',
            'addressnew' => 'required',
            'custpincode' => 'required',
            'addtype' => 'required'
        ]);

        $customeraddress = new CustomerAddresses();
        $customeraddress->customer_id = $this->custid;
        $customeraddress->flat_number = $this->flat;
        $customeraddress->area = $this->area;
        $customeraddress->address = $this->addressnew;
        $customeraddress->route_suggestion = $this->landmark;
        $customeraddress->latitude = $this->latitude;
        $customeraddress->longitude = $this->longitude;
        $customeraddress->address_type = $this->addtype;
        $customeraddress->other = $this->other;
        $customeraddress->pincode = $this->custpincode;
        $customeraddress->save();
        $this->resetInputFields();
        $this->emit('closemodal');
        $this->dispatchBrowserEvent('alert', ['type' => 'success',  'message' => 'Address  has been added!']);
    }

    public function updatedVoucher($value)
    {
        $now = date('Y-m-d');
        $getvoucher = Voucher::where('code', $value)->where('is_active', '=', 1)->where('valid_from', '<', $now)->where('valid_to', '>', $now)->first();

        if($getvoucher == '') {
            $this->addError('voucher','No Voucher Found');
            $this->vouamnt = 0;
        } else {
            $this->resetValidation('voucher');

            $this->voucherid = $getvoucher->id;
            $this->vouchercode = $getvoucher->code;
            $distype = $getvoucher->discount_type;
            $discountamt = $getvoucher->discount_amount;

            $userused = Order::where('customer_id', $this->custid)->where('voucher_id', $this->voucherid)->get();
            $useCount = count($userused);

            $totalused = Order::where('voucher_id', $this->voucherid)->get();
            $totaluseCount = count($totalused);

            $this->total = $this->sub_total + $this->addon_total + $this->deliverychrgamnt - $this->getdiscount;

            if($distype == 1 && $useCount < $getvoucher->each_user_useable && $getvoucher->total_useable > $totaluseCount && $this->total > $getvoucher->cutoff_amount) {
                $this->addError('voucherfound','Voucher code applied');

                $this->getdiscount = ($this->sub_total + $this->addon_total + $this->expresschrge)*($this->discnt)/100;
                $this->total = $this->sub_total + $this->addon_total + $this->expresschrge - $this->getdiscount;

                $vouchermaxdiscount = $getvoucher->maximum_discount;
                $voucherpercentdiscount = $this->total * $getvoucher->discount_amount/100;

                if($voucherpercentdiscount > $vouchermaxdiscount){

                    $this->vouamnt = $vouchermaxdiscount;

                }else{
                    
                    $this->vouamnt = $voucherpercentdiscount;
                }
                
                $this->voucherdiscount = $this->total - $this->vouamnt;

                $afterdiscount = $this->voucherdiscount + $this->deliverychrgamnt;

                $this->cgst = $afterdiscount * $this->cgst_percentage/100;
                $this->sgst = $afterdiscount * $this->sgst_percentage/100;
                $this->total = $afterdiscount + $this->cgst + $this->sgst;
                $this->balance = $this->total - $this->paid_amount;
            } elseif($distype == 2 &&  $useCount < $getvoucher->each_user_useable && $getvoucher->total_useable > $totaluseCount && $this->total > $getvoucher->cutoff_amount) {
                $this->addError('voucherfound','Voucher code applied');
                $this->getdiscount = ($this->sub_total + $this->addon_total + $this->expresschrge)*($this->discnt)/100;
                $this->total = ($this->sub_total + $this->addon_total + $this->expresschrge) - $this->getdiscount;
                $this->vouamnt = $getvoucher->discount_amount;
                $this->voucherdiscount = $this->total - $this->vouamnt;

                $afterdiscount = $this->voucherdiscount + $this->deliverychrgamnt;
                $this->cgst = $afterdiscount * $this->cgst_percentage/100;
                $this->sgst = $afterdiscount * $this->sgst_percentage/100;
                $this->total = $afterdiscount + $this->cgst + $this->sgst;
                $this->balance = $this->total - $this->paid_amount;
            } else{
                $this->addError('voucher','Voucher not valid');
                $this->vouamnt = 0;
                $this->total = $this->total+$this->cgst+$this->sgst;
            }
        }
    }

    public function magicFill()
    {
        if ($this->total) {
            $this->paid_amount = round($this->total, 2);
        } else {
            $this->paid_amount = round(0, 2);
        }
    }

    //Reload page on clicking clearall
    public function clearAll()
    {
        $this->emit('reloadpage');
    }
}