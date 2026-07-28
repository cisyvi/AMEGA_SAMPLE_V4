<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'package' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'travel_date' => 'nullable|date',
            'guests' => 'nullable|integer|min:1|max:50',
            'notes' => 'nullable|string|max:2000',
        ]);

        // In a real application, you might save to database or send an email notification here.

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Registration successful! Our travel consultant will contact you shortly to confirm your booking for '.$validated['package'].'.',
            ]);
        }

        return redirect()->back()->with('success', 'Registration successful! Our travel consultant will contact you shortly for '.$validated['package'].'.');
    }
}
