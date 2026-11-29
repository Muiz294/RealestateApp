<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard — Haven</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },

                    animation: {
                        'fade-up': 'fadeUp .7s ease-out both',
                        'fade-in': 'fadeIn .6s ease-out both',
                        'slide-in': 'slideIn .6s ease-out both',
                        'float': 'float 4s ease-in-out infinite',
                        'pulse-soft': 'pulseSoft 2s ease-in-out infinite',
                    },
                 
                    keyframes: {
                        fadeUp: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateY(25px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateY(0)'
                            }
                        },

                        fadeIn: {
                            '0%': {
                                opacity: '0'
                            },
                            '100%': {
                                opacity: '1'
                            }
                        },

                        slideIn: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateX(-25px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateX(0)'
                            }
                        },

                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0)'
                            },
                            '50%': {
                                transform: 'translateY(-8px)'
                            }
                        },

                        pulseSoft: {
                            '0%, 100%': {
                                opacity: '.7'
                            },
                            '50%': {
                                opacity: '1'
                            }
                        }
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>

        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .sidebar-item {
            transition:
                transform .25s ease,
                background .25s ease,
                color .25s ease;
        }

        .sidebar-item:hover {
            transform: translateX(5px);
        }

        .property-card {
            transition:
                transform .35s ease,
                box-shadow .35s ease;
        }

        .property-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 25px 60px rgba(0, 0, 0, .10);
        }

        .stat-card {
            transition:
                transform .3s ease,
                box-shadow .3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, .08);
        }

        .gradient-border {
            position: relative;
        }

        .gradient-border::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1px;

            background: linear-gradient(
                135deg,
                rgba(16, 185, 129, .5),
                transparent,
                rgba(59, 130, 246, .3)
            );

            -webkit-mask:
                linear-gradient(#fff 0 0) content-box,
                linear-gradient(#fff 0 0);

            -webkit-mask-composite: xor;
            mask-composite: exclude;

            pointer-events: none;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #374151;
            border-radius: 999px;
        }

        @media (max-width: 1023px) {

            .mobile-sidebar {
                transform: translateX(-100%);
                transition: transform .3s ease;
            }

            .mobile-sidebar.open {
                transform: translateX(0);
            }

            .mobile-overlay {
                display: none;
            }

            .mobile-overlay.open {
                display: block;
            }
        }

    </style>

</head>


<body class="bg-[#f8fafc] text-gray-900">


<!-- ========================================================= -->
<!-- MOBILE OVERLAY -->
<!-- ========================================================= -->

<div id="overlay"
     onclick="toggleSidebar()"
     class="fixed inset-0 bg-black/40 z-40 hidden">
</div>


<!-- ========================================================= -->
<!-- SIDEBAR -->
<!-- ========================================================= -->

<aside id="sidebar"
       class="mobile-sidebar fixed lg:fixed
              left-0 top-0 bottom-0
              w-[270px]
              bg-[#101614]
              text-white
              z-50
              flex flex-col
              shadow-2xl">


    <!-- LOGO -->

    <div class="px-7 py-7 border-b border-white/10">

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3">

            <div class="w-11 h-11
                        rounded-2xl
                        bg-emerald-400
                        text-[#101614]
                        flex items-center
                        justify-center
                        font-black
                        text-xl
                        shadow-lg
                        shadow-emerald-400/20">

                H

            </div>

            <div>

                <h1 class="text-2xl font-extrabold">

                    haven<span class="text-emerald-400">.</span>

                </h1>

                <p class="text-[10px]
                          uppercase
                          tracking-[.25em]
                          text-gray-500">

                    Real Estate

                </p>

            </div>

        </a>

    </div>


    <!-- NAVIGATION -->

    <div class="flex-1
                overflow-y-auto
                sidebar-scroll
                px-4 py-7">

        <p class="px-4 mb-3
                  text-[10px]
                  font-bold
                  tracking-[.2em]
                  uppercase
                  text-gray-500">

            Main Menu

        </p>


        <!-- DASHBOARD -->

        <a href="{{ route('dashboard') }}"
           class="sidebar-item
                  flex items-center gap-3
                  px-4 py-3.5
                  rounded-xl
                  bg-emerald-400
                  text-[#101614]
                  font-semibold
                  mb-2">

            <span class="text-lg">▦</span>

            Dashboard

        </a>


        <!-- PROPERTIES -->

        <a href="{{ route('properties.index') }}"
           class="sidebar-item
                  flex items-center gap-3
                  px-4 py-3.5
                  rounded-xl
                  text-gray-400
                  hover:bg-white/5
                  hover:text-white
                  mb-1">

            <span class="text-lg">🏠</span>

            Browse Properties

        </a>


        <!-- SAVED -->

        <a href="#saved-properties"
           class="sidebar-item
                  flex items-center justify-between
                  px-4 py-3.5
                  rounded-xl
                  text-gray-400
                  hover:bg-white/5
                  hover:text-white
                  mb-1">

            <div class="flex items-center gap-3">

                <span class="text-lg">♡</span>

                Saved Properties

            </div>

            <span class="text-xs
                         bg-white/10
                         px-2 py-1
                         rounded-full">

                {{ $favoriteCount }}

            </span>

        </a>


        <!-- INQUIRIES -->

        <a href="#inquiries"
           class="sidebar-item
                  flex items-center justify-between
                  px-4 py-3.5
                  rounded-xl
                  text-gray-400
                  hover:bg-white/5
                  hover:text-white
                  mb-1">

            <div class="flex items-center gap-3">

                <span class="text-lg">✉</span>

                My Inquiries

            </div>

            <span class="text-xs
                         bg-white/10
                         px-2 py-1
                         rounded-full">

                {{ $inquiryCount }}

            </span>

        </a>


        <!-- VIEWINGS -->

        <a href="#viewings"
           class="sidebar-item
                  flex items-center gap-3
                  px-4 py-3.5
                  rounded-xl
                  text-gray-400
                  hover:bg-white/5
                  hover:text-white
                  mb-1">

            <span class="text-lg">◷</span>

            My Viewings

        </a>


        <div class="border-t border-white/10 my-7"></div>


        <p class="px-4 mb-3
                  text-[10px]
                  font-bold
                  tracking-[.2em]
                  uppercase
                  text-gray-500">

            Account

        </p>


        <!-- PROFILE -->

        <a href="{{ route('profile.edit') }}"
           class="sidebar-item
                  flex items-center gap-3
                  px-4 py-3.5
                  rounded-xl
                  text-gray-400
                  hover:bg-white/5
                  hover:text-white
                  mb-1">

            <span class="text-lg">◎</span>

            My Profile

        </a>


        <!-- SETTINGS -->

        <a href="{{ route('profile.edit') }}"
           class="sidebar-item
                  flex items-center gap-3
                  px-4 py-3.5
                  rounded-xl
                  text-gray-400
                  hover:bg-white/5
                  hover:text-white">

            <span class="text-lg">⚙</span>

            Settings

        </a>

    </div>


    <!-- USER CARD -->

    <div class="p-4">

        <div class="rounded-2xl
                    bg-white/5
                    border border-white/10
                    p-4">

            <div class="flex items-center gap-3">

                <div class="w-11 h-11
                            rounded-full
                            bg-emerald-400
                            text-[#101614]
                            flex items-center
                            justify-center
                            font-bold">

                    {{ strtoupper(substr($user->name, 0, 1)) }}

                </div>

                <div class="min-w-0">

                    <p class="font-semibold truncate">

                        {{ $user->name }}

                    </p>

                    <p class="text-xs
                              text-gray-500
                              truncate">

                        {{ $user->email }}

                    </p>

                </div>

            </div>


            <form method="POST"
                  action="{{ route('logout') }}"
                  class="mt-4">

                @csrf

                <button type="submit"
                        class="w-full
                               py-2.5
                               rounded-xl
                               bg-white/5
                               hover:bg-red-500/10
                               text-gray-400
                               hover:text-red-300
                               transition
                               text-sm
                               font-medium">

                    Sign out

                </button>

            </form>

        </div>

    </div>

</aside>


<!-- ========================================================= -->
<!-- MAIN -->
<!-- ========================================================= -->

<div class="lg:ml-[270px] min-h-screen">


    <!-- ===================================================== -->
    <!-- HEADER -->
    <!-- ===================================================== -->

    <header class="sticky top-0 z-30
                   bg-white
                   border-b border-gray-200">

        <div class="h-[76px]
                    px-5 md:px-8
                    flex items-center
                    justify-between">


            <!-- MOBILE MENU -->

            <button onclick="toggleSidebar()"
                    class="lg:hidden
                           w-11 h-11
                           rounded-xl
                           bg-gray-100
                           flex items-center
                           justify-center
                           text-xl">

                ☰

            </button>


            <!-- SEARCH -->

            <form action="{{ route('properties.index') }}"
                  method="GET"
                  class="hidden md:flex
                         items-center
                         gap-3
                         w-[340px]
                         bg-gray-100
                         rounded-xl
                         px-4 py-3">

                <span class="text-gray-400">
                    ⌕
                </span>

                <input
                    type="text"
                    name="location"
                    value="{{ request('location') }}"
                    placeholder="Search properties..."
                    class="bg-transparent
                           outline-none
                           w-full
                           text-sm">

                <button type="submit"
                        class="text-gray-400
                               hover:text-gray-900">

                    →

                </button>

            </form>


            <!-- RIGHT -->

            <div class="flex items-center gap-3 ml-auto">


                <!-- PROPERTY BUTTON -->

                <a href="{{ route('properties.index') }}"
                   class="hidden sm:flex
                          items-center
                          gap-2
                          px-4 py-2.5
                          rounded-xl
                          bg-emerald-50
                          text-emerald-700
                          hover:bg-emerald-100
                          text-sm
                          font-semibold
                          transition">

                    <span>🏠</span>

                    Properties

                </a>


                <!-- USER -->

                <div class="flex
                            items-center
                            gap-3
                            pl-3
                            border-l">

                    <div class="hidden sm:block text-right">

                        <p class="text-sm font-semibold">

                            {{ $user->name }}

                        </p>

                        <p class="text-xs text-gray-400">

                            {{ ucfirst($user->role ?? 'buyer') }}

                        </p>

                    </div>


                    <a href="{{ route('profile.edit') }}"
                       class="w-10 h-10
                              rounded-xl
                              bg-gray-900
                              text-white
                              flex items-center
                              justify-center
                              font-bold
                              hover:bg-emerald-500
                              hover:text-gray-900
                              transition">

                        {{ strtoupper(substr($user->name, 0, 1)) }}

                    </a>

                </div>

            </div>

        </div>

    </header>


    <!-- ===================================================== -->
    <!-- CONTENT -->
    <!-- ===================================================== -->

    <main class="px-5 md:px-8
                 py-8
                 max-w-[1500px]
                 mx-auto">


        <!-- FLASH MESSAGE -->

        @if(session('success'))

            <div id="success-message"
                 class="mb-6
                        rounded-2xl
                        border border-emerald-200
                        bg-emerald-50
                        text-emerald-700
                        px-5 py-4
                        flex items-center
                        justify-between">

                <div class="flex items-center gap-3">

                    <span class="text-xl">✓</span>

                    <span class="font-medium">
                        {{ session('success') }}
                    </span>

                </div>

                <button onclick="document.getElementById('success-message').remove()"
                        class="text-emerald-500">

                    ✕

                </button>

            </div>

        @endif


        @if(session('error'))

            <div id="error-message"
                 class="mb-6
                        rounded-2xl
                        border border-red-200
                        bg-red-50
                        text-red-700
                        px-5 py-4
                        flex items-center
                        justify-between">

                <div class="flex items-center gap-3">

                    <span class="text-xl">!</span>

                    <span class="font-medium">
                        {{ session('error') }}
                    </span>

                </div>

                <button onclick="document.getElementById('error-message').remove()">

                    ✕

                </button>

            </div>

        @endif


        <!-- ================================================= -->
        <!-- HERO -->
        <!-- ================================================= -->

        <section class="animate-fade-up
                        relative
                        overflow-hidden
                        rounded-[28px]
                        bg-[#101614]
                        text-white
                        p-7 md:p-10
                        mb-8">

            <div class="absolute
                        -right-20
                        -top-32
                        w-80 h-80
                        rounded-full
                        bg-emerald-400/5">
            </div>

            <div class="absolute
                        right-20
                        bottom-[-100px]
                        w-60 h-60
                        rounded-full
                        bg-blue-400/5">
            </div>


            <div class="relative z-10
                        flex flex-col
                        lg:flex-row
                        lg:items-center
                        justify-between
                        gap-8">

                <div>

                    <div class="inline-flex
                                items-center
                                gap-2
                                px-3 py-1.5
                                rounded-full
                                bg-white/10
                                border border-white/10
                                text-xs
                                text-emerald-300
                                mb-5">

                        <span class="w-2 h-2
                                     bg-emerald-400
                                     rounded-full
                                     animate-pulse">
                        </span>

                        Your property journey

                    </div>


                    <h1 class="text-3xl
                               md:text-5xl
                               font-extrabold
                               tracking-tight">

                        Welcome back,
                        {{ $user->name }} 👋

                    </h1>


                    <p class="text-gray-400
                              mt-4
                              max-w-xl
                              leading-7">

                        Keep track of your saved homes,
                        inquiries and property activities
                        all in one place.

                    </p>


                    <div class="flex flex-wrap gap-3 mt-7">

                        <a href="{{ route('properties.index') }}"
                           class="inline-flex
                                  items-center
                                  gap-2
                                  px-5 py-3
                                  rounded-xl
                                  bg-emerald-400
                                  text-[#101614]
                                  font-bold
                                  hover:scale-105
                                  transition">

                            Explore Properties

                            <span>→</span>

                        </a>


                        <a href="#saved-properties"
                           class="inline-flex
                                  items-center
                                  gap-2
                                  px-5 py-3
                                  rounded-xl
                                  bg-white/10
                                  hover:bg-white/15
                                  font-semibold
                                  transition">

                            View Saved Homes

                        </a>

                    </div>

                </div>


                <div class="hidden lg:flex
                            animate-float
                            w-40 h-40
                            rounded-[35px]
                            bg-white/5
                            border border-white/10
                            items-center
                            justify-center
                            text-7xl">

                    🏡

                </div>

            </div>

        </section>


        <!-- ================================================= -->
        <!-- STATS -->
        <!-- ================================================= -->

        <section class="grid grid-cols-1
                        sm:grid-cols-2
                        xl:grid-cols-4
                        gap-5
                        mb-8">


            <!-- SAVED -->

            <div class="stat-card
                        animate-fade-up
                        bg-white
                        rounded-2xl
                        p-6
                        border border-gray-100">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-sm text-gray-500">
                            Saved Properties
                        </p>

                        <p class="text-3xl
                                  font-extrabold
                                  mt-2">

                            {{ $favoriteCount }}

                        </p>

                        <p class="text-xs text-gray-400 mt-2">
                            Homes you've saved
                        </p>

                    </div>

                    <div class="w-12 h-12
                                rounded-2xl
                                bg-red-50
                                text-red-500
                                flex items-center
                                justify-center
                                text-xl">

                        ♥️

                    </div>

                </div>

            </div>


            <!-- INQUIRIES -->

            <div class="stat-card
                        animate-fade-up
                        bg-white
                        rounded-2xl
                        p-6
                        border border-gray-100"
                 style="animation-delay:.1s">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-sm text-gray-500">
                            My Inquiries
                        </p>

                        <p class="text-3xl
                                  font-extrabold
                                  mt-2">

                            {{ $inquiryCount }}

                        </p>

                        <p class="text-xs text-gray-400 mt-2">
                            Property conversations
                        </p>

                    </div>

                    <div class="w-12 h-12
                                rounded-2xl
                                bg-blue-50
                                text-blue-500
                                flex items-center
                                justify-center
                                text-xl">

                        ✉

                    </div>

                </div>

            </div>


            <!-- VIEWINGS -->

            <div class="stat-card
                        animate-fade-up
                        bg-white
                        rounded-2xl
                        p-6
                        border border-gray-100"
                 style="animation-delay:.2s">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-sm text-gray-500">
                            Upcoming Viewings
                        </p>

                        <p class="text-3xl
                                  font-extrabold
                                  mt-2">

                            {{ $viewingCount ?? 0 }}

                        </p>

                        <p class="text-xs text-gray-400 mt-2">
                            Scheduled visits
                        </p>

                    </div>

                    <div class="w-12 h-12
                                rounded-2xl
                                bg-purple-50
                                text-purple-500
                                flex items-center
                                justify-center
                                text-xl">

                        ◷

                    </div>

                </div>

            </div>


            <!-- ACCOUNT -->

            <div class="stat-card
                        animate-fade-up
                        bg-white
                        rounded-2xl
                        p-6
                        border border-gray-100"
                 style="animation-delay:.3s">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-sm text-gray-500">
                            Account Status
                        </p>

                        <p class="text-xl
                                  font-extrabold
                                  mt-3">

                            Active

                        </p>

                        <p class="text-xs
                                  text-emerald-500
                                  mt-2">

                            ● Account active

                        </p>

                    </div>

                    <div class="w-12 h-12
                                rounded-2xl
                                bg-emerald-50
                                text-emerald-500
                                flex items-center
                                justify-center
                                text-xl">

                        ✓

                    </div>

                </div>

            </div>

        </section>


        <!-- ================================================= -->
        <!-- MAIN GRID -->
        <!-- ================================================= -->

        <div class="grid xl:grid-cols-3 gap-7">


            <!-- ================================================= -->
            <!-- LEFT -->
            <!-- ================================================= -->

            <div class="xl:col-span-2 space-y-7">


                <!-- ================================================= -->
                <!-- SAVED PROPERTIES -->
                <!-- ================================================= -->

                <section id="saved-properties"
                         class="animate-fade-up
                                bg-white
                                rounded-[25px]
                                border border-gray-100
                                overflow-hidden">

                    <div class="p-6 md:p-7
                                flex items-center
                                justify-between
                                border-b">

                        <div>

                            <h2 class="text-xl font-extrabold">
                                Saved Properties
                            </h2>

                            <p class="text-sm
                                      text-gray-500
                                      mt-1">

                                Your favorite homes.

                            </p>

                        </div>


                        <a href="{{ route('properties.index') }}"
                           class="text-sm
                                  font-bold
                                  text-emerald-600
                                  hover:text-emerald-700">

                            Explore →

                        </a>

                    </div>


                    @if($favorites->count() > 0)

                        <div class="grid md:grid-cols-2
                                    gap-5
                                    p-6">

                            @foreach($favorites as $favorite)

                                @php
                                    $property = $favorite->property;
                                @endphp

                                @if($property)

                                    <article
                                        class="property-card
                                               rounded-2xl
                                               border border-gray-100
                                               overflow-hidden
                                               bg-white">

                                        <!-- IMAGE -->

                                        <div class="relative
                                                    h-52
                                                    bg-gray-100
                                                    overflow-hidden">

                                            @if($property->featured_image)

                                                <img
                                                    src="{{ asset('storage/' . $property->featured_image) }}"
                                                    alt="{{ $property->title }}"
                                                    class="w-full h-full
                                                           object-cover
                                                           hover:scale-110
                                                           transition
                                                           duration-700">

                                            @else

                                                <div class="w-full h-full
                                                            flex items-center
                                                            justify-center
                                                            text-5xl">

                                                    🏠

                                                </div>

                                            @endif


                                            <!-- REMOVE FAVORITE -->

                                            <form action="{{ route('favorites.toggle', $property) }}"
                                                  method="POST"
                                                  class="absolute top-4 right-4">

                                                @csrf

                                                <button type="submit"
                                                        title="Remove from saved properties"
                                                        class="w-10 h-10
                                                               rounded-full
                                                               bg-white
                                                               flex items-center
                                                               justify-center
                                                               text-red-500
                                                               shadow
                                                               hover:scale-110
                                                               transition">

                                                    ♥️

                                                </button>

                                            </form>


                                            <div class="absolute bottom-4 left-4">

                                                <span class="px-3 py-1.5
                                                             rounded-full
                                                             bg-gray-950
                                                             text-white
                                                             text-xs
                                                             font-semibold">

                                                    Saved

                                                </span>

                                            </div>

                                        </div>


                                        <!-- CONTENT -->

                                        <div class="p-5">

                                            <h3 class="font-bold
                                                       text-lg
                                                       truncate">

                                                {{ $property->title }}

                                            </h3>


                                            <p class="text-sm
                                                      text-gray-500
                                                      mt-1">

                                                📍
                                                {{ $property->city }},
                                                {{ $property->state }}

                                            </p>


                                            <div class="flex
                                                        items-center
                                                        gap-4
                                                        text-xs
                                                        text-gray-500
                                                        mt-4">

                                                @if($property->bedrooms !== null)

                                                    <span>
                                                        🛏 {{ $property->bedrooms }}
                                                        beds
                                                    </span>

                                                @endif

                                                @if($property->bathrooms !== null)

                                                    <span>
                                                        🚿 {{ $property->bathrooms }}
                                                        baths
                                                    </span>

                                                @endif

                                            </div>


                                            <div class="flex
                                                        items-center
                                                        justify-between
                                                        mt-5">

                                                <p class="font-extrabold">

                                                    ₦{{ number_format($property->price) }}

                                                    @if($property->status === 'rent')
                                                        <span class="text-xs text-gray-400">
                                                            / rent
                                                        </span>
                                                    @endif

                                                </p>


                                                <a href="{{ route('properties.show', $property) }}"
                                                   class="px-4 py-2
                                                          rounded-xl
                                                          bg-gray-100
                                                          hover:bg-gray-900
                                                          hover:text-white
                                                          transition
                                                          text-sm
                                                          font-semibold">

                                                    View

                                                </a>

                                            </div>

                                        </div>

                                    </article>

                                @endif

                            @endforeach

                        </div>

                    @else

                        <div class="p-12 text-center">

                            <div class="w-20 h-20
                                        mx-auto
                                        rounded-3xl
                                        bg-gray-100
                                        flex items-center
                                        justify-center
                                        text-4xl
                                        animate-float">

                                🏡

                            </div>


                            <h3 class="text-xl
                                       font-bold
                                       mt-5">

                                No saved properties

                            </h3>


                            <p class="text-sm
                                      text-gray-500
                                      max-w-md
                                      mx-auto
                                      mt-2">

                                When you find a property
                                you love, save it here.

                            </p>


                            <a href="{{ route('properties.index') }}"
                               class="inline-flex
                                      mt-6
                                      px-6 py-3
                                      rounded-xl
                                      bg-gray-900
                                      text-white
                                      font-semibold
                                      hover:scale-105
                                      transition">

                                Start Exploring →

                            </a>

                        </div>

                    @endif

                </section>


                <!-- ================================================= -->
                <!-- INQUIRIES -->
                <!-- ================================================= -->

                <section id="inquiries"
                         class="animate-fade-up
                                bg-white
                                rounded-[25px]
                                border border-gray-100
                                overflow-hidden">

                    <div class="p-6 md:p-7
                                border-b
                                flex items-center
                                justify-between">

                        <div>

                            <h2 class="text-xl font-extrabold">
                                Recent Inquiries
                            </h2>

                            <p class="text-sm
                                      text-gray-500
                                      mt-1">

                                Track your property conversations.

                            </p>

                        </div>


                        <div class="w-11 h-11
                                    rounded-xl
                                    bg-blue-50
                                    text-blue-500
                                    flex items-center
                                    justify-center">

                            ✉

                        </div>

                    </div>


                    @if($inquiries->count() > 0)

                        <div class="divide-y">

                            @foreach($inquiries as $inquiry)

                                @if($inquiry->property)

                                    <div class="p-6
                                                hover:bg-gray-50
                                                transition">

                                        <div class="flex
                                                    flex-col
                                                    sm:flex-row
                                                    sm:items-center
                                                    justify-between
                                                    gap-5">

                                            <div class="flex
                                                        items-center
                                                        gap-4">

                                                <div class="w-14 h-14
                                                            rounded-2xl
                                                            bg-gray-100
                                                            flex items-center
                                                            justify-center
                                                            text-2xl
                                                            flex-shrink-0">

                                                    🏠

                                                </div>


                                                <div>

                                                    <h3 class="font-bold">

                                                        {{ $inquiry->property->title }}

                                                    </h3>


                                                    <p class="text-sm
                                                              text-gray-500
                                                              mt-1">

                                                        📍
                                                        {{ $inquiry->property->city }}

                                                    </p>


                                                    <p class="text-xs
                                                              text-gray-400
                                                              mt-2">

                                                        {{ $inquiry->created_at->diffForHumans() }}

                                                    </p>

                                                </div>

                                            </div>


                                            <div class="flex
                                                        items-center
                                                        gap-3">

                                                @if($inquiry->status === 'new')

                                                    <span class="px-3 py-1.5
                                                                 rounded-full
                                                                 bg-blue-50
                                                                 text-blue-600
                                                                 text-xs
                                                                 font-bold">

                                                        New

                                                    </span>

                                                @elseif($inquiry->status === 'contacted')

                                                    <span class="px-3 py-1.5
                                                                 rounded-full
                                                                 bg-emerald-50
                                                                 text-emerald-600
                                                                 text-xs
                                                                 font-bold">

                                                        Contacted

                                                    </span>

                                                @else

                                                    <span class="px-3 py-1.5
                                                                 rounded-full
                                                                 bg-gray-100
                                                                 text-gray-600
                                                                 text-xs
                                                                 font-bold">

                                                        Closed

                                                    </span>

                                                @endif


                                                <a href="{{ route('properties.show', $inquiry->property) }}"
                                                   class="w-10 h-10
                                                          rounded-xl
                                                          bg-gray-100
                                                          hover:bg-gray-900
                                                          hover:text-white
                                                          flex items-center
                                                          justify-center
                                                          transition">

                                                    →

                                                </a>

                                            </div>

                                        </div>

                                    </div>

                                @endif

                            @endforeach

                        </div>

                    @else

                        <div class="p-12 text-center">

                            <div class="text-5xl">
                                📭
                            </div>

                            <h3 class="font-bold
                                       text-lg
                                       mt-4">

                                No inquiries yet

                            </h3>

                            <p class="text-sm
                                      text-gray-500
                                      mt-2">

                                Contact an agent about a
                                property you're interested in.

                            </p>

                            <a href="{{ route('properties.index') }}"
                               class="inline-flex
                                      mt-5
                                      px-5 py-3
                                      rounded-xl
                                      bg-gray-900
                                      text-white
                                      text-sm
                                      font-semibold">

                                Browse Properties

                            </a>

                        </div>

                    @endif

                </section>


                <!-- ================================================= -->
                <!-- VIEWINGS -->
                <!-- ================================================= -->

                <section id="viewings"
                         class="animate-fade-up
                                bg-white
                                rounded-[25px]
                                border border-gray-100
                                p-7">

                    <div class="flex
                                items-center
                                justify-between">

                        <div>

                            <h2 class="text-xl font-extrabold">
                                Upcoming Viewings
                            </h2>

                            <p class="text-sm
                                      text-gray-500
                                      mt-1">

                                Your scheduled property visits.

                            </p>

                        </div>


                        <div class="w-11 h-11
                                    rounded-xl
                                    bg-purple-50
                                    text-purple-500
                                    flex items-center
                                    justify-center">

                            ◷

                        </div>

                    </div>


                    @if(isset($viewings) && $viewings->count())

                        <div class="mt-6 space-y-4">

                            @foreach($viewings as $viewing)

                                <div class="rounded-2xl
                                            border
                                            border-gray-100
                                            p-5
                                            flex flex-col
                                            sm:flex-row
                                            sm:items-center
                                            justify-between
                                            gap-4">

                                    <div>

                                        <h3 class="font-bold">

                                            {{ $viewing->property->title }}

                                        </h3>

                                        <p class="text-sm text-gray-500 mt-1">

                                            📍 {{ $viewing->property->city }}

                                        </p>

                                    </div>

                                    <div class="text-sm font-semibold">

                                        {{ $viewing->scheduled_at }}

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="mt-6
                                    rounded-2xl
                                    border-2
                                    border-dashed
                                    border-gray-200
                                    p-10
                                    text-center">

                            <div class="text-4xl animate-float">
                                📅
                            </div>

                            <h3 class="font-bold mt-4">
                                No upcoming viewings
                            </h3>

                            <p class="text-sm
                                      text-gray-500
                                      mt-2
                                      max-w-sm
                                      mx-auto">

                                When you schedule a property
                                viewing, your appointments
                                will appear here.

                            </p>


                            <a href="{{ route('properties.index') }}"
                               class="inline-flex
                                      mt-5
                                      px-5 py-3
                                      rounded-xl
                                      bg-gray-900
                                      text-white
                                      text-sm
                                      font-semibold
                                      hover:scale-105
                                      transition">

                                Find a Property

                            </a>

                        </div>

                    @endif

                </section>

            </div>


            <!-- ================================================= -->
            <!-- RIGHT SIDEBAR -->
            <!-- ================================================= -->

            <aside class="space-y-7">


                <!-- PROFILE -->

                <section id="profile"
                         class="gradient-border
                                animate-slide-in
                                bg-gray-900
                                text-white
                                rounded-[25px]
                                p-7
                                relative
                                overflow-hidden">

                    <div class="absolute
                                -right-16
                                -top-16
                                w-40 h-40
                                rounded-full
                                bg-emerald-400/5">
                    </div>


                    <div class="relative">

                        <div class="w-20 h-20
                                    rounded-[25px]
                                    bg-emerald-400
                                    text-gray-900
                                    flex items-center
                                    justify-center
                                    text-3xl
                                    font-extrabold">

                            {{ strtoupper(substr($user->name, 0, 1)) }}

                        </div>


                        <h2 class="text-2xl
                                   font-extrabold
                                   mt-6">

                            {{ $user->name }}

                        </h2>


                        <p class="text-gray-400
                                  text-sm
                                  mt-1
                                  break-all">

                            {{ $user->email }}

                        </p>


                        <div class="mt-5">

                            <span class="inline-flex
                                         items-center
                                         gap-2
                                         px-3 py-1.5
                                         rounded-full
                                         bg-white/10
                                         text-emerald-300
                                         text-xs
                                         font-bold">

                                <span class="w-1.5 h-1.5
                                             rounded-full
                                             bg-emerald-400">
                                </span>

                                {{ ucfirst($user->role ?? 'buyer') }}

                            </span>

                        </div>


                        <div class="border-t
                                    border-white/10
                                    mt-6 pt-6">

                            <div class="flex
                                        justify-between
                                        text-sm">

                                <span class="text-gray-500">
                                    Member since
                                </span>

                                <span class="font-semibold">

                                    {{ $user->created_at->format('M Y') }}

                                </span>

                            </div>


                            <div class="flex
                                        justify-between
                                        text-sm
                                        mt-4">

                                <span class="text-gray-500">
                                    Account
                                </span>

                                <span class="text-emerald-400
                                             font-semibold">

                                    Active

                                </span>

                            </div>

                        </div>


                        <a href="{{ route('profile.edit') }}"
                           class="mt-6
                                  w-full
                                  inline-flex
                                  items-center
                                  justify-center
                                  py-3
                                  rounded-xl
                                  bg-white/10
                                  hover:bg-emerald-400
                                  hover:text-gray-900
                                  transition
                                  text-sm
                                  font-semibold">

                            Edit Profile

                        </a>

                    </div>

                </section>


                <!-- QUICK ACTIONS -->

                <section class="animate-slide-in
                                bg-white
                                rounded-[25px]
                                border border-gray-100
                                p-6"
                         style="animation-delay:.1s">

                    <h2 class="font-extrabold text-lg">
                        Quick Actions
                    </h2>


                    <div class="space-y-3 mt-5">


                        <!-- FIND -->

                        <a href="{{ route('properties.index') }}"
                           class="group flex items-center
                                  justify-between
                                  p-4
                                  rounded-2xl
                                  bg-gray-50
                                  hover:bg-gray-900
                                  hover:text-white
                                  transition">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10
                                            rounded-xl
                                            bg-white
                                            group-hover:bg-white/10
                                            flex items-center
                                            justify-center">

                                    🔎

                                </div>

                                <div>

                                    <p class="font-semibold text-sm">
                                        Find a Property
                                    </p>

                                    <p class="text-xs text-gray-400">
                                        Explore listings
                                    </p>

                                </div>

                            </div>

                            <span>→</span>

                        </a>


                        <!-- SAVED -->

                        <a href="#saved-properties"
                           class="group flex items-center
                                  justify-between
                                  p-4
                                  rounded-2xl
                                  bg-gray-50
                                  hover:bg-gray-900
                                  hover:text-white
                                  transition">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10
                                            rounded-xl
                                            bg-white
                                            group-hover:bg-white/10
                                            flex items-center
                                            justify-center">

                                    ❤️

                                </div>

                                <div>

                                    <p class="font-semibold text-sm">
                                        Saved Homes
                                    </p>

                                    <p class="text-xs text-gray-400">
                                        {{ $favoriteCount }} saved
                                    </p>

                                </div>

                            </div>

                            <span>→</span>

                        </a>


                        <!-- INQUIRIES -->

                        <a href="#inquiries"
                           class="group flex items-center
                                  justify-between
                                  p-4
                                  rounded-2xl
                                  bg-gray-50
                                  hover:bg-gray-900
                                  hover:text-white
                                  transition">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10
                                            rounded-xl
                                            bg-white
                                            group-hover:bg-white/10
                                            flex items-center
                                            justify-center">

                                    ✉

                                </div>

                                <div>

                                    <p class="font-semibold text-sm">
                                        My Inquiries
                                    </p>

                                    <p class="text-xs text-gray-400">
                                        {{ $inquiryCount }} conversations
                                    </p>

                                </div>

                            </div>

                            <span>→</span>

                        </a>

                    </div>

                </section>


                <!-- HELP -->

                <section class="animate-slide-in
                                rounded-[25px]
                                bg-emerald-50
                                border border-emerald-100
                                p-6"
                         style="animation-delay:.2s">

                    <div class="w-11 h-11
                                rounded-xl
                                bg-emerald-500
                                text-white
                                flex items-center
                                justify-center">

                        ?

                    </div>


                    <h3 class="font-extrabold
                               text-lg
                               mt-5">

                        Need help?

                    </h3>


                    <p class="text-sm
                              text-gray-600
                              mt-2
                              leading-6">

                        Have questions about a property
                        or need help finding your next home?

                    </p>


                    <a href="mailto:support@haven.test"
                       class="mt-5
                              w-full
                              py-3
                              rounded-xl
                              bg-gray-900
                              text-white
                              font-semibold
                              hover:scale-[1.02]
                              transition
                              flex
                              items-center
                              justify-center">

                        Contact Support

                    </a>

                </section>


                <!-- ACCOUNT SETTINGS -->

                <section id="settings"
                         class="bg-white
                                rounded-[25px]
                                border border-gray-100
                                p-6">

                    <div class="flex
                                items-center
                                justify-between">

                        <div>

                            <h3 class="font-extrabold text-lg">
                                Account Settings
                            </h3>

                            <p class="text-xs
                                      text-gray-400
                                      mt-1">

                                Manage your account.

                            </p>

                        </div>

                        <span class="text-xl">
                            ⚙
                        </span>

                    </div>


                    <div class="mt-5 space-y-3">


                        <a href="{{ route('profile.edit') }}"
                           class="flex
                                  items-center
                                  justify-between
                                  p-4
                                  rounded-xl
                                  bg-gray-50
                                  hover:bg-gray-900
                                  hover:text-white
                                  transition">

                            <div>

                                <p class="text-sm font-semibold">
                                    Profile Information
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    Update your name and email
                                </p>

                            </div>

                            <span>→</span>

                        </a>


                        <a href="{{ route('profile.edit') }}"
                           class="flex
                                  items-center
                                  justify-between
                                  p-4
                                  rounded-xl
                                  bg-gray-50
                                  hover:bg-gray-900
                                  hover:text-white
                                  transition">

                            <div>

                                <p class="text-sm font-semibold">
                                    Password & Security
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    Manage your password
                                </p>

                            </div>

                            <span>→</span>

                        </a>

                    </div>

                </section>

            </aside>

        </div>

    </main>


    <!-- ===================================================== -->
    <!-- FOOTER -->
    <!-- ===================================================== -->

    <footer class="px-5 md:px-8
                   py-8
                   border-t border-gray-200
                   mt-10">

        <div class="max-w-[1500px]
                    mx-auto
                    flex flex-col
                    sm:flex-row
                    items-center
                    justify-between
                    gap-4">

            <div>

                <p class="font-extrabold text-xl">

                    haven<span class="text-emerald-500">.</span>

                </p>

                <p class="text-xs
                          text-gray-400
                          mt-1">

                    Find a place you'll love.

                </p>

            </div>


            <p class="text-xs text-gray-400">

                © {{ date('Y') }} Haven.
                All rights reserved.

            </p>

        </div>

    </footer>

</div>


<!-- ========================================================= -->
<!-- JAVASCRIPT -->
<!-- ========================================================= -->

<script>

function toggleSidebar()
{
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    sidebar.classList.toggle('open');

    if (sidebar.classList.contains('open')) {
        overlay.classList.remove('hidden');
    } else {
        overlay.classList.add('hidden');
    }
}


/*
|--------------------------------------------------------------------------
| Close mobile sidebar after clicking a link
|--------------------------------------------------------------------------
*/

document.querySelectorAll('#sidebar a').forEach(link => {

    link.addEventListener('click', function () {

        if (window.innerWidth < 1024) {

            document
                .getElementById('sidebar')
                .classList.remove('open');

            document
                .getElementById('overlay')
                .classList.add('hidden');

        }

    });

});


/*
|--------------------------------------------------------------------------
| Automatically hide success/error messages
|--------------------------------------------------------------------------
*/

setTimeout(() => {

    const success = document.getElementById('success-message');

    if (success) {
        success.remove();
    }

    const error = document.getElementById('error-message');

    if (error) {
        error.remove();
    }

}, 5000);


/*
|--------------------------------------------------------------------------
| Scroll reveal
|--------------------------------------------------------------------------
*/

if ('IntersectionObserver' in window) {

    const observer = new IntersectionObserver(
        (entries) => {

            entries.forEach(entry => {

                if (entry.isIntersecting) {

                    entry.target.classList.add('animate-fade-up');

                    observer.unobserve(entry.target);

                }

            });

        },
        {
            threshold: 0.08
        }
    );


    document
        .querySelectorAll('main section')
        .forEach(section => {

            observer.observe(section);

        });

}

</script>


</body>
</html>