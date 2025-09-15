<?php

namespace App\Http\Controllers;

use Auth;
use App\Models\Airport;
use App\Models\SystemLog;
use App\Models\LandingBill;
use Illuminate\Http\Request;
use App\Models\FlightCompany;
use App\Models\DepositReceipt;
use Illuminate\Support\Facades\DB;

class DepositReceiptsController extends Controller
{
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
        if(auth()->user()->airport_id) {
            $query_bills->where('airport_id', auth()->user()->airport_id);
        }
        $bills = $query_bills->where('type', 'deposit')->when(request('status_id'), function($q) {
            $q->where('status_id', request('status_id'));
        })->get();
        return view('deposit_receipts.index', compact('airports', 'flight_companies', 'bills'));
    }
    public function statement(Request $request)
    {
        $query = DepositReceipt::query();
        $flight_company = null;
        if ($request->flight_company_id) {
            $flight_company = FlightCompany::findOrFail($request->flight_company_id);
            $query->where('flight_company_id', $request->flight_company_id);
        }
        $query->whereBetween('payment_date', [$request->from_date, $request->to_date]);
        $deposit_receipts = Auth::user()->airport_id ? $query->where('airport_id', Auth::user()->airport_id)->get() : $query->get();
        $flight_companies = Auth::user()->airport_id ? Airport::find(Auth::user()->airport_id)->flight_companies : FlightCompany::orderByDesc('id')->get();

        if ($request->print_list) {
            if ($request->receipts) {
                $deposit_receipts = DepositReceipt::whereIn('id', $request->receipts)->get();
                return view('deposit_receipts.statement ', compact('deposit_receipts', 'flight_companies', 'flight_company'));
            } else {
                return back()->withErrors('يجب تحديد فاتورة على الاقل');
            }
        }

        return view('deposit_receipts.index', compact('deposit_receipts', 'flight_companies', 'flight_company'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $flight_companies = Auth::user()->airport_id ? Airport::find(Auth::user()->airport_id)->flight_companies : FlightCompany::orderByDesc('id')->get();
        return view('deposit_receipts.create', compact('flight_companies'));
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
            'flight_company_id' => 'required|exists:flight_companies,id',
            'deposit_number' => 'required|string',
            'payment_date' => 'required|date',
            'amount' => 'required|numeric',
            'amount_usd' => 'required|numeric',
            'note' => 'string',
        ]);

        DB::beginTransaction();

        $request->request->add(['user_id' => Auth::user()->id]);
        $request->request->add(['airport_id' => Auth::user()->airport_id]);
        if ($request->note) {
            $request->request->add(['note' => $request->note]);
        }
        try {

            $airport = Airport::find(Auth::user()->airport_id);
            if ($request->amount) {
                $airport->balance_lyd =  $airport->balance_lyd - $request->amount;
            }
            if ($request->amount_usd) {
                $airport->balance_lyd =  $airport->balance_usd - $request->amount_usd;
            }
            $airport->save();

            $system_log = new SystemLog();
            $system_log->user_id = auth()->id();
            $system_log->ip = \Request::ip();
            $deposit_receipt = DepositReceipt::create($request->all());
            $system_log->details = "تم إضافة إيصال قبض بنجاح :  " . $deposit_receipt->id;

            $system_log->save();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('flight_companies.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        DB::commit();
        return redirect()->route('deposit_receipts.print', ['id' => $deposit_receipt->id])->with('success', ["تم إضافة إيصال قبض بنجاح :  " . $deposit_receipt->id]);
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
        return view('deposit_receipts.show', compact('payment'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\FlightCompany  $flightCompany
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $payment = LandingBill::findOrFail($id);
        $flight_companies = Auth::user()->airport_id ? Airport::find(Auth::user()->airport_id)->flight_companies : FlightCompany::orderByDesc('id')->get();
        return view('deposit_receipts.edit', compact('payment', 'flight_companies'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateFlightCompanyRequest  $request
     * @param  \App\Models\FlightCompany  $flightCompany
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DepositReceipt $deposit_receipt)
    {
        $request->validate([
            'flight_company_id' => 'required|exists:flight_companies,id',
            'deposit_number' => 'required|string',
            'payment_date' => 'required|date',
            'amount' => 'required|numeric',
            'amount_usd' => 'required|numeric',
        ]);


        DB::beginTransaction();


        try {


            $airport = Airport::find(Auth::user()->airport_id);
            if ($request->amount) {
                $airport->balance_lyd =  $airport->balance_lyd - $request->amount;
            }
            if ($request->amount_usd) {
                $airport->balance_lyd =  $airport->balance_usd - $request->amount_usd;
            }
            $airport->save();


            $system_log = new SystemLog();
            $system_log->user_id = auth()->id();
            $system_log->ip = \Request::ip();
            $deposit_receipt->update($request->all());
            $system_log->details = "تم تحديث إيصال قبض بنجاح :  " . $deposit_receipt->id;
            $system_log->save();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('flight_companies.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        DB::commit();
        return redirect()->route('deposit_receipts.index')->with('success', ["تم تحديث إيصال قبض بنجاح :  " . $deposit_receipt->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FlightCompany  $flightCompany
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {


        $request->validate([
            "id" => "required",
        ]);


        $deposit_receipt = LandingBill::find($request->id);


        try {
            DB::beginTransaction();
            $system_log = new SystemLog();
            $system_log->user_id = auth()->id();
            $system_log->ip = \Request::ip();
            $deposit_receipt->delete();
            $system_log->details = "تم حذف إيصال الإيداع بنجاح " . $deposit_receipt->id;
            $system_log->save();
            DB::commit();
        } catch (\Illuminate\Database\QueryException $exception) {
            DB::rollBack();
            return redirect()->route('deposit_receipts.index')->withErrors(['حدث خطا غير متوقع ']);
        }

        return redirect()->route('deposit_receipts.index')->with('success', ["تم حذف إيصال الإيداع بنجاح " . $deposit_receipt->id]);
    }


    public function change_request($id, Request $request) {
        $bill = LandingBill::findOrFail($id);
        $bill->update([
            "status_id" => 3,
            'airport_mng_notes' => $request->notes,
        ]);


        return redirect()->back()->with("success", ['تم طلب التعديل للمطار بنجاح']);
    }

    public function approve($id)
    {
        $bill = DepositReceipt::findOrFail($id);
        if (Auth::user()->mng) {
            $bill->status_id = 4;
        } else {
            $bill->status_id = 2;
        }
        $bill->save();
        return redirect()->back()->with('success', ['تم تأكيد الايصال بنجاح']);
    }

    public function reject($id, Request $request)
    {
        $request->validate([
            "notes" => 'required'
        ]);
        $bill = DepositReceipt::findOrFail($id);
        $bill->notes = $request->notes;
        $bill->status_id = 3;
        $bill->save();

        return redirect()->back()->with('success', ['تم رفض الايصال بنجاح']);
    }

    public function print($id)
    {
        $payment = LandingBill::findOrFail($id);
        return view('deposit_receipts.print', compact('payment'));
    }

    public function find() {
        $deposit_receipt = DepositReceipt::find(request('id'));
        if($deposit_receipt) {
            return view('deposit_receipts.print', compact('deposit_receipt'));
        } else {
            return redirect()->back()->withErrors(['لم يتم العثور على ايصال بهذا الرقم']);
        }
    }
}
