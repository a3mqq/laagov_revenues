<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\LandingBill;
use DB;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $request->validate([
            "type" => "required|in:1,2"
        ]);

        $query = Invoice::query();
        $query->where('type', request('type'));
        if(auth()->user()->airport_id) {
            $query->where('airport_id', auth()->user()->airport_id);
        }
        
        $invoices = $query->orderByDesc('id')->get();
        return view('invoices.index', compact('invoices'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'airport_id' => 'required|numeric',
            'flight_company_id' => 'required|numeric',
            'bills' => 'required|array',
            'type' => 'required|numeric',
            'from_date' => 'required|date',
            'to_date' => 'required|date',
            'type' => "required|in:1,2",   
        ]);

        try {
            DB::beginTransaction();

            $bills = LandingBill::whereIn('id', $request->bills)->get();
            if ($bills->isNotEmpty()) {
                if($request->invoice_id) {
                    $invoice = Invoice::findOrFail($request->invoice_id);
                    $landing_bills = DB::table('landing_bills')->where('invoice_id', $invoice->id)->update(['invoice_id' => NULL]);
                    DB::table('landing_bills')->whereIn('id', $bills->pluck('id'))->update(['invoice_id' => $invoice->id]);
                } else {
                    $invoice = Invoice::create($request->all());
                }

                foreach ($bills as $bill) {
                    if ($bill->status_id != 4) {
                        DB::rollBack();
                        return back()->withErrors('توجد فاتورة غير مكتملة');
                    }
                    $bill->invoice_id = $invoice->id;
                    $bill->save();
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->withErrors([$th->getMessage()]);
        }

        if($request->invoice_id) {
            return redirect()->route('invoices.index')->with('success', ['تم تعديل الفاتورة بنجاح ' . $invoice->id]);
        } else {
            return redirect()->route('invoices.index')->with('success', ['تم إنشاء الفاتورة بنجاح ' . $invoice->id]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function show(Invoice $invoice)
    {
        return view('bills.statement', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function edit(Invoice $invoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Invoice $invoice)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Invoice  $invoice
     * @return \Illuminate\Http\Response
     */
    public function destroy(Invoice $invoice)
    {
        DB::table('landing_bills')->where('invoice_id', $invoice->id)->update(['invoice_id' => null]);
        $invoice->delete();
        return redirect()->back()->with('success', ['تم حذف الفاتورة بنجاح']);
    }

    public function shortInvoice(Invoice $invoice)
    {
        $none_landscape = 1;
        return view('bills.statement_summary', compact('invoice', 'none_landscape'));
    }

    public function detailedInvoice(Invoice $invoice)
    {
        return view('bills.statement', compact('invoice'));
    }

    public function approve($id) {
        $invoice = Invoice::findOrFail($id);
        $invoice->approve = 1;
        $invoice->approve_at = now();
        $invoice->save();
        return redirect()->back()->with('success', ['تم اعتماد الفاتورة بنجاح']);
    }
}
