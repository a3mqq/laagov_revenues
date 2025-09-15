<?php

namespace App\Http\Controllers;

use DB;
use Auth;
use App\Models\Log;
use App\Models\Airport;
use App\Models\Currency;
use App\Models\SystemLog;
use App\Models\CostCenter;
use App\Models\LandingBill;
use Illuminate\Http\Request;
use App\Models\AccLevelThree;
use App\Models\DepositReceipt;
use App\Models\EntryFullTransaction;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function sections()
    {
        if (auth()->check()) {
            if (!auth()->user()->airport_mng && !auth()->user()->mng) {
                return redirect(url('/user'));
            }
            if (auth()->user()->mng) {
                return redirect(url('/home'));
            }
        }
        return view('sections');
    }
    public function index()
    {
        $airports_count = DB::table('airports')->count();
        $flight_companies_count = DB::table('flight_companies')->count();
        $airplane_manufacturers_count = DB::table('airplane_manufacturers')->count();
        $airplanes_count = DB::table('airplanes')->count();
        $model_types_count = DB::table('model_types')->count();
        $users_count = DB::table('users')->count();
        $airports = Airport::all();
        return view('index', compact('airports', 'airports_count', 'flight_companies_count', 'airplane_manufacturers_count', 'airplanes_count', 'model_types_count', 'users_count'));
    }
    public function user_index()
    {
        $airport_id = Auth::user()->airport_id;
        $flight_companies_count = DB::table('airport_flight_company')->where('airport_id', $airport_id)->count();
        $airplanes_count = DB::table('airplane_airport')->where('airport_id', $airport_id)->count();
        $users_count = DB::table('users')->where('airport_id', $airport_id)->count();
        $bills = LandingBill::where('airport_id', Auth::user()->airport_id)->orderByDesc('id')->take(8)->get();
        $deposit_receipts = DepositReceipt::where('airport_id', Auth::user()->airport_id)->orderByDesc('id')->take(8)->get();
        return view('user_index', compact('flight_companies_count', 'deposit_receipts', 'airplanes_count', 'bills', 'users_count'));
    }

    public function settings()
    {
        $dollar = Currency::where('name', 'dollar')->first();
        $euro = Currency::where('name', 'euro')->first();
        return view('settings', compact('dollar', 'euro'));
    }

    public function settings_store(Request $request)
    {
        $request->validate([
            'dollar' => 'required|numeric',
            'euro' => 'required|numeric'
        ]);


        DB::beginTransaction();
        try {
            Currency::truncate();
            $dollar = new Currency();
            $dollar->name = "dollar";
            $dollar->value = $request->dollar;
            $dollar->save();


            $euro = new Currency();
            $euro->name = "euro";
            $euro->value = $request->euro;
            $euro->save();
            DB::commit();
            return redirect()->back()->with('success', ['تم اجراء التعديلات بنجاح']);
        } catch (\Exception $e) {
            return redirect()->back()->with('danger', ["حدث خطأ يرجى المحاولة لاحقاََ"]);
        }
    }


    public function change_password() {
        return view('password');
    }

    public function change_password_store(Request $request) {
        $request->validate([
            "password" => "required|confirmed",
            "password_confirmation" => "required"
        ]);
        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/')->with('success', ["تم تغيير كلمة المرور بنجاح"]);
    }
}
