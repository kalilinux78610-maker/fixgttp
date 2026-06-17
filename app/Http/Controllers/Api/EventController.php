<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        try {
            $perPage = min((int) $request->get('per_page', 20), 100);

            $query = Event::orderBy('created_at', 'desc');

            if ($request->has('year')) {
                $query->whereYear('created_at', $request->year);
            }

            $events = $query->paginate($perPage);

            $transformedItems = collect($events->items())->map(function ($event) {
                if ($event->image && is_array($event->image)) {
                    $event->image = array_map(function ($img) {
                        return Storage::disk('public')->url($img);
                    }, $event->image);
                }
                return $event;
            });

            return response()->json([
                'status'  => true,
                'message' => 'Events list fetched successfully.',
                'data'    => $transformedItems,
                'meta'    => [
                    'current_page' => $events->currentPage(),
                    'last_page'    => $events->lastPage(),
                    'per_page'     => $events->perPage(),
                    'total'        => $events->total(),
                ],
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Event index failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $event = Event::find($id);

            if (!$event) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Event not found'
                ], 404);
            }

            if ($event->image && is_array($event->image)) {
                $event->image = array_map(function ($img) {
                    return Storage::disk('public')->url($img);
                }, $event->image);
            }

            return response()->json([
                'status'  => true,
                'message' => 'Event details fetched successfully.',
                'data'    => $event
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Event show failed', ['error' => $e->getMessage()]);
            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong. Please try again.',
            ], 500);
        }
    }
}
