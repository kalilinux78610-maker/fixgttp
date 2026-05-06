<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('created_at', 'desc')->get();
        
        $events->transform(function ($event) {
            if ($event->image && is_array($event->image)) {
                $event->image = array_map(function ($img) {
                    return asset('storage/' . $img);
                }, $event->image);
            }
            return $event;
        });

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    public function show($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found'
            ], 404);
        }

        if ($event->image && is_array($event->image)) {
            $event->image = array_map(function ($img) {
                return asset('storage/' . $img);
            }, $event->image);
        }

        return response()->json([
            'success' => true,
            'data' => $event
        ]);
    }
}
