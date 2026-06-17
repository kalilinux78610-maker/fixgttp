<?php

namespace Modules\CertificateBuilder\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\CertificateBuilder\App\Models\Certificate;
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

            // Fetch the default certificate template
            $template = Certificate::first();

            if (!$template) {
                return response()->json([
                    'message' => 'No certificate templates available in the system.',
                    'total'   => 0,
                    'data'    => [],   
                ], 200);
            }

            // Find all modules that provide a certificate
            $modules = \App\Models\Module::with('course')
                ->where(function ($query) {
                    $query->where('provide_participation_certificate', true)
                          ->orWhere('provide_completion_certificate', true);
                })->get();

            $earnedCertificates = [];

            foreach ($modules as $module) {
                if ($module->isCompletedByUser($user->id)) {
                    // Decide the sub title based on which toggle is on (optional, if you want dynamic sub title)
                    $certType = $module->provide_completion_certificate ? 'Completion Certificate' : 'Participation Certificate';
                    
                    // Replace placeholders
                    $title = str_replace('[student_name]', $user->name, $template->title);
                    $subTitle = str_replace('[course]', $module->course->title ?? 'the course', $template->sub_title);
                    
                    $description = str_replace(
                        ['[course]', '[student_name]'], 
                        [$module->course->title ?? 'the course', $user->name], 
                        $template->description
                    );

                    $earnedCertificates[] = [
                        'id' => $template->id . '-' . $module->id, // Fake unique ID
                        'background' => $template->background,
                        'signature' => $template->signature,
                        'title' => $title,
                        'sub_title' => $subTitle,
                        'description' => $description,
                        'course_id' => $module->course_id,
                        'module_id' => $module->id,
                        'certificate_type' => $certType,
                        'issued_at' => now()->toDateTimeString(),
                    ];
                }
            }

            return response()->json([
                'message' => count($earnedCertificates) === 0
                                ? 'No certificates earned yet.'
                                : 'Certificates fetched successfully',
                'total'   => count($earnedCertificates),
                'data'    => $earnedCertificates,   
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to load certificates',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
