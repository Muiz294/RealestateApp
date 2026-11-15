<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(
        Request $request,
        Property $property
    ) {

        $validated = $request->validate([

            'phone' =>
                'nullable|string|max:30',

            'message' => [
                'required',
                'string',
                'min:10',
                'max:2000',
            ],
        ]);


        Inquiry::create([

            'property_id' => $property->id,

            'user_id' => auth()->id(),

            'phone' =>
                $validated['phone'] ?? null,

            'message' =>
                $validated['message'],

            'status' => 'new',
        ]);


        return redirect()
            ->route(
                'properties.show',
                $property
            )
            ->with(
                'success',
                'Your inquiry has been sent successfully.'
            );
    }
}