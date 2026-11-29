
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile — ComfortHome Enterprise</title>

    <meta name="description" content="Manage your ComfortHome Enterprise profile.">

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- AOS --}}
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
        }

        .serif {
            font-family: 'Playfair Display', serif;
        }

        .page-bg {
            background:
                radial-gradient(circle at 5% 10%, rgba(16, 185, 129, .10), transparent 28%),
                radial-gradient(circle at 95% 25%, rgba(20, 184, 166, .10), transparent 30%),
                #f7faf9;
        }

        .floating {
            position: fixed;
            pointer-events: none;
            border-radius: 9999px;
            filter: blur(70px);
            z-index: -1;
            animation: float 10s ease-in-out infinite;
        }

        .float-one {
            width: 260px;
            height: 260px;
            top: 120px;
            left: -120px;
            background: rgba(16, 185, 129, .09);
        }

        .float-two {
            width: 320px;
            height: 320px;
            right: -140px;
            top: 400px;
            background: rgba(45, 212, 191, .09);
            animation-delay: 2s;
        }

        @keyframes float {
            0%, 100% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(25px, -25px);
            }
        }

        .navbar {
            background: rgba(255, 255, 255, .85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .premium-card {
            transition: transform .35s ease, box-shadow .35s ease;
        }

        .premium-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 60px rgba(15, 23, 42, .10);
        }

        .custom-input {
            transition: border-color .25s ease, box-shadow .25s ease, transform .25s ease;
        }

        .custom-input:focus {
            transform: translateY(-1px);
        }

        .logo-mark {
            animation: logoFloat 4s ease-in-out infinite;
        }

        @keyframes logoFloat {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-4px);
            }
        }

        .save-button {
            transition: all .3s ease;
        }

        .save-button:hover {
            transform: translateY(-2px);
        }
    </style>
</head>

