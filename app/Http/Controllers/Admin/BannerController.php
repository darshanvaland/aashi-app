<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Str;
use DataTables;
class BannerController extends Controller
{
    public function banners()
    {
        return view('admin.banners.index');
    }

    public function storeBanners(Request $request)
    {
        // Logic to store banners
        $validatedData = $request->validate([
            'banner_title' => 'required|string|max:255',
            'banner_sub_title' => 'nullable|string|max:255',
            'banner_status' => 'required|in:Active,In-Active',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'banner_button_text' => 'nullable|string|max:255',
            'banner_offer_text' => 'nullable|string|max:255',
        ]);

        $banner = new Banner();
        $banner->banner_title = $validatedData['banner_title'];
        $banner->banner_subtitle = $validatedData['banner_sub_title'];
        $banner->banner_status = $validatedData['banner_status']; 

        if ($request->hasFile('banner_image')) {
            $image = $request->file('banner_image');
            $imageName = Str::uuid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('admin/banner'), $imageName);
            $image_url = 'public/admin/banner/'.$imageName;
        }
        $banner->banner_image = $image_url ?? null;
        $banner->banner_button_text = $validatedData['banner_button_text'];
        $banner->banner_offer_text = $validatedData['banner_offer_text'];
        $banner->save();

        return response()->json([
            'result' => true,
            'message' => 'Banner created successfully',
        ]);
    }
    public function getBannersData(Request $request)
    {
        $banner_data = Banner::all();
        return DataTables::of($banner_data)
            ->addColumn('action', function ($row) {
                return '
                    <button type="button" class="btn btn-outline-secondary edit_banners" data-id="' . $row->id . '"><i class="icofont-edit text-success"></i></button>
                    <button type="button" class="btn btn-outline-secondary delete_banners" data-id="' . $row->id . '"><i class="icofont-ui-delete text-danger"></i></button>
                ';
            })
            ->rawColumns(['action']) // allow HTML rendering
            ->make(true);
    }

    public function editBanners($id)
    {
        $banner = Banner::findOrFail($id);
        if (!$banner) {
            return response()->json([
                'result' => false,
                'message' => 'Banner not found',
            ], 404);
        }
        return response()->json([
            'result' => true,
            'data' => $banner,
        ]);
    }

    public function updateBanners(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);
        if (!$banner) {
            return response()->json([
                'result' => false,
                'message' => 'Banner not found',
            ], 404);
        }

        $validatedData = $request->validate([
            'banner_title' => 'required|string|max:255',
            'banner_sub_title' => 'nullable|string|max:255',
            'banner_status' => 'required|in:Active,In-Active',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'banner_button_text' => 'nullable|string|max:255',
            'banner_offer_text' => 'nullable|string|max:255',
        ]);

        $banner->banner_title = $validatedData['banner_title'];
        $banner->banner_subtitle = $validatedData['banner_sub_title'];
        $banner->banner_status = $validatedData['banner_status'];

        if ($request->hasFile('banner_image')) {
            $image = $request->file('banner_image');
            $imageName = Str::uuid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('admin/banner'), $imageName);
            $image_url = 'public/admin/banner/'.$imageName;
            $banner->banner_image = $image_url;
        }

        $banner->banner_button_text = $validatedData['banner_button_text'];
        $banner->banner_offer_text = $validatedData['banner_offer_text'];
        $banner->save();

        return response()->json([
            'result' => true,
            'message' => 'Banner updated successfully',
        ]);
    }

    public function destroyBanners($id)
    {
        $banner = Banner::findOrFail($id);
        if (!$banner) {
            return response()->json([
                'result' => false,
                'message' => 'Banner not found',
            ], 404);
        }
        $banner->delete();
        return response()->json([
            'result' => true,
            'message' => 'Banner deleted successfully',
        ]);
    }
}
