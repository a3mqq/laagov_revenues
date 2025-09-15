<?php

namespace App\Http\Controllers;

use App\Models\AccontedAmount;
use App\Models\Airport;
use App\Models\DepositReceipt;
use App\Models\FlightCompany;
use App\Models\PaymentPledge;
use App\Models\SystemLog;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class AccontedAmountsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $acconted_amounts = AccontedAmount::where('airport_id',Auth::user()->airport_id)->get();
        return view('acconted_amounts.'. (request('print') ? 'print' : 'index'), compact('acconted_amounts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $payment_pledge_ids = DB::table('payment_pledges')->where('airport_id',Auth::user()->airport_id)->select('id')->pluck('id')->toArray();
        return view('acconted_amounts.create', compact('payment_pledge_ids'));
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
            'payment_pledge_id' => 'required|exists:payment_pledges,id',
            'pledge_date' => 'required|date',
            'total' => 'required|numeric',
            'exchange_rate' => 'required|numeric',
            'total_usd' => 'required|numeric',
            'account_date' => 'required|date',
        ]);


        DB::beginTransaction();

        $request->request->add(['user_id' => Auth::user()->id]);
        $request->request->add(['airport_id' => Auth::user()->airport_id]);
        try {
            $system_log = new SystemLog();
            $system_log->user_id = auth()->id();
            $system_log->ip = \Request::ip();
            $acconted_amount = AccontedAmount::create($request->all());
            $system_log->details = "تم إضافة قيمة محتسبة بنجاح :  " . $acconted_amount->id;
            $system_log->save();
        } catch (\Illuminate\Database\QueryException $exception) {
            return $exception;
            DB::rollBack();
            return redirect()->route('acconted_amounts.index')->withErrors(['حدث خطا غير متوقع ']);
        }
        
        DB::commit();
        return redirect()->route('acconted_amounts.index')->with('success', ["تم إضافة قيمة محتسبة بنجاح :  " . $acconted_amount->id]);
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
    
    public function edit(AccontedAmount $acconted_amount)
    {
        $payment_pledge_ids = DB::table('payment_pledges')->select('id')->pluck('id')->toArray();
        return view('acconted_amounts.edit', compact('payment_pledge_ids','acconted_amount'));
    }
    
    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateFlightCompanyRequest  $request
     * @param  \App\Models\FlightCompany  $flightCompany
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AccontedAmount $acconted_amount)
    {
        
        $request->validate([
            'flight_company_id' => 'required|exists:flight_companies,id',
            'airport_id' => 'required|exists:airports,id',
            'pilot_name' => 'required|string',
            'journey_number' => 'required|string',
            'journey_goal' => 'required|string',
            'exit_point' => 'required|string',
            'signal_call' => 'required|string',
            'destination' => 'required|string',
            'departure_date' => 'required|date',
            'landing_date' => 'required|date',
        ]);
        
        DB::beginTransaction();
        
        $request->request->add(['user_id' => Auth::user()->id]);
        $request->request->add(['airport_id' => Auth::user()->airport_id]);
        try {
            $system_log = new SystemLog();
            $system_log->user_id = auth()->id();
            $system_log->ip = \Request::ip();
            $acconted_amount->update($request->all());
            $system_log->details = " تم تحديث تعهد بدفع الرسوم بنجاح :  " . $acconted_amount->id;
            $system_log->save();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('acconted_amounts.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        DB::commit();
        return redirect()->route('acconted_amounts.index')->with('success', [" تم تحديث تعهد بدفع الرسوم بنجاح :  " . $acconted_amount->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FlightCompany  $flightCompany
     * @return \Illuminate\Http\Response
     */
    public function destroy(AccontedAmount $acconted_amount)
    {


        try {
            DB::beginTransaction();
            $system_log = new SystemLog();
            $system_log->user_id = auth()->id();
            $system_log->ip = \Request::ip();
            $acconted_amount->delete();
            $system_log->details = "تم حذف القيمة المحتسبة بنجاح " . $acconted_amount->id;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('acconted_amounts.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        return redirect()->route('acconted_amounts.index')->with('success', ["تم حذف القيمة المحتسبة بنجاح " . $acconted_amount->id]);
    }
}
