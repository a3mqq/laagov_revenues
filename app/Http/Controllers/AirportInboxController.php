<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use App\Models\AirportDayNightTiming;
use App\Models\LandingBill;
use App\Models\Message;
use App\Traits\ApiResponser;
use Auth;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AirportInboxController extends Controller
{
    use ApiResponser;
    public function statistics()
    {
        $user = Auth::user();
        $inbox_count = DB::table('messages')->where('to_user_id', $user->id)->where('to_airport_id', $user->airport_id)->where('deleted_at', null)->count();
        $sent_count = DB::table('messages')->where('user_id', $user->id)->where('airport_id', $user->airport_id)->where('deleted_at', null)->count();
        $deleted_count = DB::table('messages')->where('to_user_id', $user->id)->where('to_airport_id', $user->airport_id)->where('deleted_at', '!=', null)->count();
        return $this->success([
            'inbox_count' => $inbox_count,
            'sent_count' => $sent_count,
            'deleted_count' => $deleted_count,
        ], 200);
    }
    public function api_index()
    {
        $user = Auth::user();
        $query = Message::query();


        $query->with('to_airport:id,name')->with('user:id,name');
        if (request('q')) {
            $query->where(function ($q) {
                $q->where('subject', 'LIKE', '%' . request('q') . '%');
                $q->orWhere('body', 'LIKE', '%' . request('q') . '%');
            });
        }
        if (request('type') == 'deleted') {
            $query->onlyTrashed();
        } elseif (request('type') == 'sent') {
            $query->where('user_id', $user->id);
            $query->where('airport_id', $user->airport_id);
        } else {
            $query->where('to_user_id', $user->id);
            $query->where('to_airport_id', $user->airport_id);
        }

        $messages = $query->orderByDesc('id')->paginate(15);
        return $this->success($messages, 200);
    }
    public function destroy()
    {
        Message::whereIn('id', request('messages_ids'))->delete();
        return $this->success([], 200);
    }
    public function get_airports()
    {
        $airports = DB::table('airports')->select('id', 'name')->get();
        return $this->success($airports, 200);
    }
    public function get_airport_info()
    {

        $airport = Airport::with('invoiceValue')->where('id', auth()->user()->airport_id)->first();
        $last_bill_id =  LandingBill::orderByDesc('id')->where('airport_id', auth()->user()->airport_id)->first();
        $last_bill_id = $last_bill_id ? $last_bill_id->id + 1 : 1;
        $airport_day_night_time = AirportDayNightTiming::where('airport_id', auth()->user()->airport_id)->where('month', date('m'))->first();
        $time_range = ['18:50', '7:00'];
        if ($airport_day_night_time) {
            $time_range = [$airport_day_night_time[get_year_status() . '_sun_set'],$airport_day_night_time[get_year_status() . '_sun_rise']];
        }
        return $this->success([
            'airport' => $airport,
            'last_bill_id' => $last_bill_id,
            'time_range' => $time_range,
        ], 200);
    }
    public function get_airports_users($id)
    {
        $users = DB::table('users')->where('airport_id', $id)->get();
        return $this->success($users, 200);
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subject' => 'required',
            'body' => 'required',
            'airport_id' => 'required',
            'user_id' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error(422, $validator->errors()->all());
        }

        DB::beginTransaction();

        try {
            $message = new Message();
            $message->user_id = Auth::id();
            $message->airport_id = Auth::user()->airport_id;
            $message->to_user_id = $request->user_id;
            $message->to_airport_id = $request->airport_id;
            $message->subject = $request->subject;
            $message->body = $request->body;
            $message->save();
        } catch (\Exception $e) {
            DB::rollback();
            return $this->error(500, ['لم تتم العملية بنجاح نظرا لوجود خطا ما رمز الخطا : ' . $e->getMessage()]);
        }
        DB::commit();
        return $this->success([], 200);
    }
    public function index()
    {
        return view('airports_inbox.index');
    }
}
