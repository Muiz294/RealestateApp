<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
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

    /**
     * BUYER DASHBOARD
     */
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

    /**
     * AGENT DASHBOARD
     */
    private function agentDashboard($user)
    {
        $properties = $user->properties()
            ->latest()
            ->get();

        $propertyCount = $properties->count();

        // Get inquiries sent by buyers about this agent's properties
        $inquiries = Inquiry::whereHas('property', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->with(['property', 'user'])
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

    /**
     * DEVELOPER DASHBOARD
     */
    private function developerDashboard($user)
    {
        $properties = $user->properties()
            ->latest()
            ->get();

        $propertyCount = $properties->count();

        // Get inquiries sent by buyers about this developer's properties
        $inquiries = Inquiry::whereHas('property', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->with(['property', 'user'])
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