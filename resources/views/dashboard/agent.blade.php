<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Agent Dashboard | ComfortHome Enterprise</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: #f5f8f7;
            color: #0f172a;
            overflow-x: hidden;
        }

        .serif {
            font-family: 'Playfair Display', serif;
        }

        /* BACKGROUND */

        .page-background {
            position: fixed;
            inset: 0;
            z-index: -10;
            overflow: hidden;
            background:
                radial-gradient(circle at 0% 0%, rgba(16,185,129,.12), transparent 28%),
                radial-gradient(circle at 100% 20%, rgba(20,184,166,.08), transparent 30%),
                #f7faf9;
        }

        .grid-pattern {
            position: absolute;
            inset: 0;
            opacity: .25;
            background-image:
                linear-gradient(rgba(15,23,42,.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(15,23,42,.035) 1px, transparent 1px);
            background-size: 55px 55px;
            mask-image: linear-gradient(to bottom, black, transparent 75%);
        }

        .orb {
            position: absolute;
            border-radius: 9999px;
            filter: blur(80px);
            animation: floating 12s ease-in-out infinite;
        }

        .orb-one {
            width: 320px;
            height: 320px;
            left: -140px;
            top: 120px;
            background: rgba(16,185,129,.10);
        }

        .orb-two {
            width: 420px;
            height: 420px;
            right: -180px;
            top: 400px;
            background: rgba(20,184,166,.08);
            animation-delay: 2s;
        }

        .orb-three {
            width: 260px;
            height: 260px;
            left: 45%;
            bottom: 0;
            background: rgba(59,130,246,.05);
            animation-delay: 4s;
        }

        @keyframes floating {
            0%, 100% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(25px, -30px);
            }
        }

        /* NAVBAR */

        .premium-nav {
            background: rgba(255,255,255,.78);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
        }

        .nav-shadow {
            box-shadow:
                0 1px 0 rgba(15,23,42,.05),
                0 15px 40px rgba(15,23,42,.035);
        }

        /* LOGO */

        .logo-icon {
            animation: logoFloat 4s ease-in-out infinite;
        }

        @keyframes logoFloat {
            0%, 100% {
                transform: translateY(0) rotate(0);
            }

            50% {
                transform: translateY(-4px) rotate(2deg);
            }
        }

        /* HERO */

        .hero-section {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 85% 15%, rgba(16,185,129,.25), transparent 30%),
                radial-gradient(circle at 15% 90%, rgba(20,184,166,.12), transparent 35%),
                linear-gradient(135deg, #06110e 0%, #0b1915 55%, #07120f 100%);
        }

        .hero-section::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(120deg, transparent 20%, rgba(255,255,255,.035) 50%, transparent 80%);
            animation: heroShine 7s ease-in-out infinite;
        }

        @keyframes heroShine {
            0%, 100% {
                transform: translateX(-20%);
            }

            50% {
                transform: translateX(20%);
            }
        }

        .hero-glow {
            position: absolute;
            width: 350px;
            height: 350px;
            right: -120px;
            top: -150px;
            border-radius: 50%;
            background: rgba(16,185,129,.12);
            filter: blur(50px);
        }

        /* PROFILE CARD */

        .profile-card {
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.10);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
        }

        /* STAT CARDS */

        .stat-card {
            position: relative;
            overflow: hidden;
            transition:
                transform .35s ease,
                box-shadow .35s ease,
                border-color .35s ease;
        }

        .stat-card::before {
            content: "";
            position: absolute;
            width: 120px;
            height: 120px;
            right: -50px;
            top: -50px;
            border-radius: 50%;
            background: rgba(16,185,129,.07);
            transition: transform .5s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 70px rgba(15,23,42,.10);
            border-color: rgba(16,185,129,.25);
        }

        .stat-card:hover::before {
            transform: scale(2);
        }

        /* PROPERTY CARDS */

        .property-card {
            position: relative;
            transition:
                transform .45s cubic-bezier(.2,.8,.2,1),
                box-shadow .45s ease,
                border-color .45s ease;
        }

        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 35px 80px rgba(15,23,42,.13);
            border-color: rgba(16,185,129,.22);
        }

        .property-image {
            transition: transform .8s cubic-bezier(.2,.8,.2,1);
        }

        .property-card:hover .property-image {
            transform: scale(1.08);
        }

        .image-overlay {
            background: linear-gradient(to top, rgba(0,0,0,.58), rgba(0,0,0,.04) 70%);
        }

        /* BUTTONS */

        .premium-button {
            transition:
                transform .3s ease,
                box-shadow .3s ease,
                background .3s ease;
        }

        .premium-button:hover {
            transform: translateY(-3px);
        }

        .premium-button:active {
            transform: translateY(0);
        }

        .green-button:hover {
            box-shadow: 0 15px 35px rgba(16,185,129,.25);
        }

        /* QUICK ACTION */

        .quick-action {
            overflow: hidden;
            position: relative;
            background:
                radial-gradient(circle at 90% 10%, rgba(255,255,255,.28), transparent 30%),
                linear-gradient(135deg, #10b981, #0d9488);
        }

        .quick-action::after {
            content: "+";
            position: absolute;
            right: -15px;
            bottom: -50px;
            font-size: 170px;
            line-height: 1;
            font-weight: 900;
            color: rgba(255,255,255,.08);
            transition: transform .5s ease;
        }

        .quick-action:hover::after {
            transform: rotate(15deg) scale(1.1);
        }

        /* EMPTY STATE */

        .empty-icon {
            animation: emptyFloat 4s ease-in-out infinite;
        }

        @keyframes emptyFloat {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        /* MOBILE MENU */

        #mobileMenu {
            transition: opacity .3s ease, transform .3s ease;
        }

        /* SCROLLBAR */

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 999px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #10b981;
        }

        /* IMAGE FALLBACK */

        .image-fallback {
            background:
                radial-gradient(circle at 20% 20%, rgba(16,185,129,.15), transparent 35%),
                linear-gradient(135deg, #ecfdf5, #d1fae5);
        }

        /* RESPONSIVE */

        @media (max-width: 640px) {
            .hero-section {
                border-radius: 1.5rem;
            }

            .property-card {
                border-radius: 1.4rem;
            }
        }
    </style>
</head>

<body>

{{-- BACKGROUND --}}

<div class="page-background">
    <div class="grid-pattern"></div>
    <div class="orb orb-one"></div>
    <div class="orb orb-two"></div>
    <div class="orb orb-three"></div>
</div>

{{-- NAVBAR --}}

<nav class="premium-nav nav-shadow sticky top-0 z-50 border-b border-slate-200/70">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="flex h-[76px] items-center justify-between">

            {{-- LOGO --}}

            <a href="{{ route('dashboard') }}" class="group flex items-center gap-3">

                <div class="logo-icon flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-700 text-xl text-white shadow-lg shadow-emerald-200/70">
                    🏠
                </div>

                <div>
                    <h1 class="serif text-lg font-bold leading-none text-slate-950 sm:text-xl">
                        ComfortHome
                    </h1>

                    <p class="mt-1 text-[8px] font-black uppercase tracking-[.32em] text-emerald-600">
                        Enterprise
                    </p>
                </div>

            </a>

            {{-- DESKTOP NAV --}}

            <div class="hidden items-center gap-1 md:flex">

                <a href="{{ route('dashboard') }}" class="rounded-xl bg-emerald-50 px-4 py-2.5 text-sm font-black text-emerald-700">
                    Dashboard
                </a>

                <a href="{{ route('properties.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700">
                    Properties
                </a>

                <a href="{{ route('profile.edit') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700">
                    Profile
                </a>

                <div class="mx-3 h-7 w-px bg-slate-200"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                        Logout
                    </button>
                </form>

            </div>

            {{-- MOBILE BUTTON --}}

            <button id="mobileButton" type="button" class="flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white shadow-sm md:hidden">

                <svg id="menuIcon" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

            </button>

        </div>

        {{-- MOBILE MENU --}}

        <div id="mobileMenu" class="hidden border-t border-slate-200 py-4 md:hidden">

            <div class="space-y-2">

                <a href="{{ route('dashboard') }}" class="block rounded-xl bg-emerald-50 px-4 py-3 font-bold text-emerald-700">
                    Dashboard
                </a>

                <a href="{{ route('properties.index') }}" class="block rounded-xl px-4 py-3 font-semibold text-slate-700 transition hover:bg-slate-50">
                    Properties
                </a>

                <a href="{{ route('profile.edit') }}" class="block rounded-xl px-4 py-3 font-semibold text-slate-700 transition hover:bg-slate-50">
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="w-full rounded-xl px-4 py-3 text-left font-semibold text-red-600 transition hover:bg-red-50">
                        Logout
                    </button>
                </form>

            </div>

        </div>

    </div>

</nav>

{{-- MAIN --}}

<main class="mx-auto max-w-7xl px-4 py-7 sm:px-6 sm:py-9 lg:px-8 lg:py-12">

    {{-- HERO --}}
    <section class="hero-section mb-8 rounded-[2rem] px-6 py-9 shadow-2xl sm:px-10 sm:py-12 lg:px-14 lg:py-14" data-aos="fade-up">

        <div class="hero-glow"></div>

        <div class="absolute bottom-0 left-1/2 h-48 w-48 -translate-x-1/2 rounded-full bg-emerald-400/5 blur-3xl"></div>

        <div class="relative flex flex-col gap-10 lg:flex-row lg:items-center lg:justify-between">

            {{-- HERO CONTENT --}}

            <div class="max-w-3xl">

                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-4 py-2 text-[10px] font-black uppercase tracking-[.16em] text-emerald-300">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                    Agent Workspace
                </div>

                <h2 class="serif text-4xl font-bold leading-[1.08] text-white sm:text-5xl lg:text-6xl">
                    Welcome back,

                    <span class="block bg-gradient-to-r from-emerald-300 to-teal-300 bg-clip-text text-transparent">

                        {{ auth()->user()->name }}

                        <span class="ml-2 inline-flex h-6 w-6 translate-y-[-2px] items-center justify-center rounded-full border border-emerald-300/30 bg-emerald-400/15 align-middle text-[11px] font-black text-emerald-300" title="ComfortHome account">
                            ✓
                        </span>

                    </span>
                </h2>

                <p class="mt-5 max-w-2xl text-sm leading-7 text-slate-300 sm:text-base">
                    Your real estate command center.
                    Manage your listings, monitor your portfolio,
                    and connect with prospective buyers — all from one place.
                </p>

                {{-- HERO ACTIONS --}}

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">

                    @if(in_array(auth()->user()->role, ['agent', 'developer']))

                        <a href="{{ route('properties.create') }}" class="premium-button green-button inline-flex items-center justify-center gap-3 rounded-xl bg-emerald-400 px-6 py-3.5 text-sm font-black text-slate-950">

                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-slate-950/10 text-lg">
                                +
                            </span>

                            Add Property
                        </a>

                    @endif

                    <a href="{{ route('properties.index') }}" class="premium-button inline-flex items-center justify-center gap-3 rounded-xl border border-white/10 bg-white/10 px-6 py-3.5 text-sm font-bold text-white backdrop-blur-xl transition hover:bg-white/15">
                        Explore Properties

                        <span class="text-lg text-emerald-300">
                            →
                        </span>
                    </a>

                </div>

            </div>

            {{-- PROFILE CARD --}}

            <div class="profile-card hidden rounded-[1.7rem] p-5 shadow-2xl lg:block" data-aos="zoom-in" data-aos-delay="200">

                <div class="flex items-center gap-4">

                    <div class="h-16 w-16 shrink-0 overflow-hidden rounded-2xl border-2 border-emerald-300/40 bg-gradient-to-br from-emerald-300 to-teal-600 shadow-lg">

                        @if(auth()->user()->profile_photo)
                            <img
                                src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                                alt="{{ auth()->user()->name }}"
                                class="h-full w-full object-cover"
                            >
                        @else
                            <div class="flex h-full w-full items-center justify-center text-2xl font-black text-slate-950">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif

                    </div>

                    <div>

                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Account
                        </p>

                        <p class="mt-1 flex items-center gap-2 font-bold text-white">
                            {{ auth()->user()->name }}

                            <span class="inline-flex h-5 w-5 items-center justify-center rounded-full border border-emerald-300/30 bg-emerald-400/15 text-[10px] font-black text-emerald-300" title="ComfortHome account">
                                ✓
                            </span>
                        </p>

                        <div class="mt-2 inline-flex rounded-full bg-emerald-400/10 px-2.5 py-1 text-[10px] font-black capitalize text-emerald-300">
                            {{ auth()->user()->role ?? 'user' }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    {{-- SUCCESS MESSAGE --}}

    @if(session('success'))

        <div class="mb-8 flex items-center gap-4 rounded-2xl border border-emerald-200 bg-white p-4 shadow-sm" data-aos="fade-down">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 font-black text-emerald-600">
                ✓
            </div>

            <div>
                <p class="text-xs font-black uppercase tracking-wider text-emerald-600">
                    Success
                </p>

                <p class="mt-1 text-sm font-semibold text-slate-700">
                    {{ session('success') }}
                </p>
            </div>

        </div>

    @endif

    {{-- STATISTICS --}}

    <section class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

        {{-- MY PROPERTIES --}}

        <div class="stat-card rounded-[1.7rem] border border-slate-200/80 bg-white p-6 shadow-sm" data-aos="fade-up" data-aos-delay="50">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-xs font-black uppercase tracking-wider text-slate-400">
                        My Properties
                    </p>

                    <p class="mt-3 text-4xl font-black tracking-tight text-slate-950">
                        {{ $properties->count() }}
                    </p>

                    <div class="mt-3 flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-100 text-[10px] text-emerald-600">
                            ↑
                        </span>

                        <span class="text-xs font-bold text-emerald-600">
                            Active listings
                        </span>
                    </div>
                </div>

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-2xl shadow-inner">
                    🏠
                </div>

            </div>

        </div>

        {{-- INQUIRIES --}}

        <div class="stat-card rounded-[1.7rem] border border-slate-200/80 bg-white p-6 shadow-sm" data-aos="fade-up" data-aos-delay="100">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-xs font-black uppercase tracking-wider text-slate-400">
                        Buyer Inquiries
                    </p>

                    <p class="mt-3 text-4xl font-black tracking-tight text-slate-950">
                        {{ isset($inquiries) ? $inquiries->count() : 0 }}
                    </p>

                    <div class="mt-3 flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-blue-100 text-[10px] text-blue-600">
                            •
                        </span>

                        <span class="text-xs font-bold text-blue-600">
                            Buyer conversations
                        </span>
                    </div>
                </div>

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-2xl shadow-inner">
                    💬
                </div>

            </div>

        </div>

        {{-- QUICK ACTION --}}

        @if(in_array(auth()->user()->role, ['agent', 'developer']))

            <a href="{{ route('properties.create') }}" class="quick-action stat-card group rounded-[1.7rem] p-6 shadow-lg shadow-emerald-200/50" data-aos="fade-up" data-aos-delay="150">

                <div class="relative z-10">

                    <div class="flex items-start justify-between">

                        <div>
                            <p class="text-xs font-black uppercase tracking-wider text-emerald-950/70">
                                Quick action
                            </p>

                            <h3 class="mt-2 text-2xl font-black text-slate-950">
                                Add Property
                            </h3>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/20 text-2xl font-black text-slate-950 backdrop-blur">
                            +
                        </div>

                    </div>

                    <p class="mt-7 text-sm font-semibold text-emerald-950/70">
                        Publish a new listing and reach more buyers.
                    </p>

                </div>

            </a>

        @endif

    </section>
        {{-- BUYER INQUIRIES --}}

    <section class="mt-14">

        <div class="mb-8" data-aos="fade-up">

            <div class="flex items-center gap-3">
                <span class="h-1 w-10 rounded-full bg-emerald-500"></span>

                <p class="text-xs font-black uppercase tracking-[.22em] text-emerald-600">
                    Customer messages
                </p>
            </div>

            <h2 class="serif mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">
                Buyer Inquiries
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Messages from buyers interested in your properties.
            </p>

        </div>

        @forelse($inquiries as $inquiry)

            <article class="mb-5 rounded-[1.7rem] border border-slate-200/80 bg-white p-6 shadow-sm" data-aos="fade-up">

                <div class="flex flex-col justify-between gap-4 sm:flex-row">

                    <div>

                        <h3 class="text-lg font-black text-slate-950">
                            {{ $inquiry->property->title ?? 'Property unavailable' }}
                        </h3>

                        <p class="mt-2 text-sm text-slate-600">
                            From:
                            <span class="font-bold text-slate-800">
                                {{ $inquiry->user->name ?? 'Unknown buyer' }}
                            </span>
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Email: {{ $inquiry->user->email ?? 'Not available' }}
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Phone: {{ $inquiry->phone ?: 'Not provided' }}
                        </p>

                    </div>

                    <span class="h-fit rounded-full bg-blue-50 px-4 py-2 text-xs font-black capitalize text-blue-700">
                        {{ $inquiry->status ?? 'new' }}
                    </span>

                </div>

                <div class="mt-5 rounded-2xl bg-slate-50 p-5">

                    <p class="mb-2 text-[10px] font-black uppercase tracking-wider text-slate-400">
                        Buyer's message
                    </p>

                    <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                        {{ $inquiry->message }}
                    </p>

                </div>

                @if($inquiry->property)

                    <a
                        href="{{ route('properties.show', $inquiry->property) }}"
                        class="premium-button mt-5 inline-flex items-center justify-center rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white hover:bg-emerald-500 hover:text-slate-950"
                    >
                        View Property
                    </a>

                @endif

                <p class="mt-4 text-xs text-slate-400">
                    Received {{ $inquiry->created_at->diffForHumans() }}
                </p>

            </article>

        @empty

            <div class="rounded-[1.7rem] border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm">

                <div class="text-4xl">📭</div>

                <h3 class="mt-4 text-lg font-black text-slate-900">
                    No buyer inquiries yet
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    When buyers contact you about your properties, their messages will appear here.
                </p>

            </div>

        @endforelse

    </section>


    {{-- PROPERTY SECTION --}}

    <section class="mt-14">

        {{-- HEADER --}}

        <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between" data-aos="fade-up">

            <div>

                <div class="flex items-center gap-3">

                    <span class="h-1 w-10 rounded-full bg-emerald-500"></span>

                    <p class="text-xs font-black uppercase tracking-[.22em] text-emerald-600">
                        Your portfolio
                    </p>

                </div>

                <h2 class="serif mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">
                    My Properties
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Manage and monitor the properties in your portfolio.
                </p>

            </div>

            @if(in_array(auth()->user()->role, ['agent', 'developer']))

                <a
                    href="{{ route('properties.create') }}"
                    class="premium-button inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-lg hover:bg-emerald-500 hover:text-slate-950"
                >

                    <span>+</span>

                    Add Property

                </a>

            @endif

        </div>


        {{-- PROPERTY LIST --}}

        @if($properties->count() > 0)

            <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 xl:grid-cols-3">

                @foreach($properties as $property)

                    {{-- IMAGE FINDER --}}

                    @php

                        $displayImage = null;

                        if (!empty($property->featured_image)) {

                            $displayImage = $property->featured_image;

                        } elseif (
                            $property->images &&
                            $property->images->count() > 0
                        ) {

                            $displayImage = $property->images->first()->image;

                        }

                    @endphp


                    {{-- PROPERTY CARD --}}

                    <article
                        class="property-card overflow-hidden rounded-[1.7rem] border border-slate-200/80 bg-white shadow-sm"
                        data-aos="fade-up"
                        data-aos-delay="{{ ($loop->index % 3) * 100 }}"
                    >

                        {{-- IMAGE --}}

                        <div class="group relative h-72 overflow-hidden">

                            @if($displayImage)

                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::url($displayImage) }}"
                                    alt="{{ $property->title }}"
                                    class="property-image h-full w-full object-cover"
                                    loading="lazy"
                                    onerror="this.style.display='none'; this.parentElement.querySelector('.image-error').classList.remove('hidden');"
                                >

                                <div class="image-error image-fallback absolute inset-0 hidden flex-col items-center justify-center">

                                    <div class="text-5xl">
                                        🏡
                                    </div>

                                    <p class="mt-3 text-sm font-bold text-slate-500">
                                        Image unavailable
                                    </p>

                                </div>

                            @else

                                <div class="image-fallback flex h-full flex-col items-center justify-center">

                                    <div class="text-6xl">
                                        🏡
                                    </div>

                                    <p class="mt-4 text-sm font-bold text-slate-500">
                                        No image available
                                    </p>

                                </div>

                            @endif


                            {{-- OVERLAY --}}

                            <div class="image-overlay pointer-events-none absolute inset-0"></div>


                            {{-- STATUS --}}

                            <div class="absolute left-5 top-5">

                                <span class="rounded-full bg-white/95 px-4 py-2 text-[10px] font-black uppercase tracking-wider text-slate-900 shadow-xl backdrop-blur">
                                    {{ $property->status }}
                                </span>

                            </div>


                            {{-- IMAGE COUNT --}}

                            @php

                                $imageCount = $property->images
                                    ? $property->images->count()
                                    : 0;

                                if (
                                    !empty($property->featured_image) &&
                                    $imageCount === 0
                                ) {
                                    $imageCount = 1;
                                }

                            @endphp

                            @if($imageCount > 0)

                                <div class="absolute bottom-5 right-5 flex items-center gap-2 rounded-full bg-black/60 px-4 py-2 text-xs font-bold text-white shadow-lg backdrop-blur-xl">

                                    <span>📷</span>

                                    {{ $imageCount }}

                                </div>

                            @endif


                            {{-- PROPERTY TYPE --}}

                            <div class="absolute bottom-5 left-5">

                                <span class="rounded-full border border-white/20 bg-black/35 px-3 py-1.5 text-[9px] font-black uppercase tracking-wider text-white backdrop-blur-md">
                                    {{ $property->property_type }}
                                </span>

                            </div>

                        </div>


                        {{-- PROPERTY CONTENT --}}

                        <div class="p-6">

                            <h3 class="line-clamp-2 text-xl font-black leading-tight text-slate-950">
                                {{ $property->title }}
                            </h3>


                            {{-- LOCATION --}}

                            <div class="mt-4 flex items-start gap-2 text-sm text-slate-500">

                                <span class="mt-0.5">📍</span>

                                <span class="line-clamp-2 font-medium">

                                    {{ $property->location }}

                                    @if($property->city)
                                        , {{ $property->city }}
                                    @endif

                                </span>

                            </div>


                            {{-- PROPERTY DETAILS --}}

                            <div class="mt-5 flex flex-wrap gap-2 border-y border-slate-100 py-4">

                                @if($property->bedrooms !== null)

                                    <span class="rounded-lg bg-slate-50 px-3 py-2 text-[11px] font-bold text-slate-600">
                                        🛏 {{ $property->bedrooms }} Beds
                                    </span>

                                @endif

                                @if($property->bathrooms !== null)

                                    <span class="rounded-lg bg-slate-50 px-3 py-2 text-[11px] font-bold text-slate-600">
                                        🚿 {{ $property->bathrooms }} Baths
                                    </span>

                                @endif

                                @if($property->area !== null)

                                    <span class="rounded-lg bg-slate-50 px-3 py-2 text-[11px] font-bold text-slate-600">
                                        📐 {{ number_format($property->area) }}m²
                                    </span>

                                @endif

                            </div>


                            {{-- PRICE --}}

                            <div class="mt-5 flex items-end justify-between gap-4">

                                <div>

                                    <p class="text-2xl font-black tracking-tight text-slate-950">
                                        ₦{{ number_format($property->price) }}
                                    </p>

                                    <p class="mt-1 text-[11px] font-semibold text-slate-400">

                                        @if($property->status === 'rent')
                                            Rental property
                                        @else
                                            Property for sale
                                        @endif

                                    </p>

                                </div>

                                <div class="rounded-xl bg-emerald-50 px-3 py-2 text-[10px] font-black uppercase tracking-wider text-emerald-700">
                                    {{ ucfirst($property->status) }}
                                </div>

                            </div>


                            {{-- PROPERTY BUTTONS --}}

                            <div class="mt-6 grid grid-cols-2 gap-3">

                                <a
                                    href="{{ route('properties.show', $property) }}"
                                    class="premium-button flex items-center justify-center rounded-xl bg-slate-950 px-4 py-3.5 text-sm font-black text-white hover:bg-emerald-500 hover:text-slate-950"
                                >
                                    View Property
                                </a>

                                @if($property->user_id === auth()->id())

                                    <a
                                        href="{{ route('properties.edit', $property) }}"
                                        class="premium-button flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm font-black text-slate-800 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700"
                                    >
                                        Edit Property
                                    </a>

                                @endif

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

            {{-- PAGINATION --}}

            @if(method_exists($properties, 'links'))

                <div class="mt-10 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm" data-aos="fade-up">
                    {{ $properties->links() }}
                </div>

            @endif

        @else

            {{-- EMPTY STATE --}}

            <div class="rounded-[2rem] border border-dashed border-slate-300 bg-white px-6 py-20 text-center shadow-sm" data-aos="zoom-in">

                <div class="empty-icon mx-auto flex h-24 w-24 items-center justify-center rounded-[2rem] bg-gradient-to-br from-emerald-50 to-teal-50 text-5xl shadow-inner">
                    🏡
                </div>

                <div class="mx-auto mt-7 max-w-xl">

                    <p class="text-xs font-black uppercase tracking-[.2em] text-emerald-600">
                        Portfolio awaiting
                    </p>

                    <h3 class="serif mt-3 text-3xl font-bold text-slate-950">
                        No properties yet
                    </h3>

                    <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-slate-500">
                        Your property portfolio is currently empty.
                        Add your first listing and start showcasing
                        your properties to potential buyers.
                    </p>

                    @if(in_array(auth()->user()->role, ['agent', 'developer']))

                        <a
                            href="{{ route('properties.create') }}"
                            class="premium-button mt-7 inline-flex items-center gap-3 rounded-xl bg-emerald-500 px-7 py-3.5 text-sm font-black text-slate-950 shadow-lg shadow-emerald-200 hover:bg-emerald-400"
                        >

                            <span class="text-lg">+</span>

                            Add Your First Property

                        </a>

                    @endif

                </div>

            </div>

        @endif

    </section>
        {{-- FOOTER --}}

    <footer class="mt-16 border-t border-slate-200 py-8">

        <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">

            <div class="text-center sm:text-left">

                <p class="serif text-lg font-bold text-slate-900">
                    ComfortHome Enterprise
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Your home. Your future. Our commitment.
                </p>

            </div>

            <div class="text-center sm:text-right">

                <p class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                    Agent Portal
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    © {{ date('Y') }} ComfortHome Enterprise
                </p>

            </div>

        </div>

    </footer>

</main>


{{-- AOS ANIMATIONS --}}

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>

    document.addEventListener('DOMContentLoaded', function () {

        /* AOS */

        AOS.init({
            duration: 850,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50
        });


        /* MOBILE MENU */

        const button = document.getElementById('mobileButton');

        const menu = document.getElementById('mobileMenu');

        if (button && menu) {

            button.addEventListener('click', function () {

                menu.classList.toggle('hidden');

            });

        }

    });

</script>

</body>
</html>