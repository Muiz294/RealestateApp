<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'agent') {
            return $this->agentDashboard($user);
        }

        if ($user->role === 'developer') {
            return $this->developerDashboard($user);
        }

        return $this->buyerDashboard($user);
    }

    private function buyerDashboard($user)
    {
        $favorites = $user->favorites()
            ->with('property')
            ->latest()
            ->get();

        $inquiries = $user->inquiries()
            ->with('property')
            ->latest()
            ->get();

        $favoriteCount = $favorites->count();

        $inquiryCount = $inquiries->count();

        return view('dashboard.buyer', compact(
            'user',
            'favorites',
            'inquiries',
            'favoriteCount',
            'inquiryCount'
        ));
    }

    private function agentDashboard($user)
    {
        $properties = $user->properties()
            ->latest()
            ->get();

        $propertyCount = $properties->count();

        $inquiries = $user->inquiries()
            ->with('property')
            ->latest()
            ->get();

        $inquiryCount = $inquiries->count();

        $activeProperties = $properties
            ->where('status', 'sale')
            ->count();

        return view('dashboard.agent', compact(
            'user',
            'properties',
            'propertyCount',
            'inquiries',
            'inquiryCount',
            'activeProperties'
        ));
    }

    private function developerDashboard($user)
    {
        $properties = $user->properties()
            ->latest()
            ->get();

        $propertyCount = $properties->count();

        $inquiries = $user->inquiries()
            ->with('property')
            ->latest()
            ->get();

        $inquiryCount = $inquiries->count();

        return view('dashboard.developer', compact(
            'user',
            'properties',
            'propertyCount',
            'inquiries',
            'inquiryCount'
        ));
    }
}