<body class="page-bg min-h-screen text-slate-900">

    {{-- Background decorations --}}
    <div class="floating float-one"></div>
    <div class="floating float-two"></div>

    {{-- NAVBAR --}}
    <nav class="navbar sticky top-0 z-50 border-b border-slate-200/70">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-20 items-center justify-between">

                {{-- Logo --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="logo-mark flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 text-xl text-white shadow-lg shadow-emerald-200">
                        🏠
                    </div>

                    <div>
                        <h1 class="serif text-lg font-bold leading-none sm:text-xl">
                            ComfortHome
                        </h1>

                        <p class="mt-1 text-[9px] font-bold uppercase tracking-[.25em] text-emerald-600">
                            Enterprise
                        </p>
                    </div>
                </a>

                {{-- Desktop navigation --}}
                <div class="hidden items-center gap-2 md:flex">
                    <a href="{{ route('dashboard') }}"
                       class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700">
                        Dashboard
                    </a>

                    <a href="{{ route('properties.index') }}"
                       class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700">
                        Properties
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="rounded-xl bg-emerald-50 px-4 py-2.5 text-sm font-bold text-emerald-700">
                        Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="ml-2">
                        @csrf

                        <button type="submit"
                                class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                            Logout
                        </button>
                    </form>
                </div>

                {{-- Mobile back button --}}
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm md:hidden">
                    ← Back
                </a>

            </div>
        </div>
    </nav>

    {{-- MAIN --}}
    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">

        {{-- PAGE HEADER --}}
        <section class="mb-8" data-aos="fade-down">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

                <div>
                    <p class="text-xs font-black uppercase tracking-[.22em] text-emerald-600">
                        Account settings
                    </p>

                    <h2 class="serif mt-2 text-4xl font-bold tracking-tight text-slate-950 sm:text-5xl">
                        My Profile
                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                        Manage your personal information and contact details
                        for your ComfortHome Enterprise account.
                    </p>
                </div>

                {{-- Role badge --}}
                @php
                    $roleLabel = match($user->role ?? 'user') {
                        'agent' => 'Real Estate Agent',
                        'developer' => 'Property Developer',
                        default => 'Property Buyer',
                    };
                @endphp

                <div class="inline-flex w-fit items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-bold text-emerald-700">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                    {{ $roleLabel }}
                </div>
            </div>
        </section>

        {{-- SUCCESS MESSAGE --}}
        @if(session('status') === 'profile-updated')
            <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-700"
                 data-aos="fade-down">

                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-100">
                    ✓
                </div>

                <div>
                    <p class="font-bold">Profile updated successfully.</p>

                    <p class="mt-0.5 text-xs text-emerald-600">
                        Your account information has been saved.
                    </p>
                </div>
            </div>
        @endif

        {{-- PROFILE LAYOUT --}}
        <div class="grid gap-7 lg:grid-cols-[300px_1fr]">

            {{-- PROFILE CARD --}}
            <aside class="premium-card h-fit overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm"
                   data-aos="fade-right">

                {{-- Green header --}}
                <div class="relative h-32 overflow-hidden bg-gradient-to-br from-emerald-500 to-teal-700">
                    <div class="absolute -right-10 -top-16 h-44 w-44 rounded-full bg-white/10"></div>
                    <div class="absolute -bottom-20 -left-10 h-48 w-48 rounded-full bg-white/10"></div>
                </div>

                <div class="-mt-12 px-6 pb-6">

                    {{-- Avatar --}}
                    <div class="relative mb-5 flex h-24 w-24 items-center justify-center overflow-hidden rounded-3xl border-4 border-white bg-gradient-to-br from-slate-900 to-slate-700 text-3xl font-black text-white shadow-xl">

                        @if($user->profile_photo)
                            <img
                                src="{{ asset('storage/' . $user->profile_photo) }}"
                                alt="{{ $user->name }} profile photo"
                                class="h-full w-full object-cover"
                            >
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif

                    </div>

                    <h3 class="text-xl font-black text-slate-950">
                        {{ $user->name }}
                    </h3>

                    <p class="mt-1 break-all text-sm text-slate-500">
                        {{ $user->email }}
                    </p>

                    {{-- Account type --}}
                    <div class="mt-6 rounded-2xl bg-slate-50 p-4">
                        <p class="text-[10px] font-black uppercase tracking-[.18em] text-slate-400">
                            Account Type
                        </p>

                        <p class="mt-2 font-bold capitalize text-slate-800">
                            {{ $roleLabel }}
                        </p>
                    </div>

                    {{-- WhatsApp status --}}
                    <div class="mt-3 rounded-2xl bg-emerald-50 p-4">
                        <p class="text-[10px] font-black uppercase tracking-[.18em] text-emerald-600">
                            WhatsApp
                        </p>

                        @if($user->whatsapp_number)
                            <p class="mt-2 break-all font-bold text-emerald-800">
                                {{ $user->whatsapp_number }}
                            </p>

                            <p class="mt-1 text-xs text-emerald-600">
                                Available to property buyers
                            </p>
                        @else
                            <p class="mt-2 font-semibold text-slate-500">
                                Not added yet
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Add your number below.
                            </p>
                        @endif
                    </div>

                    {{-- Back dashboard --}}
                    <a href="{{ route('dashboard') }}"
                       class="mt-5 flex items-center justify-center rounded-xl border border-slate-200 px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        ← Back to Dashboard
                    </a>
                </div>
            </aside>

            {{-- EDIT PROFILE --}}
            <section class="premium-card overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm"
                     data-aos="fade-left">

                {{-- Section header --}}
                <div class="border-b border-slate-100 px-6 py-7 sm:px-8">
                    <div class="flex items-center gap-4">

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-xl">
                            👤
                        </div>

                        <div>
                            <h3 class="text-xl font-black text-slate-950">
                                Personal Information
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Keep your account information up to date.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- FORM --}}
                <form
                    method="POST"
                    action="{{ route('profile.update') }}"
                    enctype="multipart/form-data"
                    class="space-y-6 p-6 sm:p-8"
                >
                    @csrf
                    @method('PATCH')

                    {{-- AGENT PROFILE PHOTO --}}
                    @if(($user->role ?? '') === 'agent')
                        <div class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-5">

                            <label for="profile_photo"
                                   class="block text-sm font-bold text-slate-800">
                                Agent Profile Photo
                            </label>

                            <p class="mt-1 text-xs leading-5 text-slate-500">
                                Upload a clear photo so buyers can recognize you when viewing your properties.
                            </p>

                            <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-center">

                                {{-- Photo preview --}}
                                <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-2xl border-2 border-white bg-slate-200 text-2xl font-black text-slate-500 shadow-sm">

                                    <img
                                        id="profile-photo-preview"
                                        src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : '' }}"
                                        alt="Profile photo preview"
                                        class="{{ $user->profile_photo ? 'h-full w-full object-cover' : 'hidden' }}"
                                    >

                                    <span id="profile-photo-placeholder"
                                          class="{{ $user->profile_photo ? 'hidden' : '' }}">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </span>
                                </div>

                                {{-- Upload input --}}
                                <div class="flex-1">
                                    <input
                                        id="profile_photo"
                                        name="profile_photo"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-emerald-600 file:px-4 file:py-2.5 file:text-sm file:font-bold file:text-white hover:file:bg-emerald-700"
                                    >

                                    <p class="mt-2 text-xs text-slate-500">
                                        JPG, PNG or WEBP. Maximum file size: 2 MB.
                                    </p>

                                    @error('profile_photo')
                                        <p class="mt-2 text-xs font-semibold text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- NAME --}}
                    <div>
                        <label for="name" class="text-sm font-bold text-slate-700">
                            Full Name
                        </label>

                        <div class="relative mt-2">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                <svg class="h-5 w-5 text-slate-400"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>

                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name', $user->name) }}"
                                required
                                autocomplete="name"
                                class="custom-input block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3.5 pl-12 pr-4 text-sm font-medium text-slate-900 outline-none focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >
                        </div>

                        @error('name')
                            <p class="mt-2 text-xs font-semibold text-red-500">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div>
                        <label for="email" class="text-sm font-bold text-slate-700">
                            Email Address
                        </label>

                        <div class="relative mt-2">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                <svg class="h-5 w-5 text-slate-400"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email', $user->email) }}"
                                required
                                autocomplete="username"
                                class="custom-input block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3.5 pl-12 pr-4 text-sm font-medium text-slate-900 outline-none focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >
                        </div>

                        @error('email')
                            <p class="mt-2 text-xs font-semibold text-red-500">
                                {{ $message }}
                            </p>
                        @enderror

                        {{-- Email verification --}}
                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="mt-3 rounded-2xl border border-amber-200 bg-amber-50 p-4">
                                <div class="flex gap-3">

                                    <span class="text-lg">⚠️</span>

                                    <div>
                                        <p class="text-sm font-bold text-amber-800">
                                            Email not verified
                                        </p>

                                        <p class="mt-1 text-xs leading-5 text-amber-700">
                                            Please verify your email address to keep your account secure.
                                        </p>
                                    </div>
                                </div>

                                <form id="send-verification"
                                      method="POST"
                                      action="{{ route('verification.send') }}"
                                      class="mt-3">
                                    @csrf

                                    <button type="submit"
                                            class="text-xs font-bold text-amber-800 underline hover:text-amber-950">
                                        Resend verification email
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>

                    {{-- WHATSAPP --}}
                    <div>
                        <label for="whatsapp_number" class="text-sm font-bold text-slate-700">
                            WhatsApp Number
                        </label>

                        <div class="relative mt-2">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                <svg class="h-5 w-5 text-emerald-500"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M3 21l1.65-3.8A8.96 8.96 0 013 12a9 9 0 119 9 8.96 8.96 0 01-5.2-1.65L3 21z"/>
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M8 9c.2 2.3 1.7 4.5 4 5.5.8.3 1.5.5 2.2.1.4-.2.8-.8.9-1.2.1-.3 0-.5-.3-.7l-1.2-.6c-.3-.2-.5-.1-.7.2l-.5.6c-.2.2-.4.2-.7-.1-1.1-.5-1.9-1.2-2.5-2.2-.2-.3-.2-.5 0-.7l.4-.5c.2-.2.2-.4.1-.7l-.5-1.2c-.1-.3-.3-.4-.6-.4H8.4c-.3 0-.4.1-.4.4z"/>
                                </svg>
                            </div>

                            <input
                                id="whatsapp_number"
                                name="whatsapp_number"
                                type="tel"
                                value="{{ old('whatsapp_number', $user->whatsapp_number) }}"
                                placeholder="08012345678"
                                autocomplete="tel"
                                class="custom-input block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3.5 pl-12 pr-4 text-sm font-medium text-slate-900 outline-none focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                            >
                        </div>

                        @error('whatsapp_number')
                            <p class="mt-2 text-xs font-semibold text-red-500">
                                {{ $message }}
                            </p>
                        @enderror

                        <div class="mt-3 flex gap-3 rounded-2xl bg-emerald-50 p-4">
                            <span class="text-lg">💬</span>

                            <p class="text-xs leading-5 text-emerald-800">
                                Your WhatsApp number can be displayed to people
                                interested in your properties so they can contact you.
                            </p>
                        </div>
                    </div>

                    {{-- ROLE --}}
                    <div>
                        <label class="text-sm font-bold text-slate-700">
                            Account Type
                        </label>

                        <div class="mt-2 flex items-center gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-xl shadow-sm">
                                @if(($user->role ?? 'user') === 'agent')
                                    🏠
                                @elseif(($user->role ?? 'user') === 'developer')
                                    🏗️
                                @else
                                    👤
                                @endif
                            </div>

                            <div>
                                <p class="font-bold capitalize text-slate-900">
                                    {{ $roleLabel }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Your account type cannot be changed from this page.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- SAVE --}}
                    <div class="flex flex-col gap-4 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs leading-5 text-slate-400">
                            Changes will be saved securely to your account.
                        </p>

                        <button
                            type="submit"
                            class="save-button inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-600 px-7 py-3.5 text-sm font-black text-white shadow-lg shadow-emerald-200 hover:shadow-xl hover:shadow-emerald-300 sm:w-auto"
                        >
                            <svg class="h-5 w-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M5 13l4 4L19 7"/>
                            </svg>

                            Save Changes
                        </button>
                    </div>

                </form>
            </section>
        </div>

        {{-- ACCOUNT INFORMATION --}}
        <section class="mt-8 grid gap-6 md:grid-cols-2">

            {{-- Contact Card --}}
            <div class="premium-card rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-7"
                 data-aos="fade-up">

                <div class="flex items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-xl">
                        🏡
                    </div>

                    <div>
                        <h3 class="font-black text-slate-950">
                            Property Contact
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Your WhatsApp number helps prospective buyers
                            and renters contact you about your property listings.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Security Card --}}
            <div class="premium-card rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-7"
                 data-aos="fade-up"
                 data-aos-delay="100">

                <div class="flex items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-purple-50 text-xl">
                        🔐
                    </div>

                    <div>
                        <h3 class="font-black text-slate-950">
                            Account Security
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Keep your email and account information accurate
                            to help keep your ComfortHome account secure.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- FOOTER --}}
        <footer class="mt-14 border-t border-slate-200 py-8">
            <div class="flex flex-col items-center justify-between gap-3 text-center sm:flex-row sm:text-left">

                <div>
                    <p class="serif font-bold text-slate-900">
                        ComfortHome Enterprise
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Your home. Your future. Our commitment.
                    </p>
                </div>

                <p class="text-xs text-slate-400">
                    © {{ date('Y') }} ComfortHome Enterprise
                </p>
            </div>
        </footer>

    </main>

    {{-- AOS --}}
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Agent profile photo preview
            const photoInput = document.getElementById('profile_photo');
            const photoPreview = document.getElementById('profile-photo-preview');
            const photoPlaceholder = document.getElementById('profile-photo-placeholder');

            if (photoInput && photoPreview) {
                photoInput.addEventListener('change', function (event) {

                    const file = event.target.files[0];

                    if (file) {
                        photoPreview.src = URL.createObjectURL(file);
                        photoPreview.classList.remove('hidden');

                        if (photoPlaceholder) {
                            photoPlaceholder.classList.add('hidden');
                        }
                    }
                });
            }

            // Page animations
            AOS.init({
                duration: 800,
                easing: 'ease-out-cubic',
                once: true,
                offset: 60
            });

        });
    </script>

</body>
</html>
