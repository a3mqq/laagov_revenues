<?php

namespace App\Http\Controllers;

use Auth;
use Exception;
use App\Models\Airport;
use App\Models\Invoice;
use App\Models\Airplane;
use App\Models\SystemLog;
use App\Models\LandingBill;
use App\Traits\ApiResponser;
use Illuminate\Http\Request;
use App\Models\FlightCompany;
use App\Models\landingBillLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\StoreLandingBillRequest;
use App\Http\Requests\UpdateLandingBillRequest;

class LandingBillController extends Controller
{

    use ApiResponser;

    public function __construct()
    {
        // Middleware only applied to these methods

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $airports = Auth::user()->mng ?  Airport::select('id', 'name')->get() : [];

        $query_flight_companies = Airport::query();

        if (Auth::user()->airport_id) {
            $query_flight_companies->with(['flight_companies' => function ($q) {
                $q->select('flight_companies.id', 'flight_companies.name');
                $q->where('flight_companies.is_services', 0);
            }])->find(Auth::user()->airport_id);
            $flight_companies = $query_flight_companies->first()->flight_companies;
        } else {
            $flight_companies = FlightCompany::select('id','name')->where('is_services', 0)->get();
        }

        $query = LandingBill::query()->where('type', 'bill');
        if (request('status_id')) {
            $query->where('status_id', request('status_id'));
        }

        if(request('status_id') == 1 && !request('in_airport')) {
            $query->where('to_mng', 1);
        }

        if(request('status_id') == 1 && request('in_airport')) {
            $query->where('to_mng', 0);
        }
        if (Auth::user()->airport_id) {
            $query->where('airport_id', Auth::user()->airport_id);
        }

        if(!Auth::user()->airport_id && request('airport_id')) {
            $query->where('airport_id', request('airport_id'));
        }

        if(request('airplane_id')) {
            $query->where('airplane_id', request('airplane_id'));
        }

        if(request('pending') && request('status_id') == 4) {
            $query->where('invoice_id', null);
        }

        if(!request('pending') && request('status_id') == 4) {
            $query->whereNotNull('invoice_id');
        }
        $bills = $query->paginate(40);
        DB::table('landing_bills')->whereIn('id', $bills->pluck('id'))->update(['read_it' => 0]);
        return view('bills.index', compact('bills','airports','flight_companies'));
    }

