<?php

namespace App\Http\Controllers;

use App\Models\AirplaneManufacturer;
use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AirplaneManufacturerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $airplaneManufacturers = AirplaneManufacturer::all();
        return view('airplane_manufacturers.index', compact('airplaneManufacturers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('airplane_manufacturers.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreAirplaneManufacturerRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'logo' => 'nullable|mimes:png,jpg,jpeg,gif|max:1024',
            'address' => 'required|string',
        ]);

        $data = $request->all();
        if ($request->file('logo')) {
            $data['logo'] = $request->file('logo')->store('airplane_manufacturers_logos', 'public');
        }

        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();
          
        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $airplaneManufacturer = AirplaneManufacturer::create($data);
            $system_log->details = "تم إضافة شركة مصنعة للطائرات بنجاح " . $airplaneManufacturer->name;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airplane_manufacturers.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        return redirect()->route('airplane_manufacturers.index')->with('success', ["تم إضافة شركة صانع طائرات بنجاح " . $airplaneManufacturer->name]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AirplaneManufacturer  $airplaneManufacturer
     * @return \Illuminate\Http\Response
     */
    public function show(AirplaneManufacturer $airplaneManufacturer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AirplaneManufacturer  $airplaneManufacturer
     * @return \Illuminate\Http\Response
     */
    public function edit(AirplaneManufacturer $airplaneManufacturer)
    {
        return view('airplane_manufacturers.edit', compact('airplaneManufacturer'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateAirplaneManufacturerRequest  $request
     * @param  \App\Models\AirplaneManufacturer  $airplaneManufacturer
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AirplaneManufacturer $airplaneManufacturer)
    {
        $request->validate([
            'name' => 'required|string',
            'logo' => 'nullable|mimes:png,jpg,jpeg,gif|max:1024',
            'address' => 'required|string',
        ]);

        $data = $request->all();
        if ($request->file('logo')) {
            $data['logo'] = $request->file('logo')->store('airplane_manufacturers_logos', 'public');
        }

        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();
          
        $system_log->ip = \Request::ip();
        try {
            DB::beginTransaction();
            $airplaneManufacturer->update($data);
            $system_log->details = "تم تعديل الشركة المصنعة للطائرات بنجاح " . $airplaneManufacturer->name;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airplane_manufacturers.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        return redirect()->route('airplane_manufacturers.index')->with('success', ["تم تعديل الشركة المصنعة للطائرات بنجاح " . $airplaneManufacturer->name]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AirplaneManufacturer  $airplaneManufacturer
     * @return \Illuminate\Http\Response
     */
    public function destroy(AirplaneManufacturer $airplaneManufacturer)
    {
        $system_log = new SystemLog();
        $system_log->user_id = auth()->id();
          
        $system_log->ip = \Request::ip();

        try {
            DB::beginTransaction();
            $airplaneManufacturer->delete();
            $system_log->details = "تم حذف الشركة المصنعة للطائرات بنجاح " . $airplaneManufacturer->name;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('airplane_manufacturers.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        return redirect()->route('airplane_manufacturers.index')->with('success', ["تم حذف الشركة المصنعة للطائرات بنجاح " . $airplaneManufacturer->name]);
    }
}
