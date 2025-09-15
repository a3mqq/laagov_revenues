<?php

namespace App\Http\Controllers;

use App\Models\Airplane;
use App\Models\Airport;
use App\Models\AirportDayNightTiming;
use App\Models\FlightCompany;
use App\Models\InvoiceValue;
use App\Models\SystemLog;
use App\Traits\ApiResponser;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AirportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    use ApiResponser;
    public function index()
    {
        $airports = Airport::all();
        return view('airports.index', compact('airports'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // abort(401);
        return view('airports.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreAirportRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function license(Request $request, $id)
    {
        $airport = Airport::findOrFail($id);
        return view('airports.license', compact('airport'));
    }
    public function store(Request $request)
    {
        abort(404);
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|string|unique:airports,code',
        ]);

        $request->request->add(['user_id' => auth()->id()]);

        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();

        $system_log->ip = \Request::ip();

        try {

            DB::beginTransaction();
            $airport = Airport::create($request->all());
            $airport->code = $request->code;
            $airport->save();
            $system_log->details = "تم إضافة مطار جديد بنجاح " . $airport->name;
            $system_log->save();


            for ($i = 1; $i <= 12; $i++) {
                $day_night_timing = new AirportDayNightTiming();
                $day_night_timing->month = $i;
                $day_night_timing->airport_id = $airport->id;
                $day_night_timing->first_half_sun_rise = '06:00';
                $day_night_timing->first_half_sun_set = '18:00';
                $day_night_timing->second_half_sun_rise = '06:00';
                $day_night_timing->second_half_sun_set = '18:00';
                $day_night_timing->save();
            }

            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airports.index')->withErrors([$exception->errorInfo]);
        }

        return redirect()->route('airports.index')->with('success', ["تم إضافة مطار جديد بنجاح " . $airport->name]);
    }
    public function timing_store(Request $request, Airport $airport)
    {
        $request->validate([
            'month' => 'required|array',
            'month.*' => 'required|integer|between:1,12',
            'first_half_sun_rise' => 'required|array',
            'first_half_sun_set' => 'required|array',
            'second_half_sun_rise' => 'required|array',
            'second_half_sun_set' => 'required|array',
        ]);

        try {

            DB::beginTransaction();
            foreach ($request->ids as $index => $id) {
                $day_night_timing = AirportDayNightTiming::findOrFail($id);
                $day_night_timing->month = $request->month[$index];
                $day_night_timing->airport_id = $airport->id;
                $day_night_timing->first_half_sun_rise = $request->first_half_sun_rise[$index];
                $day_night_timing->first_half_sun_set = $request->first_half_sun_set[$index];
                $day_night_timing->second_half_sun_rise = $request->second_half_sun_rise[$index];
                $day_night_timing->second_half_sun_set = $request->second_half_sun_set[$index];
                $day_night_timing->save();
            }
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airports.index')->withErrors([$exception->errorInfo]);
        }

        return redirect()->route('airports.index')->with('success', ["تم تحديث بيانات الشروق والغروب " . $airport->name]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Airport  $airport
     * @return \Illuminate\Http\Response
     */
    public function show(Airport $airport)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Airport  $airport
     * @return \Illuminate\Http\Response
     */
    public function edit(Airport $airport)
    {
        return view('airports.edit', compact('airport'));
    }
    public function timing(Airport $airport)
    {
        return view('airports.timing', compact('airport'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAirportRequest  $request
     * @param  \App\Models\Airport  $airport
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Airport $airport)
    {
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|string'
        ]);
        $request->request->add(['user_id' => auth()->id()]);
        $request->request->add(['code' => $request->code]);

        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();

        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $airport->update($request->all());
            $airport->code = $request->code;
            $airport->save();

            $invoice_value = InvoiceValue::where('airport_id', $airport->id)->first();
            if (!$invoice_value) {
                $invoice_value = new InvoiceValue();
                $invoice_value->airport_id = $airport->id;
            }

            $invoice_value->day_light_fee = $request->day_light_fee ? true : false;
            $invoice_value->morning_light_fee = $request->morning_light_fee ? true : false;
            $invoice_value->sky_walk_fee = $request->sky_walk_fee ? true : false;
            $invoice_value->sky_walk_power_fee = $request->sky_walk_power_fee ? true : false;
            $invoice_value->vip_parking_fee = $request->vip_parking_fee ? true : false;
            $invoice_value->waiting_fee = $request->waiting_fee ? true : false;
            $invoice_value->overnight_fee = $request->overnight_fee ? true : false;
            $invoice_value->ground_guidance_service_Fee = $request->ground_guidance_service_Fee ? true : false;
            $invoice_value->firefighting_service_fee = $request->firefighting_service_fee ? true : false;
            $invoice_value->cars = $request->cars ? true : false;
            $invoice_value->save();


            $system_log->details = "تم تعديل المطار بنجاح " . $airport->name;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airports.index')->withErrors([$exception->errorInfo]);
        }

        return redirect()->route('airports.index')->with('success', ["تم تعديل المطار بنجاح " . $airport->name]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Airport  $airport
     * @return \Illuminate\Http\Response
     */
    public function destroy(Airport $airport)
    {
        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();

        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $airport->delete();
            $system_log->details = "تم حذف المطار بنجاح " . $airport->name;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airports.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        return redirect()->route('airports.index')->with('success', ["تم حذف المطار بنجاح " . $airport->name]);
    }

    public function addAirplanesShow()
    {
        $airport = Airport::find(auth()->user()->airport_id);
        $airport->load('airplanes');
        $flight_companies = FlightCompany::select('id', 'name', 'logo')->whereHas('airports', function ($q) use ($airport) {
            $q->where('airport_id', $airport->id);
        })->with('airports')->with('airplanes')->get();
        return view('airports_airplanes.create', compact('flight_companies',  'airport'));
    }

    public function addAirplanes(Request $request)
    {
        $request->validate([
            'airplanes' => 'nullable|array'
        ]);

        if (auth()->user()->airport_id == null) {
            return back()->withErrors(['لايمكن إضافة الطائرات']);
        }

        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();
        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $airport = Airport::findOrFail(auth()->user()->airport_id);
            if (isset($request->airplanes)) {
                $airplanes = Airplane::find($request->airplanes);
                $airport->airplanes()->syncWithoutDetaching($airplanes);

                $system_log->details = "تم إضافة طائرات لمطار " . auth()->user()->airport->id . " - " . $airport->name . " الطائرات هيا : ";
                foreach ($airplanes as $airplane) {
                    $system_log->details .= $airplane->id . " - " . $airplane->registration_id . " | ";
                }
            } else {
                $system_log->details = "تم حذف طائرات من المطار " . auth()->user()->airport->id . " - " . $airport->name . " الطائرات هيا : ";

                foreach ($airport->airplanes as $airplane) {
                    $system_log->details .= $airplane->id . " - " . $airplane->registration_id . " | ";
                }

                $airport->airplanes()->detach();
            }

            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return back()->withErrors([$exception->errorInfo]);
        }

        return redirect()->route('airports.airplanes_index')->with('success', [$system_log->details]);
    }

    public function addflight_companiesShow(Request $request)
    {
        $request->validate([
            'is_services' => 'nullable|in:1'
        ]);

        $airport = Airport::find(auth()->user()->airport_id);
        $airport->load('flight_companies');
        $query = FlightCompany::query();
        if ($request->is_services) {
            $query->where('is_services', 1);
        } else {
            $query->where('is_services', 0);
        }
        $flight_companies = $query->get();
        return view('airports_flight_companies.create', compact('flight_companies', 'airport'));
    }

    public function addflight_companies(Request $request)
    {
        $request->validate([
            'flight_companies' => 'nullable|array',
            'is_services' => 'nullable|in:1'
        ]);

        if (auth()->user()->airport_id == null) {
            return back()->withErrors(['لايمكن إضافة الشركات']);
        }

        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();
        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $airport = Airport::findOrFail(auth()->user()->airport_id);

            if (isset($request->flight_companies)) {
                $flight_companies = FlightCompany::whereIn('id', $request->flight_companies)->get();
                DB::table('airport_flight_company')->where('airport_id', $airport->id)->where('is_services', $request->is_services)->delete();
                $airport->flight_companies()->syncWithoutDetaching($flight_companies);

                $system_log->details = "تم إضافة شركات الطيران للمطار " . auth()->user()->airport->id . " - " . $airport->name . " الشركات هيا : ";
                foreach ($flight_companies as $flightCompany) {
                    $system_log->details .= $flightCompany->id . " - " . $flightCompany->name . " | ";
                }
            } else {
                $system_log->details = "تم حذف شركات الطيران من المطار " . auth()->user()->airport->id . " - " . $airport->name . " الشركات هيا : ";

                foreach ($airport->flight_companies as $flightCompany) {
                    $system_log->details .= $flightCompany->id . " - " . $flightCompany->name . " | ";
                }

                $airport->flight_companies()->detach();
            }

            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airports.index')->withErrors([$exception->errorInfo]);
        }

        return redirect()->route('airports.flight_companies_index', ['is_services' => $request->is_services])->with('success', [$system_log->details]);
    }

    public function airplanesIndex()
    {
        $airport = Airport::with('airplanes', 'airplanes.airplane_manufacturer')->find(auth()->user()->airport_id);
        if (request('print')) {
            return view('airports_airplanes.print', compact('airport'));
        } else {
            return view('airports_airplanes.index', compact('airport'));
        }
    }

    public function flight_companiesIndex()
    {
        $airport_flight_company = DB::table('airport_flight_company')->where('airport_id', auth()->user()->airport_id)->pluck('flight_company_id')->toArray();
        $airport = Airport::with(['flight_companies' => function ($q) {
            if (request('is_services')) {
                $q->where('flight_companies.is_services', true);
            } else {
                $q->where('flight_companies.is_services', false);
            }
        }])->find(auth()->user()->airport_id);
        // $flight_compaines = FlightCompany::whereIn('id',$airport_flight_company)->where('is_services',request('is_services'))->get();
        if (request('print')) {
            return view('airports_flight_companies.print', compact('airport'));
        } else {
            return view('airports_flight_companies.index', compact('airport'));
        }
    }
    public function api_flight_companies_index($services)
    {

        $flightCompanies = Airport::with(['flight_companies' => function ($q) use ($services) {
            $q->where('flight_companies.is_services', $services);
        }])->find(auth()->user()->airport_id)->flight_companies ?? [];


        return $this->success($flightCompanies, 200);
    }
    public function get_flight_companies_airplanes($id)
    {
        $query = Airplane::query()->with('airplane_manufacturer', 'airport', 'airplane_model', 'flight_company');
        if(!request('all'))
        {
            $query->where('flight_company_id', $id);
        }

        $airplanes = $query->get();
        return $this->success($airplanes, 200);
    }

    public function airplaneDestroy($id)
    {

        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();
        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $airplane = Airplane::find($id);
            $airport = Airport::find(auth()->user()->airport_id);
            $airport->airplanes()->detach($id);

            $system_log->details = "تم حذف الطائرة $airplane->id - $airplane->registration_id من المطار $airport->id - $airport->name";

            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airports_airplanes')->withErrors([$exception->errorInfo]);
        }

        return redirect()->route('airports.airplanes_index')->with('success', [$system_log->details]);
    }

    public function airplaneFlightCompany($id)
    {
        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();
        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $flightCompany = Airplane::find($id);
            $airport = Airport::find(auth()->user()->airport_id);
            $airport->flight_companies()->detach($id);

            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airplane_manufacturers.index')->withErrors([$exception->errorInfo]);
        }

        return redirect()->route('airports.flight_companies_index')->with('success', [$system_log->details]);
    }

    public function timing_airport()
    {
        return $this->success(Airport::find(Auth::user()->airport_id)->load('times'));
    }
}
