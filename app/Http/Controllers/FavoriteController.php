<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(
        Request $request,
        Property $property
    ): RedirectResponse {

        $favorite = Favorite::where(
                'user_id',
                $request->user()->id
            )
            ->where(
                'property_id',
                $property->id
            )
            ->first();


        if ($favorite) {

            $favorite->delete();

            return back()->with(
                'success',
                'Property removed from your favorites.'
            );
        }


        Favorite::create([
            'user_id' => $request->user()->id,
            'property_id' => $property->id,
        ]);


        return back()->with(
            'success',
            'Property saved to your favorites.'
        );
    }
}