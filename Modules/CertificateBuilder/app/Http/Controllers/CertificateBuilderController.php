<?php

namespace Modules\CertificateBuilder\App\Http\Controllers;

use Modules\CertificateBuilder\App\Models\CertificateBuilder;
use Modules\CertificateBuilder\App\Models\CertificateBuilderItem;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class CertificateBuilderController extends Controller
{
    public function index()
    {
        $templates = CertificateBuilder::withCount('courses')->get();
        return view('admin.certificate-builder.index', compact('templates'));
    }

    public function create()
    {
        return $this->edit(new CertificateBuilder());
    }

    public function edit(CertificateBuilder $template)
    {
        $template->load('items', 'courses');
        $courses = Course::all();
        return view('admin.certificate-builder.editor', compact('template', 'courses'));
    }

    public function saveLayout(Request $request, ?CertificateBuilder $template = null)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'courses' => 'nullable|array',
            'courses.*' => 'exists:courses,id',
            'elements' => 'nullable|array',
            'elements.*.element_id' => 'required|string',
            'elements.*.element_type' => 'required|in:text,image',
            'elements.*.x_position' => 'required|numeric',
            'elements.*.y_position' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        if (!$template || !$template->exists) {
            $template = new CertificateBuilder();
        }

        $template->title = $request->input('title');
        $template->save();

        // Sync courses
        // First dissociate all courses that were previously linked
        Course::where('certificate_builder_id', $template->id)->update(['certificate_builder_id' => null]);
        // Associate new courses
        if ($request->has('courses') && is_array($request->courses)) {
            Course::whereIn('id', $request->courses)->update(['certificate_builder_id' => $template->id]);
        }

        // Save Elements
        $incomingElementIds = [];
        $elements = $request->input('elements', []);

        foreach ($elements as $elementData) {
            $incomingElementIds[] = $elementData['element_id'];
            
            CertificateBuilderItem::updateOrCreate(
                [
                    'certificate_builder_id' => $template->id,
                    'element_id' => $elementData['element_id'],
                ],
                [
                    'element_type' => $elementData['element_type'],
                    'text_content' => $elementData['text_content'] ?? null,
                    'image_path' => $elementData['image_path'] ?? null,
                    'font_family' => $elementData['font_family'] ?? null,
                    'font_size' => $elementData['font_size'] ?? 16,
                    'font_style' => $elementData['font_style'] ?? 'normal',
                    'font_weight' => $elementData['font_weight'] ?? 'normal',
                    'color' => $elementData['color'] ?? '#000000',
                    'text_align' => $elementData['text_align'] ?? 'left',
                    'x_position' => $elementData['x_position'] ?? 0,
                    'y_position' => $elementData['y_position'] ?? 0,
                    'width' => $elementData['width'] ?? null,
                    'height' => $elementData['height'] ?? null,
                    'rotation' => $elementData['rotation'] ?? 0,
                    'z_index' => $elementData['z_index'] ?? 0,
                    'text_decoration' => $elementData['text_decoration'] ?? 'none',
                    'is_locked' => $elementData['is_locked'] ?? false,
                ]
            );
        }

        // Delete removed elements
        CertificateBuilderItem::where('certificate_builder_id', $template->id)
            ->whereNotIn('element_id', $incomingElementIds)
            ->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Template saved successfully',
            'template_id' => $template->id
        ]);
    }

    public function uploadBackground(Request $request, CertificateBuilder $template)
    {
        $request->validate([
            'background' => 'required|image|mimes:jpeg,png,jpg,svg,webp|max:10240',
        ]);

        if ($request->hasFile('background')) {
            $file = $request->file('background');
            $path = $file->store('uploads/website-images', 'public');
            
            // Delete old background if it's not the default
            if ($template->background && $template->background !== 'uploads/website-images/certificate.png') {
                Storage::disk('public')->delete($template->background);
            }

            $template->background = $path;
            $template->save();

            return response()->json([
                'status' => 'success',
                'url' => Storage::disk('public')->url($path),
                'path' => $path
            ]);
        }

        return response()->json(['status' => 'error', 'message' => 'No file uploaded'], 400);
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,svg,webp|max:10240',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('uploads/certificate-assets', 'public');
            
            return response()->json([
                'status' => 'success',
                'url' => Storage::disk('public')->url($path),
                'path' => $path
            ]);
        }

        return response()->json(['status' => 'error', 'message' => 'No file uploaded'], 400);
    }

    public function preview($id)
    {
        $template = CertificateBuilder::with('items')->findOrFail($id);
        
        $mockData = [
            '[student_name]' => 'Jane Doe',
            '[student_email]' => 'janedoe@example.com',
            '[course]' => 'Introduction to Modern Design',
            '[certificate_number]' => 'CERT-E8C9D3A1',
            '[date]' => now()->format('F j, Y'),
            '[platform_name]' => 'Your Academy',
            '[course_duration]' => '12 hours',
            '[instructor_name]' => 'John Smith'
        ];

        return view('certificatebuilder::preview', compact('template', 'mockData'));
    }
}
