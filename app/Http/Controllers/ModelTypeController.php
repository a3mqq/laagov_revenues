<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use App\Models\ModelType;
use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ModelTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $model_types = ModelType::all();
        return view('model_types.index', compact('model_types'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('model_types.create');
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
        ]);


        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();
        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $model_type = ModelType::create($request->all());
            $model_type->save();
            $system_log->details = "تم إضافة تصنيف جديد بنجاح " . $model_type->name;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('model_types.index')->withErrors([$exception->errorInfo]);
        }

        return redirect()->route('model_types.index')->with('success', ["تم إضافة تصنيف جديد بنجاح " . $model_type->name]);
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
    public function edit(ModelType $model_type)
    {
        return view('model_types.edit', compact('model_type'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAirportRequest  $request
     * @param  \App\Models\Airport  $airport
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ModelType $model_type)
    {
        $request->validate([
            'name' => 'required|string',
        ]);

        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();

        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $model_type->update($request->all());
            $model_type->save();
            $system_log->details = "تم تعديل نوع النموذج بنجاح " . $model_type->name;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('model_types.index')->withErrors([$exception->errorInfo]);
        }

        return redirect()->route('model_types.index')->with('success', ["تم تعديل نوع النموذج بنجاح " . $model_type->name]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Airport  $airport
     * @return \Illuminate\Http\Response
     */
    public function destroy(ModelType $model_type)
    {
        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();

        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $model_type->delete();
            $system_log->details = "تم حذف نوع النموذج بنجاح " . $model_type->name;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('model_types.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        return redirect()->route('model_types.index')->with('success', ["تم حذف نوع النموذج بنجاح " . $model_type->name]);
    }
}