    public function statement(Request $request)
    {
        $request->validate([
            'flight_company_id' => 'required|exists:flight_companies,id',
            'airport_id' => 'nullable|exists:airports,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date',
        ]);

        $airport = Auth::user()->mng ? Airport::find($request->airport_id) : Airport::find(Auth::user()->airport_id);

        $flight_company = $request->flight_company_id ? FlightCompany::findOrFail($request->flight_company_id) : '';

        $airport_id = Auth::user()->mng ? $request->airport_id : Auth::user()->airport_id;
        $query = LandingBill::query()->where('type', 'bill');

        if ($request->flight_company_id) {
            $query->where('flight_company_id', $request->flight_company_id);
        }
        if ($request->airplane_id) {
            $query->where('airplane_id', $request->airplane_id);
        }

        if (request('status_id')) {
            $query->where('status_id', request('status_id'));
        }
        
        $bills = $query->where('airport_id', $airport_id)->whereBetween('departure_time', [$request->from_date, $request->to_date])->paginate(10);

        if ($request->print) {
            if ($request->bills) {
                $bills = LandingBill::whereIn('id', $request->bills)->paginate(10);
            }
            if ($request->summary) {
                $none_landscape = 1;
                return view('bills.statement_summary', compact('bills', 'airport', 'flight_company', 'none_landscape'));
            }
            return view('bills.statement', compact('bills', 'airport', 'flight_company'));
        }

        $query_flight_companies = Airport::query();
        if (Auth::user()->airport_id) {
            $query_flight_companies->with(['flight_companies' => function ($q) {
                $q->select('flight_companies.id', 'flight_companies.name');
                $q->where('flight_companies.is_services', 0);
            }])->find(Auth::user()->airport_id);
        }

        $flight_companies = $query_flight_companies->first()->flight_companies;
        $airports = Auth::user()->mng ?  Airport::select('id', 'name')->get() : [];
        return view('bills.index', compact('airports', 'flight_companies', 'bills'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create(Request $request)
    {
        $airplanes = Airplane::all();
        $airports = Airport::all();
        $flight_companies = FlightCompany::all();

        return view('bills.create', compact('airplanes', 'airports', 'flight_companies'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreLandingBillRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        
        $validator = Validator::make($request->all(), [
            'pilot_name' => 'nullable|string',
            'journey_number' => 'nullable|string',
            'deposit_number' => 'nullable|string',
            'call_sign' => 'nullable|string',
            'purpose' => 'nullable|string',
            'departure_point' => 'nullable|string',
            'destination' => 'nullable|string',
            'arrival_time' => 'required',
            'departure_time' => 'required',
            'landing_fee' => 'required|numeric',
            'navagation_fee' => 'required|numeric',
            'brefing_fee' => 'required|numeric',
            'day_light_fee' => 'required|numeric',
            'morning_light_fee' => 'required|numeric',
            'sky_walk_fee' => 'required|numeric',
            'sky_walk_power_fee' => 'required|numeric',
            'parking_fee' => 'required|numeric',
            'waiting_fee' => 'required',
            'vip_parking_fee' => 'required|numeric',
            'overnight_fee' => 'required|numeric',
            'firefighting_service_fee' => 'required|numeric',
            'stamp_fee' => 'required|numeric',
            'discount_value' => 'nullable|numeric',
            'total' => 'required|numeric',
            'usd_exchange_rate' => 'required|numeric',
            'usd_total' => 'required|numeric',
            'cars' => 'required|numeric',
            'flight_company_id' => 'required|numeric',
            'airport_id' => 'nullable|numeric',
            'type' => 'required|in:payment,bill'
        ]);


        if ($validator->fails()) {
            return $this->error(422, $validator->errors()->all());
        }
        
        if($request->type == "bill") {
            $findDuplicateBill = LandingBill::where('type', 'bill')
            ->where('departure_time', date('Y-m-d', strtotime($request->departure_time)))
            ->where('departure_hour', $request->departure_hour)
            ->where('departure_minute', $request->departure_minute)
            ->where('airplane_id', $request->airplane_id)->count();

            if($findDuplicateBill >= 1) {
                return $this->error(422, ['هناك فاتورة مسبقة بنفس الرقم']);
            }
        }

        if($request->type == "payment") {
            $findDuplicatePayment = LandingBill::where('type','payment')
            ->where('airplane_name', $request->airplane_name)
            ->where('departure_hour', $request->departure_hour)
            ->where('departure_minute', $request->departure_minute)
            ->where('airplane_id', $request->airplane_id)->count();

            if($findDuplicatePayment >= 1) {
                return $this->error(422, ['هناك فاتورة مسبقة بنفس الرقم']);
            }
        }



        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();
        $system_log->ip = \Request::ip();
        $request->request->add(['airport_id' => Auth::user()->airport_id]);
        $request->request->add(['user_id' => Auth::user()->id]);
        $request->request->add(['status_id' => 1]);
        DB::beginTransaction();
        if (request('id')) {
            LandingBill::where('id', request('id'))->update($request->all());
            $landingBill =  LandingBill::findOrFail(request('id'));
            $landingBill->total_hours = $request->total_hours;
            $landingBill->stamp_fee = $request->stamp_fee;
            if ($request->type != 'bill') {
                $landingBill->airplane_model_weight = $request->airplane_model_weight;
                $landingBill->airplane_model_name = $request->airplane_model_name;
                $landingBill->airplane_name = $request->airplane_name;
            }
            $landingBill->save();
        } else {
            $landingBill = LandingBill::create($request->all());
            $landingBill->total_hours = $request->total_hours;
            $landingBill->stamp_fee = $request->stamp_fee;
            if ($request->type != 'bill') {
                $landingBill->airplane_model_weight = $request->airplane_model_weight;
                $landingBill->airplane_model_name = $request->airplane_model_name;
                $landingBill->airplane_name = $request->airplane_name;
            }
            $landingBill->save();
        }

        if ($request->type == 'bill') {
            $flight_company = FlightCompany::find($landingBill->flight_company_id);
            $airplane = Airplane::find($landingBill->airplane_id);
            $airplane_model = $airplane ? Airplane::find($airplane->airplane_model_id) : '';

            if ($airplane_model) {
                $request->request->add(['flight_company_name' => $flight_company->name]);
                $request->request->add(['flight_company_code' => $flight_company->code]);
                $request->request->add(['airplane_model_name' => $airplane_model->name]);
                $request->request->add(['airplane_model_type' => $airplane_model->type]);
                $request->request->add(['airplane_model_weight' => $airplane_model->weight]);
            }
        }

        $system_log->details = "تم إضافة فاتورة جديد بنجاح " . $landingBill->journey_number;
        $system_log->save();


        // new log
        landingBillLog::create([
            "user_id" => Auth::id(),
            "landing_bill_id" => $landingBill->id,
            "airport_id" => $landingBill->airport_id,
            "status_id" => 1,
            "details" => "تم إضافة فاتورة جديد بنجاح " . $landingBill->journey_number,
        ]);

        DB::commit();

        return $this->success(["تم إضافة فاتورة جديد بنجاح " . $landingBill->journey_number]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\LandingBill  $landingBill
     * @return \Illuminate\Http\Response
     */
    public function show(LandingBill $landingBill)
    {
        if (request('api')) {
            $landingBill->load(['flight_company', 'airport', 'airplane.airplane_model']);
            return response()->json($landingBill);
        }

        return view('bills.show', compact('landingBill'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\LandingBill  $landingBill
     * @return \Illuminate\Http\Response
     */
    public function edit(LandingBill $landingBill, Request $request)
    {
        $airplanes = Airplane::all();
        $airports = Airport::all();
        $flight_companies = FlightCompany::all();

        return view('bills.edit', compact('airplanes', 'airports', 'flight_companies', 'landingBill'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateLandingBillRequest  $request
     * @param  \App\Models\LandingBill  $landingBill
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, LandingBill $landingBill)
    {

        
        $checkBill = DB::table('landing_bills')->where('type', 'bill')
        ->where('create_date', $request->create_date)
        ->where('pledge_date', $request->pledge_date)
        ->where("arrival_time", $request->arrival_time)
        ->where("departure_time", $request->departure_time)->get();

        $landingBill->update($request->all());
        $landingBill->type = 'bill';
        $landingBill->status_id = 1;
        $landingBill->airport_mng_notes = null;
        $landingBill->save();
        return $this->success($landingBill, 200);
    }


    public function approve(LandingBill $bill)
    {
        if (!Auth::user()->mng && Auth::user()->airport_mng) {
            $bill->update(['status_id' => 2]);
        } else if (Auth::user()->mng && !Auth::user()->airport_mng) {
            $bill->update(['status_id' => 4]);
        }

        // new log
        LandingBillLog::create([
            "user_id" => Auth::id(),
            "landing_bill_id" => $bill->id,
            "airport_id" => $bill->airport_id,
            "status_id" => 1,
            "details" => "تمت الموافقة على الفاتورة " . $bill->journey_number . " من قبل "  . Auth::user()->name,
        ]);

        return redirect()->back()->with('success', ['تمت الموافقة على الفاتورة بنجاح']);
    }

    public function reject(LandingBill $bill, Request $request)
    {
        $request->validate([
            "note" => "required"
        ]);

        if (Auth::user()->airport_mng && Auth::user()->airport_id) {
            $bill->update(['status_id' => 3, "airport_mng_notes" => $request->note]);
        } else if (Auth::user()->mng) {
            $bill->update(['status_id' => 3, "mng_notes" => $request->note]);
        } else {
            abort(403);
        }

        // new log
        LandingBillLog::create([
            "user_id" => Auth::id(),
            "landing_bill_id" => $bill->id,
            "airport_id" => $bill->airport_id,
            "status_id" => 1,
            "details" => "تمت الرفض على الفاتورة " . $bill->journey_number . " من قبل "  . Auth::user()->name,
        ]);

        return redirect()->back()->with('success', $bill->type == 'bill' ? ['تم رفض على الفاتورة بنجاح'] : ['تم رفض على التعهد بنجاح']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\LandingBill  $landingBill
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $landingBill = LandingBill::findOrFail($id);
        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();
        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $landingBill->delete();
            $system_log->details = "تم حذف الفاتورة بنجاح " . $landingBill->journey_number;
            $system_log->save();


            // new log
            LandingBillLog::create([
                "user_id" => Auth::id(),
                "landing_bill_id" => $landingBill->id,
                "airport_id" => $landingBill->airport_id,
                "status_id" => 1,
                "details" => "تمت حذف  الفاتورة " . $landingBill->journey_number . " من قبل "  . Auth::user()->name,
            ]);

            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('bills.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        return redirect()->back()->with('success', $landingBill->type == 'bill' ? ["تم حذف الفاتورة بنجاح " . $landingBill->journey_number] : ["تم حذف التعهد بنجاح " . $landingBill->journey_number]);
    }


    public function approves(Request $request)
    {
        $request->validate([
            'bills' => 'required|array'
        ], [
            'bills.required' => 'يجب تحديد فاتورة واحدة على الاقل'
        ]);
        if (!Auth::user()->mng && Auth::user()->airport_mng) {
            foreach ($request->bills as $id) {
                $bill = LandingBill::findOrFail($id);
                $bill->update(['status_id' => 2]);
            }
        } else if (Auth::user()->mng && !Auth::user()->airport_mng) {
            foreach ($request->bills as $id) {
                $bill = LandingBill::findOrFail($id);
                $bill->update(['status_id' => 4]);
            }
        }

        // new log
        LandingBillLog::create([
            "user_id" => Auth::id(),
            "landing_bill_id" => $bill->id,
            "airport_id" => $bill->airport_id,
            "status_id" => 1,
            "details" => "تمت الموافقة على الفواتير " .  " من قبل "  . Auth::user()->name,
        ]);

        return redirect()->back()->with('success', ['تمت الموافقة على الفواتير بنجاح']);
    }


    public function handler(Request $request)
    {
        $request->validate([
            'bills' => "required",
            'is_reject' => 'required|in:0,1',
            'is_approve' => 'required|in:0,1',
        ], [
            'bills.required' => 'يجب تحديد فاتورة واحدة على الاقل'
        ]);

        if ($request->is_reject == 1 && $request->is_approve == 0 && !$request->notes) {
            return redirect()->back()->withErrors(['يجب كتابة سبب الرفض']);
        }

        if ($request->is_approve == 1 && $request->is_reject == 0) {
            if (Auth::user()->airport_id && Auth::user()->airport_mng) {
                foreach ($request->bills as $id) {
                    $bill = LandingBill::findOrFail($id);
                    $bill->status_id = 2;
                    $bill->save();
                }
            }

            if (Auth::user()->mng) {
                foreach ($request->bills as $id) {
                    $bill = LandingBill::findOrFail($id);
                    $bill->status_id = 4;
                    $bill->save();
                }
            }

            return redirect()->back()->with('success', ['تم قبول الفواتير بنجاح']);
        }


        if ($request->is_approve == 0 && $request->is_reject == 1) {
            if (Auth::user()->airport_id && Auth::user()->airport_mng) {
                foreach ($request->bills as $id) {
                    $bill = LandingBill::findOrFail($id);
                    $bill->status_id = 3;
                    $bill->airport_mng_notes = $request->notes;
                    $bill->save();
                }
            }

            if (Auth::user()->mng) {
                foreach ($request->bills as $id) {
                    $bill = LandingBill::findOrFail($id);
                    $bill->mng_notes = $request->notes;
                    $bill->status_id = 3;
                    $bill->save();
                }
            }

            return redirect()->back()->withErrors(['تم الرفض على الفواتير بنجاح']);
        }


        
    }

public function change_request($id, Request $request) {
    $request->validate([
        'notes' => 'required'
    ]);
    $bill = LandingBill::findOrFail($id);
    $bill->change_request_notes = $request->notes;
    $bill->status_id = 3;
    $bill->save();

    return redirect()->back()->with('success', ['تم إنشاء طلب تعديل بنجاح']);
}

    public function createInvoice(Request $request)
    {

        $request->validate([
            'flight_company_id' => 'nullable|exists:flight_companies,id',
            'airport_id' => 'nullable|exists:airports,id',
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date',
            'type' => "required|in:payment,bill"
        ]);
        $flight_companies = FlightCompany::all();
        $airports = Airport::all();

        $query = LandingBill::query()->orderBy('arrival_time', 'asc');

        if ($request->flight_company_id) {
            $query->where('flight_company_id', $request->flight_company_id);
        }

        if ($request->airport_id) {
            $query->where('airport_id', $request->airport_id);
        }

        if ($request->from_date) {
            $query->where('departure_time', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->where('departure_time', '<=', $request->to_date);
        }

        if(request('airplane_id')) {
            $query->where('airplane_id', request('airplane_id'));
        }

        if(request('type')) {
            $query->where('type', request('type'));
        }

        if(!request('invoice_id')) {
            $query->whereNull('invoice_id');
        }
        
        $bills = $query->where('status_id', 4)->get();
        return view('bills.create_invoices', compact('bills', 'flight_companies', 'airports'));
    }

    public function find() {
        $landingBill = LandingBill::where('type','bill')->find(request('id'));
        if(auth()->user()->airport_id) {
            if(auth()->user()->airport_id != $landingBill->airport_id) {
                return redirect()->back()->withErrors(['لم يتم العثور على فاتورة بهذا الرقم']);
            }
        }
        
        if($landingBill) {
            return view('bills.show', compact('landingBill'));
        } else {
            return redirect()->back()->withErrors(['لم يتم العثور على فاتورة بهذا الرقم']);
        }
    }


    public function to_mng(Request $request) {
        $request->validate([
            "bills" => "required",
        ]);

        foreach($request->bills as $id) {
            $bill = LandingBill::findOrFail($id);
            $bill->to_mng = 1;
            $bill->save();
        }

        return redirect()->back()->with('success', ['تمت الإحالة بنجاح']);
    }


    public function edit_invoice($id, Request $request) {
        $invoice = Invoice::findOrFail($id);
        $request->validate([
            'flight_company_id' => 'nullable|exists:flight_companies,id',
            'airport_id' => 'nullable|exists:airports,id',
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date',
        ]);


        $flight_companies = FlightCompany::all();
        $airports = Airport::all();

        $query = LandingBill::query();

        if ($invoice->flight_company_id) {
            $query->where('flight_company_id', $invoice->flight_company_id);
        }

        if ($invoice->airport_id) {
            $query->where('airport_id', $invoice->airport_id);
        }

        if ($invoice->from_date) {
            $query->where('arrival_time', '>=', $invoice->from_date);
        }

        if ($invoice->to_date) {
            $query->where('arrival_time', '<=', $invoice->to_date);
        }
        if(request('airplane_id')) {
            $query->where('airplane_id', request('airplane_id'));
        }

        if(request('type')) {
            $query->where('type', $request->type);
        }
        $bills = $query->where('status_id', 4)->orderByDesc('create_date')->get();
        return redirect('/landing-bills/create-invoices?airport_id='.$invoice->airport_id.'&flight_company_id='.$invoice->flight_company_id.'&from_date='.$invoice->from_date.'&invoice_id='.$invoice->id.'&to_date='.$invoice->to_date.'&type=' . ($invoice->type == 1 ? "bill" : "payment"));
    }

    
}
