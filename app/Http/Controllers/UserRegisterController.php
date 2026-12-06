<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\UserRegisterRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Country;
use App\Models\State;
use App\Models\City;

class UserRegisterController extends Controller
{
    public function index(){
        $countries = Country::all();
        return view('user.register',compact('countries'));
    }

    public function store(UserRegisterRequest $request){
        try{
            return DB::transaction(function() use($request){
                User::create([
                    'name' => $request->full_name,
                    'email' => $request->email,
                    'country_id' => $request->country,
                    'state_id' => $request->state,
                    'city_id' => $request->city,
                    'password' => Hash::make($request->password)
                ]);

                return redirect()->route('login.index')->with('success','Register successfully');
            });
        }catch(\Exception $e){
            \Log::error("error",["message"=> $e->getMessage()]);
            return redirect()->back()->with('error','something went wrong');
        }
    }

    public function users(){
        $users = User::all();
        return view('user.users',compact('users'));
    }

    public function getState($id){
        $states = State::where('country_id',$id)->get();
        return $states;
    }

    public function getCity($id){
        $cities = City::where('state_id',$id)->get();
        return $cities;
    }
}
