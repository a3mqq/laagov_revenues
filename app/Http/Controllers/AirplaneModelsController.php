<?php

namespace App\Http\Controllers;

use App\Models\AirplaneManufacturer;
use App\Models\AirplaneModel;
use App\Models\Airport;
use App\Models\ModelType;
use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AirplaneModelsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $airplane_models = AirplaneModel::all();
        return view('airplane_models.index', compact('airplane_models'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $model_types = ModelType::select('id','name')->get();
        $airplane_manufacturers = AirplaneManufacturer::select('id', 'name')->get();
        return view('airplane_models.create', compact('airplane_manufacturers','model_types'));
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
            'name' => 'required|string',
            'type' => 'required|string',
            'weight' => 'required|numeric',
            'airplane_manufacturer_id' => 'required|exists:airplane_manufacturers,id',
        ]);

        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();

        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $airplane_model = AirplaneModel::create($request->all());
            $system_log->details = "تم إضافة طراز طائرة جديد بنجاح " . $airplane_model->name;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airplane_models.index')->withErrors([$exception->errorInfo]);
        }

        return redirect()->route('airplane_models.index')->with('success', ["تم إضافة طراز طائرة جديد بنجاح " . $airplane_model->name]);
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
    public function edit(AirplaneModel $airplane_model)
    {
        $model_types = ModelType::select('id','name')->get();
        $airplane_manufacturers = AirplaneManufacturer::select('id', 'name')->get();
        return view('airplane_models.edit', compact('airplane_manufacturers','model_types', 'airplane_model'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAirportRequest  $request
     * @param  \App\Models\Airport  $airport
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AirplaneModel $airplane_model)
    {
        $request->validate([
            'name' => 'required|string',
            'type' => 'required|string',
            'weight' => 'required|numeric',
            'airplane_manufacturer_id' => 'required|exists:airplane_manufacturers,id',
        ]);

        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();
        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $airplane_model->update($request->all());
            $system_log->details = "تم تحديث نموذج طائرة جديد بنجاح " . $airplane_model->name;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airplane_models.index')->withErrors([$exception->errorInfo]);
        }

        return redirect()->route('airplane_models.index')->with('success', ["تم تحديث نموذج طائرة جديد بنجاح " . $airplane_model->name]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Airport  $airport
     * @return \Illuminate\Http\Response
     */
    public function destroy(AirplaneModel $airplane_model)
    {
        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();
        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $airplane_model->delete();
            $system_log->details = "تم حذف نموذج الطائرة بنجاح " . $airplane_model->name;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airplane_models.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        return redirect()->route('airplane_models.index')->with('success', ["تم حذف نموذج الطائرة بنجاح " . $airplane_model->name]);
    }
}
