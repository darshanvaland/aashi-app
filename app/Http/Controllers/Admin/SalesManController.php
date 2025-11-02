<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\ProductImages;
use App\Models\ProductColor;
use App\Models\ProductMaster;
use App\Models\StockCreditDebit;
use App\Models\StockManage;
use App\Models\State;
use App\Models\City;
use App\Models\Country;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Str;
use DataTables;
class SalesManController extends Controller
{
    public function index()
    {
        $salesmen = User::where('role', 3)->get();
        return view('admin.salesman.index',compact('salesmen'));
    }

    public function createSalesman()
    {
        $data['countries'] = Country::all();
        $data['category'] = Category::all();
        $data['sub_category'] = SubCategory::all();
        return view('admin.salesman.create', compact('data'));
    }


    public function salesmanstore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'email' => 'required|email|unique:users,email',
            'mobile' => ['required', 'regex:/^[0-9]{10,15}$/', 'unique:users,mobile'],
            'month_target' => 'required|int',
            'country_id' => 'required|exists:countries,id',
            'state_id' => 'required|exists:states,id',
            'city_id' => 'required|exists:cities,id',
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', // max 2MB
        ]);
 
        $user = new User();
        $user->name = $request->name;
        $user->user_key = $request->password;
        $user->email = $request->email;
        $user->month_target = $request->month_target;
        $user->role = '3';
        $user->password = Hash::make($request->password);
        $user->mobile = $request->mobile;
        $user->country = $request->country_id;
        $user->state = $request->state_id;
        $user->city = $request->city_id;
        // Handle image upload
        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $filename = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('admin/uploads/salesman'), $filename);
            $user->profile_image = 'public/admin/uploads/salesman/' . $filename;
        }
        $user->save();
        return redirect()->route('salesman')->with('success', 'Salesman created successfully!');
    }


    public function getSalesmanData()
    {
        // Only users with role = 3 (salesman)
        $salesmen = User::where('role', 3)->get();

        return DataTables::of($salesmen)
            ->addColumn('profile_image', function ($row) {
                $img = $row->profile_image 
                    ? asset('/' . $row->profile_image) 
                    : asset('public/admin/images/placeholder.jpg');
                return '<img src="' . $img . '" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">';
            })
            ->addColumn('location', function ($row) {
                return $row->city . ', ' . $row->state . ', ' . $row->country;
            })
            ->addColumn('action', function ($row) {
                $editUrl = route('salesman.edit', $row->id);
                return '
                    <a href="' . $editUrl . '" class="btn btn-outline-primary btn-sm">
                        <i class="icofont-edit"></i>
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-sm delete_salesman" data-id="' . $row->id . '">
                        <i class="icofont-ui-delete"></i>
                    </button>
                ';
            })
            ->rawColumns(['profile_image', 'action'])
            ->make(true);
    }
    public function editSalesman($id)
    {
        $salesman = User::findOrFail($id);
        $countries = Country::all();
        $states = State::where('country_id', $salesman->country)->get();
        // return $states;
        $cities = City::where('state_id', $salesman->state)->get();
        return view('admin.salesman.edit', compact('salesman', 'countries', 'states', 'cities'));
    }

    public function DestoryProduct($id){
        $salesman = User::find($id);
        if(empty($salesman)){
            return response()->json([
                'result' => false,
                "message" => "Product Not Found."
            ]);
        }
        $salesman->delete();
        return response()->json([
            'result' => true,
            'message' => "Data Deleted."
        ]);
    }

    public function updateSalesman(Request $request, $id)
    {
        
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,' . $id,
            'mobile' => 'required|regex:/^[0-9]{10,15}$/|unique:users,mobile,' . $id,

            'month_target' => 'required|numeric|min:0',

            'country'  => 'required|exists:countries,id',
            'state_id'    => 'required|exists:states,id',
            'city_id'     => 'required|exists:cities,id',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
        $salesman = User::findOrFail($id);

        $salesman->name = $request->name;
        $salesman->email = $request->email;
        $salesman->mobile = $request->mobile;
        $salesman->month_target = $request->month_target;
        $salesman->country = $request->country;
        $salesman->state = $request->state_id;
        $salesman->city = $request->city_id;

        // If profile image is uploaded
        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $imageNames = uniqid() . '.' . $image->getClientOriginalExtension();
            $imageName = 'public/admin/uploads/salesman/' . $imageNames;
            $image->move(public_path('admin/uploads/salesman'), $imageName);

            // Optional: Delete old image
            if ($salesman->profile_image && file_exists(public_path('admin/uploads/salesman/' . $salesman->profile_image))) {
                unlink(public_path('admin/uploads/salesman/' . $salesman->profile_image));
            }

            $salesman->profile_image = $imageName;
        }

        $salesman->save();
        return redirect()->route('salesman')->with('success', 'Salesman created successfully!');
    }


    // In LocationController.php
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
