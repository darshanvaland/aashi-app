<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\State;
use App\Models\City;
use App\Models\Country;

class AdminProfileController extends Controller
{
    public function getProfile(){
        $admin= User::where('id', auth()->user()->id)->first();
        $data['countries'] = Country::all();
        return view('admin.profile.admin-profile',compact('admin','data'));
    }

    public function ProfileUpdate(Request $request)
    {
        // Validate the request data
        $request->validate([
            'fullname' => 'required|string|max:255',
            'mobile' => 'required|numeric',
            'address' => 'required|string|max:500',
            'country_id' => 'required|exists:countries,id',
            'state_id' => 'required|exists:states,id',
            'city_id' => 'required|exists:cities,id',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Get the authenticated user
        $admin = User::find(Auth::user()->id);

        // Update user data
        $admin->name = $request->input('fullname');
        // $admin->email = $request->input('email');
        $admin->mobile = $request->input('mobile');
        $admin->address = $request->input('address');
        $admin->country = $request->input('country_id');
        $admin->state = $request->input('state_id');
        $admin->city = $request->input('city_id');

       if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $filename = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('admin/uploads/admin'), $filename);
            $admin->profile_image = 'public/admin/uploads/admin/' . $filename;
        }
        $admin->save();
        return redirect()->route('getprofile')->with('success', 'Profile updated successfully!');
    }
    public function getStates($country_id)
    {
        $states = State::where('country_id', $country_id)->get(['id', 'name']);
        return response()->json($states);
    }

    public function getCities($state_id)
    {
        $cities = City::where('state_id', $state_id)->get(['id', 'name']);
        return response()->json($cities);
    }
}
