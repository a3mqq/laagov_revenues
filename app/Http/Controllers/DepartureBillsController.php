<?php

namespace App\Http\Controllers;

use Auth;
use Validator;
use App\Models\Airport;
use App\Traits\ApiResponser;
use Illuminate\Http\Request;
use App\Models\departureBill;
use App\Models\FlightCompany;
use App\Models\DeparturebillCosts;
use Illuminate\Support\Facades\DB;
use App\Models\departureBillElement;

class DepartureBillsController extends Controller
{
    use ApiResponser;

    public function index() {
        $query = departureBill::query();

        if(request()->input('flight_company_id')) {
            $query->where('flight_company_id', request('flight_company_id'));
        }

        if(request('from_date') && request('to_date')) {
            $query->whereBetween('created_at', [request('from_date'), request('to_date')]);
        }

        if(auth()->user()->airport_id) {
            $query->where('airport_id', auth()->user()->airport_id);
        }

        if(request('status_id')) {
            $query->where('status_id', request('status_id'));
        }
        
        if(request('status_id') == 1 && request('in_airport')) {
            $query->where('to_mng', 0);
        }

        if(request('status_id') == 1 && !request('in_airport')) {
            $query->where('to_mng', 1);
        }
        

        if(request('id')) {
            $query->where('id', request('id'));
        }

        if(request('airport_id') && auth()->user()->permission == "mng") {
            $query->where('airport_id', request('airport_id'));
        }


        if(request('month')) {
            $query->where('date', request('month'));
        }

        $bills = $query->orderByDesc('id')->paginate(15);
        $airport_compaines = auth()->user()->airport_id ? DB::table('airport_flight_company')->where('airport_id', auth()->user()->airport_id)->pluck('id') : FlightCompany::pluck("id");
        $flight_companies = auth()->user()->airport_id ? auth()->user()->airport->flight_companies : FlightCompany::select('id','name','code')->get();
        return view('departure_bills.index', compact('bills','flight_companies'));
    }

    public function create() {
        return view('departure_bills.create');
    }

    public function getCosts() {
        $costs = DeparturebillCosts::all();
        return $this->success($costs);
    }

