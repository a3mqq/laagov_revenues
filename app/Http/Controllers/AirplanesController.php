<?php

namespace App\Http\Controllers;

use App\Models\Airplane;
use App\Models\AirplaneManufacturer;
use App\Models\AirplaneModel;
use App\Models\Airport;
use App\Models\FlightCompany;
use App\Models\SystemLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AirplanesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $airplanes = Airplane::all();
        return view('airplanes.index', compact('airplanes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $airplane_models = AirplaneModel::select('id', 'name')->get();
        $airplane_manufacturers = AirplaneManufacturer::select('id', 'name')->get();
        $flight_companies = FlightCompany::select('id', 'name')->get();
        $airports = Airport::select('id', 'name')->get();
        return view('airplanes.create', compact('airplane_manufacturers', 'flight_companies', 'airplane_models', 'airports'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreAirportRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'registration_id' => 'required',
            'airplane_model_id' => 'required|exists:airplane_models,id',
            'airplane_manufacturer_id' => 'required|exists:airplane_manufacturers,id',
            'notes' => 'nullable'
        ]);


        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();

        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $airplane = Airplane::create($request->all());
            $system_log->details = "تم إضافة طائرة جديدة بنجاح " . $airplane->name;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airplanes.index')->withErrors([$exception->errorInfo]);
        }

        return redirect()->route('airplanes.index')->with('success', ["تم إضافة طائرة جديدة بنجاح " . $airplane->name]);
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
    public function edit(Airplane $airplane)
    {
        $airplane_models = AirplaneModel::select('id', 'name')->get();
        $airplane_manufacturers = AirplaneManufacturer::select('id', 'name')->get();
        $flight_companies = FlightCompany::select('id', 'name')->get();

        $airports = Airport::select('id', 'name')->get();
        return view('airplanes.edit', compact('airplane_manufacturers', 'flight_companies', 'airplane', 'airplane_models', 'airports'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAirportRequest  $request
     * @param  \App\Models\Airport  $airport
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Airplane $airplane)
    {
        $request->validate([
            'registration_id' => 'required',
            'airplane_model_id' => 'required|exists:airplane_models,id',
            'airplane_manufacturer_id' => 'required|exists:airplane_manufacturers,id',
            'notes' => 'nullable'
        ]);

        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();

        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $airplane->update($request->all());
            $system_log->details = "تم تحديث الطائرة بنجاح " . $airplane->name;
            $system_log->save();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return redirect()->route('airplanes.index')->withErrors([$exception->errorInfo]);
        }

        return redirect()->route('airplanes.index')->with('success', ["تم تحديث الطائرة بنجاح " . $airplane->name]);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Airport  $airport
     * @return \Illuminate\Http\Response
     */
    public function destroy(Airplane $airplane)
    {
        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();
        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $airplane->delete();
            $system_log->details = "تم حذف الطائرة بنجاح " . $airplane->registration_id;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airplanes.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        return redirect()->route('airplanes.index')->with('success', ["تم حذف الطائرة بنجاح " . $airplane->registration_id]);
    }
}
