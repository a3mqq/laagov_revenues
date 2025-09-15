<?php

namespace App\Http\Controllers;

use App\Models\FlightCompany;
use App\Models\SystemLog;
use App\Traits\ApiResponser;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class FlightCompanyController extends Controller
{
    use ApiResponser;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function api_index()
    {
        $flight_companies = FlightCompany::all();
        return $this->success($flight_companies, 200);
    }
    public function index()
    {
        $query = FlightCompany::query();
        if (request("is_services")) {
            $query->where('is_services', 1);
        }

        if (!request("is_services")) {
            $query->where('is_services', 0);
        }

        $flight_companies = $query->get();
        return view('flight_companies.index', compact('flight_companies'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('flight_companies.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreFlightCompanyRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'logo' => 'nullable|mimes:png,jpg,jpeg,gif|max:1024',
            'type' => 'required|string',
            'code' => 'required|unique:flight_companies,code',
        ]);
        $data = $request->all();
        $data['is_services'] = $request->is_services;
        $data['code'] = strtoupper($request->code);
        $data['is_services'] = request('is_services') ??  0;
        if ($request->file('logo')) {
            $data['logo'] = $request->file('logo')->store('flight_companies_logos', 'public');
        }

        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();

        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $flightCompany = FlightCompany::create($data);

            $system_log->details = "تم إضافة شركة طياران جديدة بنجاح " . $flightCompany->name;
            $system_log->save();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return $exception;
            return redirect()->route('flight_companies.index')->withErrors(['حدث خطا غير متوقع ']);
        }
        return redirect()->route('flight_companies.index', ['is_services' => $request->is_services])->with('success', ["تم شركة طياران جديدة بنجاح " . $flightCompany->name]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\FlightCompany  $flightCompany
     * @return \Illuminate\Http\Response
     */
    public function show(FlightCompany $flightCompany)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\FlightCompany  $flightCompany
     * @return \Illuminate\Http\Response
     */
    public function edit(FlightCompany $flightCompany)
    {
        return view('flight_companies.edit', compact('flightCompany'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateFlightCompanyRequest  $request
     * @param  \App\Models\FlightCompany  $flightCompany
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, FlightCompany $flightCompany)
    {
        $request->validate([
            'name' => 'required|string',
            'logo' => 'nullable|mimes:png,jpg,jpeg,gif|max:1024',
            'type' => 'required|string',
        ]);

        $data = $request->all();
        if ($request->file('logo')) {
            $data['logo'] = $request->file('logo')->store('flight_companies_logos', 'public');
        }

        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();

        $system_log->ip = \Request::ip();
        try {
            DB::beginTransaction();
            $flightCompany->update($data);
            $system_log->details = "تم تعديل شركة الطياران بنجاح " . $flightCompany->name;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('flight_companies.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        if ($flightCompany->is_services) {
            $service = $flightCompany->is_services;
        } else {
            $service = null;
        }

        return redirect()->route('flight_companies.index', ['is_services' => $service])->with('success', ["تم تعديل شركة الطياران بنجاح " . $flightCompany->name]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FlightCompany  $flightCompany
     * @return \Illuminate\Http\Response
     */
    public function destroy(FlightCompany $flightCompany)
    {
        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();

        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $flightCompany->delete();
            $system_log->details = "تم حذف شركة الطياران بنجاح " . $flightCompany->name;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('flight_companies.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        if ($flightCompany->is_services) {
            $service = $flightCompany->is_services;
        } else {
            $service = null;
        }

        return redirect()->route('flight_companies.index', ['is_services' => $service])->with('success', ["تم حذف شركة الطياران بنجاح " . $flightCompany->name]);
    }
}