    public function getElements($id) {
        $bill = departureBill::findOrFail($id)->load('elements');
        return $this->success($bill);
    }
    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array',
            'date' => 'required',
            'flight_company' => 'required|exists:flight_companies,id'
        ]);

        if ($validator->fails()) {
            return $this->error(422, $validator->errors()->all());
        }
        $bill = new departureBill();
        $bill->date = $request->date;
        $bill->flight_company_id = $request->flight_company;
        $bill->airport_id = auth()->user()->airport_id;
        $bill->status_id = 1;
        $bill->point = departureBill::where('airport_id', auth()->user()->airport_id)->count() + 1;
        $bill->user_id = Auth::id();
        $total = 0;
        $bill->save();
        foreach($request->items as $item) {
            $cost = DeparturebillCosts::findOrFail($item['cost']);
            $element = new departureBillElement();
            $element->cost_id = $item['cost'];
            $element->qty = $item['qty'];
            $element->person = $cost->person;
            $element->total_person = $cost->person * $item['qty'];
            $element->security = $cost->security;
            $element->total_security = $cost->security * $item['qty'];
            $element->total = $element->total_person + $element->total_security;
            $element->departure_bill_id = $bill->id;
            $element->airport_id = auth()->user()->airport_id;
            $element->flight_company_id = $request->flight_company;
            $total += $element->total;
            $element->save();
        }
        $bill->total_amount = $total;
        $bill->save();
        return $this->success();
    }


    public function show($id) {
        $bill = departureBill::findOrFail($id);
        return view('departure_bills.show', compact('bill'));
    }

    public function print($id) {
        $bill = departureBill::findOrFail($id);
        return view('departure_bills.print', compact('bill'));
    }

    public function approve($id) {
        $bill = departureBill::findOrFail($id);
        if(Auth::user()->mng) {
            $bill->status_id = 4;
        } else {
            $bill->status_id = 2;
        }
        $bill->save();
        return redirect()->back()->with('success', ['تم تأكيد الفاتورة بنجاح']);
    }
    public function approves(Request $request) {
        $request->validate([
            'bills' => 'required|array',
        ]);

        if(Auth::user()->mng) {
            foreach($request->bills as $id) {
                $bill = departureBill::findOrFail($id);
                $bill->status_id = 4;
                $bill->save();
            }
        } else {
            foreach($request->bills as $id) {
                $bill = departureBill::findOrFail($id);
                $bill->status_id = 2;
                $bill->save();
            }
        }
        return redirect()->back()->with('success', ['تم تأكيد الفواتير بنجاح']);
        
    }
    
    public function reject($id, Request $request) {
        $request->validate([
            "notes" => 'required'
        ]);
        $bill = departureBill::findOrFail($id);
        $bill->notes = $request->notes;
        $bill->status_id = 3;
        $bill->save();

        return redirect()->back()->with('success', ['تم رفض الفاتورة بنجاح']);
    }

    public function edit($id) {
        $bill = departureBill::findOrFail($id)->id;
        return view('departure_bills.edit', compact('bill'));
    }

    public function update(Request $request) {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array',
            'date' => 'required',
            'flight_company' => 'required|exists:flight_companies,id',
            'bill' => 'required'
        ]);

        if ($validator->fails()) {
            return $this->error(422, $validator->errors()->all());
        }


        $bill = departureBill::findOrFail($request->bill);
        $bill->date = $request->date;
        $bill->flight_company_id = $request->flight_company;
        
        $total = 0;
        foreach($bill->elements as $element ) {
            $element->delete();
        }

        foreach($request->items as $item) {
            $cost = DeparturebillCosts::findOrFail($item['cost']);
            $element = new departureBillElement();
            $element->cost_id = $item['cost'];
            $element->qty = $item['qty'];
            $element->person = $cost->person;
            $element->total_person = $cost->person * $item['qty'];
            $element->security = $cost->security;
            $element->total_security = $cost->security * $item['qty'];
            $element->total = $element->total_person + $element->total_security;
            $element->departure_bill_id = $bill->id;
            $element->airport_id = auth()->user()->airport_id;
            $element->flight_company_id = $request->flight_company;
            $total += $element->total;
            $element->save();
        }

        $bill->total_amount = $total;
        $bill->status_id = 1;
        $bill->save();
        return $this->success();
    }
    public function destroy($id) {
        $bill = departureBill::findOrFail($id);
        $bill->delete();
        return redirect()->back()->with('success', ['تم حذف الفاتورة بنجاح']);
    }

    public function statement(Request $request) {
        $query = departureBill::query();
        if($request->bills) {
            $query->whereIn('id', $request->bills);
        }

        if($request->flight_company_id) {
            $query->where('flight_company_id', $request->flight_company_id);
        }
        $bills = $query->get();

        $flight_company = $request->flight_company_id ? FlightCompany::findOrFail($request->flight_company_id)->name : "كل الشركات";
        return view('departure_bills.print_list', compact('bills','flight_company'));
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
                    $bill = DepartureBill::findOrFail($id);
                    $bill->status_id = 2;
                    $bill->save();
                }
            }

            if (Auth::user()->mng) {
                foreach ($request->bills as $id) {
                    $bill = DepartureBill::findOrFail($id);
                    $bill->status_id = 4;
                    $bill->save();
                }
            }

            return redirect()->back()->with('success', ['تم قبول الفواتير بنجاح']);
        }


        if ($request->is_approve == 0 && $request->is_reject == 1) {
            if (Auth::user()->airport_id && Auth::user()->airport_mng) {
                foreach ($request->bills as $id) {
                    $bill = DepartureBill::findOrFail($id);
                    $bill->status_id = 3;
                    $bill->airport_mng_notes = $request->notes;
                    $bill->save();
                }
            }

            if (Auth::user()->mng) {
                foreach ($request->bills as $id) {
                    $bill = DepartureBill::findOrFail($id);
                    $bill->mng_notes = $request->notes;
                    $bill->status_id = 3;
                    $bill->save();
                }
            }

            return redirect()->back()->withErrors(['تم الرفض على الفواتير بنجاح']);
        }

    }


    public function change_request($id, Request $request) {
        $request->validate([
            'notes' => 'required'
        ]);
        $bill = DepartureBill::findOrFail($id);
        $bill->change_request_notes = $request->notes;
        $bill->status_id = 3;
        $bill->save();

        return redirect()->back()->with('success', ['تم إنشاء طلب تعديل بنجاح']);
    }

    public function find() {
        $bill = departureBill::find(request('id'));
        if($bill) {
            return view('departure_bills.show', compact('bill'));
        } else {
            return redirect()->back()->withErrors(['لم يتم العثور على فاتورة بهذا الرقم']);
        }
    }

    public function to_mng(Request $request) {
        $request->validate([
            "bills" => "required",
        ]);

        foreach($request->bills as $id) {
            $bill = departureBill::findOrFail($id);
            $bill->to_mng = 1;
            $bill->save();
        }

        return redirect()->back()->with('success', ['تمت الإحالة بنجاح']);
    }
    

}
