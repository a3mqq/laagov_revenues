<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use App\Models\LandingBill;
use Illuminate\Http\Request;
use App\Models\departureBill;
use App\Models\FlightCompany;
use App\Models\PaymentPledge;
use App\Models\DepositReceipt;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request) {
        $request->validate([
            'type' => 'required'
        ]);
        $flight_companies = Auth::user()->airport_id ? Airport::find(Auth::user()->airport_id)->flight_companies : FlightCompany::orderByDesc('id')->get();
        if($request->type == 1 ) {
            $payment_pledges = PaymentPledge::whereBetween('created_at', [$request->from_date, $request->to_date])->get();
            return view('payment_pledges.' . (request('print') ? 'print' : 'index'), compact('payment_pledges','flight_companies'));
        }

        if($request->type == 2 ) {
            $deposit_receipts = DepositReceipt::whereBetween('created_at', [$request->from_date, $request->to_date])->get();
            return view('deposit_receipts.' . (request('print') ? 'print' : 'index'), compact('deposit_receipts', 'flight_companies'));
        }

        if($request->type == 3) {
            $airports = Airport::select('id', 'name')->get();
            $bills = LandingBill::whereBetween('departure_time', [$request->from_date, $request->to_date])->get();
            return view('bills.' . (request('print') ? 'statement' : 'index') , compact('bills', 'flight_companies', 'airports'));
        }

        if($request->type == 4 ) {

            $bills = departureBill::whereBetween('created_at', [$request->from_date, $request->to_date])->paginate(10);
            $airports = Airport::select('id', 'name')->get();
            return view('departure_bills.index', compact('flight_companies', 'airports','bills'));
        }
    }

    public function report() {
    }
}
