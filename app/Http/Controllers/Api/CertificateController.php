<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CertificateController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {

            $user = Auth::guard('api')->user();

            if (!$user) {
                return response()->json([
                    'error' => 'Unauthenticated.'
                ], 401);
            }

            if (!$user->school_id) {
                return response()->json([
                    'error' => 'User has no associated school.'
                ], 403);
            }

            $certificates = Certificate::where('school_id', $user->school_id)->get();

           
            return response()->json([
                'message' => $certificates->isEmpty()
                                ? 'No certificates found'
                                : 'Certificates fetched successfully',
                'total'   => $certificates->count(),
                'data'    => $certificates,   
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to load certificates',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}