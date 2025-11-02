<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\Banner; 
class VersionController extends Controller
{
    public function appVersion(Request $request)
    {
        $app_version = '1.0.0'; 

        return response()->json([
            'result'     => 'success',
            'message'    => 'App version retrieved successfully',
            'app_version' => $app_version,
        ]);
    }
}
