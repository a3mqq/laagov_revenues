<?php

namespace App\Http\Controllers;

use Auth;
use App\Models\Airport;
use App\Models\SystemLog;
use App\Models\LandingBill;
use App\Traits\ApiResponser;
use Illuminate\Http\Request;
use App\Models\FlightCompany;
use App\Models\PaymentPledge;
use App\Models\DepositReceipt;
use App\Models\landingBillLog;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class PaymentPledgesController extends Controller
{
    use ApiResponser;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $airports = Auth::user()->mng ?  Airport::select('id', 'name')->get() : [];
        $query_flight_companies = Airport::query();
        if (Auth::user()->airport_id) {
            $query_flight_companies->with(['flight_companies' => function ($q) {
                $q->select('flight_companies.id', 'flight_companies.name');
                $q->where('flight_companies.is_services', 1);
            }])->find(Auth::user()->airport_id);
        }

        $flight_companies = $query_flight_companies->first()->flight_companies;
        $query_bills = LandingBill::query();

        if (request('status_id')) {
            $query_bills->where('status_id', request('status_id'));
        }

        if(request('status_id') == 1 && !request('in_airport')) {
            $query_bills->where('to_mng', 1);
        }

        if(request('status_id') == 1 && request('in_airport')) {
            $query_bills->where('to_mng', 0);
        }


        $query_bills->where("status_id", request('status_id'));
        if(auth()->user()->airport_id) {
            $query_bills->where('airport_id', auth()->user()->airport_id);
        }

        if(!auth()->user()->airport_id && request('airport_id')) {
            $query_bills->where('airport_id', request('airport_id'));
        }

        if(request('pending') && request('status_id') == 4) {
            $query_bills->where('invoice_id', null);
        }

        if(!request('pending') && request('status_id') == 4) {
            $query_bills->whereNotNull('invoice_id');
        }

        $bills = $query_bills->where('type', 'payment')->paginate();
        return view('payment_pledges.index', compact('airports', 'flight_companies', 'bills'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $flight_companies = Airport::find(Auth::user()->airport_id)->flight_companies->where('is_services', 1);
        $airports = Airport::select('id', 'name')->get();
        return view('payment_pledges.create', compact('flight_companies', 'airports'));
    }
    public function statement(Request $request)
    {
        $airports = Auth::user()->mng ?  Airport::select('id', 'name')->get() : [];
        $query = LandingBill::query()->where("type", 'payment');
        $flight_company = null;
        if ($request->flight_company_id) {
            $flight_company = FlightCompany::findOrFail($request->flight_company_id);
            $query->where('flight_company_id', $request->flight_company_id);
        }
        $query_flight_companies = Airport::query();
        if (Auth::user()->airport_id) {
            $query_flight_companies->with(['flight_companies' => function ($q) {
                $q->select('flight_companies.id', 'flight_companies.name');
                $q->where('flight_companies.is_services', 1);
            }])->find(Auth::user()->airport_id);
        }

        $flight_companies = $query_flight_companies->first()->flight_companies;
        if($request->status_id) {
            $query->where('status_id', $request->status_id);
        }
        $query->whereBetween('departure_time', [$request->from_date, $request->to_date]);
        $bills = Auth::user()->airport_id ? $query->where('airport_id', Auth::user()->airport_id)->paginate(10) : $query->paginate(10);

        if ($request->print_list) {
            if ($request->payments) {
                $payments = LandingBill::query()->where("type", 'payment')->whereIn('id', $request->payments)->get();
                return view('payment_pledges.statement ', compact('payments', 'flight_company'));
            }
        }

        return view('payment_pledges.index ', compact('bills', 'flight_companies', 'airports'));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreFlightCompanyRequest  $request
     * @return \Illuminate\Http\Response
     */

        public function store(Request $request) {
            $validator = Validator::make($request->all(), [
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
                'discount' => 'nullable|numeric',
                'total' => 'required|numeric',
                'usd_exchange_rate' => 'required|numeric',
                'usd_total' => 'required|numeric',
                'cars' => 'required|numeric',
                'airport_id' => 'nullable|numeric',
                'type' => 'required|in:payment,bill,deposit'
            ]);
            
            if ($validator->fails()) {
                return $this->error(422, $validator->errors()->all());
            }

            $request->request->add(['airport_id' => Auth::user()->airport_id]);
            $request->request->add(['user_id' => Auth::user()->id]);
            $request->request->add(['status_id' => 1]);
            DB::beginTransaction();
            $payment = new LandingBill();
            $payment->type = $request->type;
            $payment->airplane_name = $request->airplane_name;
            $payment->airplane_model_name = $request->airplane_model_name;
            $payment->airplane_model_weight = $request->airplane_model_weight;
            $payment->create_date = $request->create_date;
            $payment->pledge_date = $request->pledge_date;
            $payment->deposit_number = $request->deposit_number;
            $payment->departure_minute = $request->departure_minute;
            $payment->departure_hour = $request->departure_hour;
            $payment->arrival_minute = $request->arrival_minute;
            $payment->arrival_hour = $request->arrival_hour;
            $payment->flight_company_id = $request->flight_company_id;
            $payment->arrival_time = $request->arrival_time;
            $payment->departure_time = $request->departure_time;
            $payment->total_minutes = $request->total_minutes;
            $payment->total_hours = $request->total_hours;
            $payment->landing_fee = $request->landing_fee;
            $payment->navigation_fee = $request->navigation_fee;
            $payment->brefing_fee = $request->brefing_fee;
            $payment->day_light_fee = $request->day_light_fee;
            $payment->morning_light_fee = $request->morning_light_fee;
            $payment->sky_walk_fee = $request->sky_walk_fee;
            $payment->sky_walk_fee = $request->sky_walk_fee;
            $payment->parking_fee = $request->parking_fee;
            $payment->vip_parking_fee = $request->vip_parking_fee;
            $payment->waiting_fee = $request->waiting_fee;
            $payment->overnight_fee = $request->overnight_fee;
            $payment->ground_guidance_service_Fee = $request->ground_guidance_service_Fee;
            $payment->discount = $request->discount;
            $payment->stamp_fee = $request->stamp_fee;
            $payment->navagation_fee = $request->navagation_fee;
            $payment->firefighting_service_fee  = $request->firefighting_service_fee;
            $payment->cars = $request->cars;
            $payment->usd_exchange_rate = $request->usd_exchange_rate;
            $payment->total  = $request->total;
            $payment->full_total = $request->full_total;
            $payment->usd_total = $request->usd_total;
            $payment->airport_id = $request->airport_id;
            $payment->user_id = $request->user_id;
            $payment->status_id = $request->status_id;
            $payment->flight_company_name = $request->company_name;
            $payment->flight_company_code = $request->company_code;
            $payment->save();
            DB::commit();
            return $this->success($payment->id);
        }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\FlightCompany  $flightCompany
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $payment = LandingBill::findOrFail($id);
        return view('payment_pledges.show', compact('payment'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\FlightCompany  $flightCompany
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $flight_companies = FlightCompany::select('id', 'name')->orderByDesc('id')->get();
        $airports = Airport::select('id', 'name')->get();
        $payment = LandingBill::findOrFail($id);
        return view('payment_pledges.edit', compact('payment', 'flight_companies', 'airports'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateFlightCompanyRequest  $request
     * @param  \App\Models\FlightCompany  $flightCompany
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $landingBill = LandingBill::findOrFail($request->id);
        $landingBill->flight_company_name = $request->company_name;
        $landingBill->flight_company_code = $request->company_code;
        $landingBill->airplane_model_name = $request->airplane_model_name;
        $landingBill->airplane_model_weight = $request->airplane_model_weight;
        $landingBill->airplane_name = $request->airplane_name;
        $landingBill->create_date = $request->create_date;
        $landingBill->pledge_date = $request->pledge_date;
        $landingBill->deposit_number = $request->deposit_number;
        $landingBill->departure_minute = $request->departure_minute;
        $landingBill->departure_hour = $request->departure_hour;
        $landingBill->arrival_minute = $request->arrival_minute;
        $landingBill->arrival_hour = $request->arrival_hour;
        $landingBill->flight_company_id = $request->flight_company_id;
        $landingBill->arrival_time = $request->arrival_time;
        $landingBill->departure_time = $request->departure_time;
        $landingBill->total_minutes = $request->total_minutes;
        $landingBill->total_hours =  $request->total_hours;
        $landingBill->landing_fee = $request->landing_fee;
        $landingBill->navigation_fee = $request->navigation_fee;
        $landingBill->brefing_fee = $request->brefing_fee;
        $landingBill->day_light_fee = $request->day_light_fee;
        $landingBill->morning_light_fee = $request->morning_light_fee;
        $landingBill->navagation_fee = $request->navagation_fee;
        $landingBill->sky_walk_fee = $request->sky_walk_fee;
        $landingBill->sky_walk_power_fee = $request->sky_walk_power_fee;
        $landingBill->parking_fee = $request->parking_fee;
        $landingBill->vip_parking_fee = $request->vip_parking_fee;
        $landingBill->waiting_fee = $request->waiting_fee;
        $landingBill->overnight_fee = $request->overnight_fee;
        $landingBill->ground_guidance_service_Fee = $request->ground_guidance_service_Fee;
        $landingBill->discount = $request->discount;
        $landingBill->stamp_fee = $request->stamp_fee;
        $landingBill->firefighting_service_fee = $request->firefighting_service_fee;
        $landingBill->cars = $request->cars;
        $landingBill->usd_exchange_rate = $request->usd_exchange_rate;
        $landingBill->total = $request->total;
        $landingBill->full_total = $request->full_total;
        $landingBill->usd_total = $request->usd_total;
        $landingBill->type = $request->type;
        $landingBill->status_id = 1;
        $landingBill->save();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FlightCompany  $flightCompany
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $payment_pledge = LandingBill::findOrFail($id);

        try {
            DB::beginTransaction();
            $system_log = new SystemLog();
            $system_log->user_id = auth()->id();
            $system_log->ip = \Request::ip();
            $payment_pledge->delete();
            $system_log->details = "تم حذف التعهد بالدفع بنجاح " . $payment_pledge->id;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('payment_pledges.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        return redirect()->route('payment_pledges.index')->with('success', ["تم حذف التعهد بالدفع بنجاح " . $payment_pledge->id]);
    }


    public function approve($id)
    {
        $payment_pledge = LandingBill::findOrFail($id);
        if (Auth::user()->mng) {
            $payment_pledge->status_id = 4;
        } else {
            $payment_pledge->status_id = 2;
        }
        $payment_pledge->save();
        return redirect()->back()->with('success', ['تم تأكيد التعهد بنجاح']);
    }

    public function approves(Request $request)
    {
        $request->validate([
            'bills' => "required|array"
        ], [
            'bills.required' => 'يجب تحديد فاتورة واحدة على الاقل'
        ]);

        if (Auth::user()->mng) {
            foreach ($request->bills as $id) {
                $payment_pledge = LandingBill::findOrFail($id);
                $payment_pledge->status_id = 4;
                $payment_pledge->save();
            }
        } else {
            foreach ($request->bills as $id) {
                $payment_pledge = LandingBill::findOrFail($id);
                $payment_pledge->status_id = 2;
                $payment_pledge->save();
            }
        }
        return redirect()->back()->with('success', ['تم تأكيد التعهدات بنجاح']);
    }
    public function reject($id, Request $request)
    {
        $request->validate([
            "notes" => 'required'
        ]);
        $payment_pledge = LandingBill::findOrFail($id);
        $payment_pledge->notes = $request->notes;
        $payment_pledge->status_id = 3;
        $payment_pledge->save();

        return redirect()->back()->with('success', ['تم رفض التعهد بنجاح']);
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


    public function change_request($id, Request $request)
    {
        $request->validate([
            'notes' => 'required'
        ]);
        $bill = LandingBill::findOrFail($id);
        $bill->change_request_notes = $request->notes;
        $bill->status_id = 3;
        $bill->save();

        return redirect()->back()->with('success', ['تم إنشاء طلب تعديل بنجاح']);
    }


    public function find() {
        $payment = LandingBill::where('type','payment')->find(request('id'));
        if($payment) {
            return view('payment_pledges.show', compact('payment'));
        } else {
            return redirect()->back()->withErrors(['لم يتم العثور على فاتورة بهذا الرقم']);
        }
    }

    public function payment_get($id) {
        $payment = LandingBill::findOrFail($id)->load('flight_company','airplane','airplane.airplane_model');
    return response($payment, 200);
    }
}
