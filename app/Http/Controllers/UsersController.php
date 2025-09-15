<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use App\Models\Log;
use App\Models\User;
use Auth;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::orderByDesc('id')->get();
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $airports = Airport::select('id', 'name')->get();
        return view('users.create', compact('airports'));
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
            'name' => 'required|string',
            'airport_id' => 'nullable',
            'email' => 'required|email|unique:users',
            'permission' => 'required|in:airport_user,airport_mng,mng,mng_user',
            'airport_id' => 'nullable|numeric',
            'password' => 'required|confirmed|min:6',
        ]);
        DB::beginTransaction();
        try {

            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->permission = $request->permission;
            switch ($request->permission) {
                case 'airport_user':
                    $user->airport_id = $request->airport_id;
                    $user->airport_mng = false;
                    $user->mng = false;
                    $user->mng_user = false;
                    break;
                case 'airport_mng':
                    $user->airport_id = $request->airport_id;
                    $user->airport_mng = true;
                    $user->mng = false;
                    $user->mng_user = false;
                    break;
                case 'mng':
                    $user->airport_id = null;
                    $user->airport_mng = false;
                    $user->mng = true;
                    $user->mng_user = false;
                    break;
                case 'mng_user':
                    $user->airport_id = null;
                    $user->airport_mng = false;
                    $user->mng = true;
                    $user->mng_user = true;
                    break;
                default:
                    # code...
                    break;
            }
            $user->password = bcrypt($request->password);
            $user->save();
            $system_log = new Log();
            $system_log->user = Auth::id();
            $system_log->details = "تم إضافة المستخدم : " . $user->id . " بنجاح";
            $system_log->log_type = 2;
            $system_log->time = now();
            $system_log->ip = $request->ip();
            $system_log->save();
        } catch (\Exception $e) {
            return $e;
            DB::rollback();
        }
        DB::commit();
        return redirect()->route('users.index')->with('success', ['تم إضافة المستخدم بنجاح']);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        $airports = Airport::select('id', 'name')->get();
        return view('users.edit', compact('user', 'airports'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
            'permission' => 'required|in:airport_user,airport_mng,mng',
            'password' => 'nullable|confirmed|min:6',
            'airport_id' => 'required'
        ]);
        DB::beginTransaction();
        try {

            $user = User::findOrFail($id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->airport_id = $request->airport_id;
            $user->permission = $request->permission;
            if ($request->password) {
                $user->password = bcrypt($request->password);
            }


            switch ($request->permission) {
                case 'airport_user':
                    $user->airport_id = $request->airport_id;
                    $user->airport_mng = false;
                    $user->mng = false;
                    $user->mng_user = false;
                    break;
                case 'airport_mng':
                    $user->airport_id = $request->airport_id;
                    $user->airport_mng = true;
                    $user->mng = false;
                    $user->mng_user = false;
                    break;
                case 'mng':
                    $user->airport_id = null;
                    $user->airport_mng = false;
                    $user->mng = true;
                    $user->mng_user = false;
                    break;
                case 'mng_user':
                    $user->airport_id = null;
                    $user->airport_mng = false;
                    $user->mng = true;
                    $user->mng_user = true;
                    break;
                default:
                    # code...
                    break;
            }


            
            $user->save();

            $system_log = new Log();
            $system_log->user = Auth::id();
            $system_log->details = "تم تحديث المستخدم : " . $user->id . " بنجاح";
            $system_log->log_type = 3;
            $system_log->time = now();
            $system_log->ip = $request->ip();
            $system_log->save();
        } catch (\Exception $e) {
            return $e;
            DB::rollback();
        }
        DB::commit();
        return redirect()->route('users.index')->with('success', ['تم تحديث بيانات المستخدم بنجاح']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $user = User::findOrFail($id);
            $system_log = new Log();
            $system_log->user = Auth::id();
            $system_log->details = "تم حذف المستخدم : " . $user->id . " بنجاح";
            $system_log->log_type = 4;
            $system_log->time = now();
            $system_log->ip = request()->ip();
            $system_log->save();

            $user->delete();
        } catch (\Exception $e) {
            return $e;
            DB::rollback();
        }
        DB::commit();
        return redirect()->route('users.index')->with('success', ['تم حذف المستخدم بنجاح']);
    }
}
