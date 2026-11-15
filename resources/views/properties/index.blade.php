<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Properties — Wally Comfortthome Enterprise
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>

        tailwind.config = {

            theme: {

                extend: {

                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui']
                    },

                    animation: {

                        'fade-up':
                            'fadeUp .8s cubic-bezier(.16,1,.3,1) forwards',

                        'fade-in':
                            'fadeIn .8s ease forwards',

                        'float':
                            'float 6s ease-in-out infinite',

                        'slow-zoom':
                            'slowZoom 12s ease-in-out infinite alternate',

                        'pulse-soft':
                            'pulseSoft 3s ease-in-out infinite'

                    },

                    keyframes: {

                        fadeUp: {

                            '0%': {
                                opacity: '0',
                                transform: 'translateY(35px)'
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

                        float: {

                            '0%, 100%': {
                                transform: 'translateY(0)'
                            },

                            '50%': {
                                transform: 'translateY(-14px)'
                            }

                        },

                        slowZoom: {

                            '0%': {
                                transform: 'scale(1)'
                            },

                            '100%': {
                                transform: 'scale(1.08)'
                            }

                        },

                        pulseSoft: {

                            '0%, 100%': {
                                opacity: '.35',
                                transform: 'scale(1)'
                            },

                            '50%': {
                                opacity: '.7',
                                transform: 'scale(1.1)'
                            }

                        }

                    }

                }

            }

        }

    </script>


    <style>

        html {
            scroll-behavior: smooth;
        }

        body {
            overflow-x: hidden;
        }

        * {
            -webkit-tap-highlight-color: transparent;
        }

        .glass {
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.14);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
        }

        .hero-bg {

            background-image:
                linear-gradient(
                    90deg,
                    rgba(2,6,23,.96) 0%,
                    rgba(2,6,23,.82) 42%,
                    rgba(2,6,23,.42) 100%
                ),
                url('https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=2200&q=90');

            background-size: cover;
            background-position: center;

        }

        .property-card {

            transition:
                transform .45s cubic-bezier(.16,1,.3,1),
                box-shadow .45s ease,
                border-color .45s ease;

        }

        .property-card:hover {

            transform: translateY(-8px);

            box-shadow:
                0 30px 80px rgba(15,23,42,.13);

            border-color:
                rgba(16,185,129,.25);

        }

        .property-image {

            transition:
                transform .8s cubic-bezier(.16,1,.3,1);

        }

        .property-card:hover .property-image {
            transform: scale(1.07);
        }

        .image-overlay {

            background:
                linear-gradient(
                    to top,
                    rgba(0,0,0,.78),
                    rgba(0,0,0,.08) 65%,
                    transparent
                );

        }

        .search-shadow {

            box-shadow:
                0 30px 90px rgba(0,0,0,.22);

        }

        .soft-shadow {

            box-shadow:
                0 15px 50px rgba(15,23,42,.06);

        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        ::selection {
            background: #10b981;
            color: #022c22;
        }

        ::-webkit-scrollbar {
            width: 7px;
        }

        ::-webkit-scrollbar-track {
            background: #f8fafc;
        }

        ::-webkit-scrollbar-thumb {
            background: #10b981;
            border-radius: 999px;
        }

        @media(max-width: 640px) {

            .hero-bg {

                background-position:
                    62% center;

            }

        }

    </style>

</head>


<body class="bg-[#f7f8f6] text-slate-900">


<!-- ========================================================= -->
<!-- NAVBAR -->
<!-- ========================================================= -->

<nav
    class="fixed
           top-0
           left-0
           right-0
           z-50
           bg-slate-950/90
           backdrop-blur-2xl
           border-b
           border-white/10
           text-white"
>

    <div
        class="max-w-7xl
               mx-auto
               px-4
               sm:px-6
               lg:px-8
               h-[72px]
               sm:h-20
               flex
               items-center
               justify-between"
    >

        <!-- BRAND -->

        <a
            href="{{ route('home') }}"
            class="group
                   flex
                   items-center
                   gap-2"
        >

            <div
                class="w-9
                       h-9
                       rounded-xl
                       bg-emerald-400
                       text-slate-950
                       flex
                       items-center
                       justify-center
                       font-black
                       text-lg
                       group-hover:rotate-6
                       transition"
            >
                W
            </div>

            <div class="leading-none">

                <div
                    class="font-black
                           tracking-tight
                           text-base
                           sm:text-lg"
                >

                    Wally

                </div>

                <div
                    class="text-emerald-400
                           text-[10px]
                           sm:text-xs
                           font-semibold
                           tracking-[.16em]
                           uppercase"
                >

                    Comfortthome

                </div>

            </div>

        </a>


        <!-- NAVIGATION -->

        <div
            class="flex
                   items-center
                   gap-2
                   sm:gap-6"
        >

            <a
                href="{{ route('home') }}"
                class="hidden
                       sm:block
                       text-sm
                       text-slate-300
                       hover:text-white
                       transition"
            >

                Home

            </a>


            <a
                href="{{ route('properties.index') }}"
                class="hidden
                       sm:block
                       text-sm
                       text-white
                       font-semibold"
            >

                Properties

            </a>


            @auth

                <a
                    href="{{ route('dashboard') }}"
                    class="hidden
                           md:block
                           text-sm
                           text-slate-300
                           hover:text-white
                           transition"
                >

                    Dashboard

                </a>


                @if(in_array(auth()->user()->role, ['agent', 'developer']))

                    <a
                        href="{{ route('properties.create') }}"
                        class="ml-1
                               bg-emerald-400
                               hover:bg-emerald-300
                               text-slate-950
                               px-4
                               sm:px-5
                               py-2.5
                               rounded-xl
                               text-sm
                               font-bold
                               transition
                               hover:-translate-y-0.5"
                    >

                        <span class="hidden sm:inline">
                            List Property
                        </span>

                        <span class="sm:hidden">
                            +
                        </span>

                    </a>

                @endif

            @else

                <a
                    href="{{ route('login') }}"
                    class="text-sm
                           text-slate-300
                           hover:text-white
                           transition"
                >

                    Login

                </a>


                <a
                    href="{{ route('register') }}"
                    class="bg-emerald-400
                           hover:bg-emerald-300
                           text-slate-950
                           px-4
                           sm:px-5
                           py-2.5
                           rounded-xl
                           text-sm
                           font-bold
                           transition"
                >

                    Register

                </a>

            @endauth

        </div>

    </div>

</nav>


<!-- ========================================================= -->
<!-- HERO -->
<!-- ========================================================= -->

<section
    class="relative
           hero-bg
           min-h-[620px]
           sm:min-h-[680px]
           lg:min-h-[720px]
           flex
           items-center
           overflow-hidden
           pt-20"
>

    <!-- Decorative glow -->

    <div
        class="absolute
               -right-40
               top-10
               w-[500px]
               h-[500px]
               rounded-full
               bg-emerald-400/10
               blur-3xl
               animate-pulse-soft"
    ></div>


    <div
        class="absolute
               bottom-0
               left-0
               w-full
               h-40
               bg-gradient-to-t
               from-slate-950/40
               to-transparent"
    ></div>


    <div
        class="relative
               z-10
               max-w-7xl
               mx-auto
               px-4
               sm:px-6
               lg:px-8
               w-full"
    >

        <div
            class="max-w-3xl
                   animate-fade-up"
        >

            <!-- LABEL -->

            <div
                class="inline-flex
                       items-center
                       gap-2
                       glass
                       rounded-full
                       px-4
                       py-2
                       text-xs
                       sm:text-sm
                       font-semibold
                       text-white
                       mb-6"
            >

                <span
                    class="w-2
                           h-2
                           bg-emerald-400
                           rounded-full
                           animate-pulse"
                ></span>

                Wally Comfortthome Enterprise

            </div>


            <!-- HEADING -->

            <h1
                class="text-white
                       text-5xl
                       sm:text-6xl
                       lg:text-7xl
                       font-black
                       tracking-tight
                       leading-[1.02]"
            >

                Find a property
                <span
                    class="block
                           text-emerald-400"
                >
                    worth coming home to.
                </span>

            </h1>


            <p
                class="mt-6
                       text-slate-300
                       text-base
                       sm:text-lg
                       leading-8
                       max-w-2xl"
            >

                Explore carefully selected homes, apartments,
                villas, land and commercial properties across
                Nigeria — and connect directly with the people
                listing them.

            </p>


            <!-- SEARCH -->

            <div
                class="mt-9
                       glass
                       rounded-[28px]
                       p-3
                       max-w-5xl
                       search-shadow"
            >

                <form
                    method="GET"
                    action="{{ route('properties.index') }}"
                    class="grid
                           md:grid-cols-[1.4fr_1fr_auto]
                           gap-2"
                >

                    <!-- LOCATION -->

                    <div class="relative">

                        <span
                            class="absolute
                                   left-4
                                   top-1/2
                                   -translate-y-1/2
                                   text-slate-400"
                        >
                            📍
                        </span>

                        <input
                            type="text"
                            name="location"
                            value="{{ request('location') }}"
                            placeholder="Search location..."
                            class="w-full
                                   bg-white
                                   rounded-2xl
                                   pl-11
                                   pr-4
                                   py-4
                                   text-slate-900
                                   outline-none
                                   placeholder:text-slate-400
                                   focus:ring-2
                                   focus:ring-emerald-400"
                        >

                    </div>


                    <!-- PROPERTY TYPE -->

                    <select
                        name="property_type"
                        class="w-full
                               bg-white
                               rounded-2xl
                               px-4
                               py-4
                               text-slate-900
                               outline-none
                               focus:ring-2
                               focus:ring-emerald-400"
                    >

                        <option value="">
                            Property type
                        </option>

                        @foreach([
                            'house' => 'House',
                            'apartment' => 'Apartment',
                            'villa' => 'Villa',
                            'duplex' => 'Duplex',
                            'land' => 'Land',
                            'commercial' => 'Commercial'
                        ] as $value => $label)

                            <option
                                value="{{ $value }}"
                                {{ request('property_type') == $value ? 'selected' : '' }}
                            >

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>


                    <!-- BUTTON -->

                    <button
                        type="submit"
                        class="bg-emerald-400
                               hover:bg-emerald-300
                               text-slate-950
                               rounded-2xl
                               px-7
                               py-4
                               font-black
                               transition
                               hover:-translate-y-0.5
                               active:translate-y-0"
                    >

                        Search Properties

                    </button>

                </form>

            </div>


            <!-- STATS -->

            <div
                class="flex
                       flex-wrap
                       gap-x-8
                       gap-y-5
                       mt-9
                       text-white"
            >

                <div>

                    <p
                        class="text-2xl
                              font-black"
                    >
                        {{ $properties->total() }}+
                    </p>

                    <p
                        class="text-xs
                              text-slate-400
                              mt-1"
                    >
                        Properties listed
                    </p>

                </div>


                <div class="hidden sm:block w-px bg-white/20"></div>


                <div>

                    <p
                        class="text-2xl
                              font-black"
                    >
                        Nigeria
                    </p>

                    <p
                        class="text-xs
                              text-slate-400
                              mt-1"
                    >
                        Locations covered
                    </p>

                </div>


                <div class="hidden sm:block w-px bg-white/20"></div>


                <div>

                    <p
                        class="text-2xl
                              font-black"
                    >
                        Direct
                    </p>

                    <p
                        class="text-xs
                              text-slate-400
                              mt-1"
                    >
                        Agent contact
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ========================================================= -->
<!-- CONTENT -->
<!-- ========================================================= -->

<main
    class="max-w-7xl
           mx-auto
           px-4
           sm:px-6
           lg:px-8
           py-16
           sm:py-20"
>


    <!-- SUCCESS MESSAGE -->

    @if(session('success'))

        <div
            class="mb-8
                   bg-emerald-50
                   border
                   border-emerald-200
                   text-emerald-800
                   rounded-2xl
                   px-5
                   py-4
                   animate-fade-in"
        >

            ✓ {{ session('success') }}

        </div>

    @endif


    <!-- HEADER -->

    <div
        class="flex
               flex-col
               lg:flex-row
               lg:items-end
               lg:justify-between
               gap-6
               mb-10"
    >

        <div>

            <p
                class="text-emerald-600
                       text-xs
                       font-black
                       uppercase
                       tracking-[.2em]"
            >

                Our collection

            </p>


            <h2
                class="text-3xl
                       sm:text-4xl
                       lg:text-5xl
                       font-black
                       tracking-tight
                       mt-2"
            >

                Properties worth seeing.

            </h2>


            <p
                class="text-slate-500
                       mt-3"
            >

                Browse {{ $properties->total() }}
                available properties.

            </p>

        </div>


        @if(request()->hasAny([
            'location',
            'property_type',
            'status'
        ]))

            <a
                href="{{ route('properties.index') }}"
                class="self-start
                       text-sm
                       font-bold
                       text-emerald-600
                       hover:text-emerald-700
                       border-b
                       border-emerald-300
                       pb-1"
            >

                Clear filters ×

            </a>

        @endif

    </div>


    <!-- FILTER CHIPS -->

    <div
        class="flex
               gap-2
               overflow-x-auto
               scrollbar-hide
               pb-3
               mb-8"
    >

        <a
            href="{{ route('properties.index') }}"
            class="whitespace-nowrap
                   px-4
                   py-2
                   rounded-full
                   text-sm
                   font-semibold
                   {{ !request('status')
                        ? 'bg-slate-950 text-white'
                        : 'bg-white text-slate-600 border border-slate-200' }}"
        >

            All

        </a>


        <a
            href="{{ route('properties.index', ['status' => 'sale']) }}"
            class="whitespace-nowrap
                   px-4
                   py-2
                   rounded-full
                   text-sm
                   font-semibold
                   {{ request('status') === 'sale'
                        ? 'bg-slate-950 text-white'
                        : 'bg-white text-slate-600 border border-slate-200' }}"
        >

            For Sale

        </a>


        <a
            href="{{ route('properties.index', ['status' => 'rent']) }}"
            class="whitespace-nowrap
                   px-4
                   py-2
                   rounded-full
                   text-sm
                   font-semibold
                   {{ request('status') === 'rent'
                        ? 'bg-slate-950 text-white'
                        : 'bg-white text-slate-600 border border-slate-200' }}"
        >

            For Rent

        </a>

    </div>


    <!-- ===================================================== -->
    <!-- PROPERTY GRID -->
    <!-- ===================================================== -->

    @if($properties->count())

        <div
            class="grid
                   sm:grid-cols-2
                   lg:grid-cols-3
                   gap-6
                   lg:gap-8"
        >

            @foreach($properties as $property)

                <article
                    class="property-card
                           bg-white
                           rounded-[28px]
                           overflow-hidden
                           border
                           border-slate-100
                           soft-shadow"
                >


                    <!-- IMAGE -->

                    <a
                        href="{{ route('properties.show', $property) }}"
                        class="block"
                    >

                        <div
                            class="relative
                                   h-[280px]
                                   sm:h-[300px]
                                   overflow-hidden
                                   bg-slate-100"
                        >@php
    $firstImage = $property->images->first();
@endphp

@if($firstImage)
    <img
        src="{{ asset('storage/' . $firstImage->image) }}"
        alt="{{ $property->title }}"
        class="w-full h-full object-cover"
    >
@elseif($property->featured_image)
    <img
        src="{{ asset('storage/' . $property->featured_image) }}"
        alt="{{ $property->title }}"
        class="w-full h-full object-cover"
    >
@else
    <div class="w-full h-full flex items-center justify-center">
        No image available
    </div>
@endif

                            <!-- GRADIENT -->

                            <div
                                class="absolute
                                       inset-0
                                       image-overlay
                                       pointer-events-none"
                            ></div>


                            <!-- STATUS -->

                            <div
                                class="absolute
                                       top-5
                                       left-5"
                            >

                                <span
                                    class="bg-white/95
                                           backdrop-blur
                                           text-slate-900
                                           px-3.5
                                           py-2
                                           rounded-full
                                           text-[11px]
                                           font-black
                                           tracking-wide"
                                >

                                    {{ $property->status === 'sale'
                                        ? 'FOR SALE'
                                        : 'FOR RENT' }}

                                </span>

                            </div>


                            <!-- PROPERTY TYPE -->

                            <div
                                class="absolute
                                       top-5
                                       right-5"
                            >

                                <span
                                    class="bg-slate-950/75
                                           backdrop-blur
                                           text-white
                                           px-3.5
                                           py-2
                                           rounded-full
                                           text-[11px]
                                           font-bold"
                                >

                                    {{ ucfirst($property->property_type) }}

                                </span>

                            </div>


                            <!-- IMAGE COUNT -->

                            @if($property->images && $property->images->count())

                                <div
                                    class="absolute
                                           bottom-5
                                           right-5
                                           bg-black/60
                                           backdrop-blur
                                           text-white
                                           px-3
                                           py-2
                                           rounded-full
                                           text-xs
                                           font-semibold"
                                >

                                    📷 {{ $property->images->count() + 1 }}

                                </div>

                            @endif


                            <!-- PRICE -->

                            <div
                                class="absolute
                                       bottom-5
                                       left-5
                                       text-white"
                            >

                                <p
                                    class="text-2xl
                                          sm:text-3xl
                                          font-black
                                          tracking-tight"
                                >

                                    ₦{{ number_format($property->price) }}

                                </p>

                                @if($property->status === 'rent')

                                    <p
                                        class="text-xs
                                              text-white/70
                                              mt-1"
                                    >

                                        Rental property

                                    </p>

                                @endif

                            </div>

                        </div>

                    </a>


                    <!-- DETAILS -->

                    <div class="p-5 sm:p-6">


                        <h3
                            class="text-xl
                                   font-black
                                   tracking-tight
                                   truncate"
                        >

                            {{ $property->title }}

                        </h3>


                        <p
                            class="text-sm
                                  text-slate-500
                                  mt-2
                                  truncate"
                        >

                            📍 {{ $property->location }},
                            {{ $property->city }}

                        </p>


                        <!-- FEATURES -->

                        <div
                            class="flex
                                   flex-wrap
                                   gap-x-5
                                   gap-y-2
                                   mt-5
                                   pt-5
                                   border-t
                                   border-slate-100
                                   text-sm
                                   text-slate-500"
                        >

                            @if($property->bedrooms !== null)

                                <span>
                                    🛏 {{ $property->bedrooms }} beds
                                </span>

                            @endif


                            @if($property->bathrooms !== null)

                                <span>
                                    🚿 {{ $property->bathrooms }} baths
                                </span>

                            @endif


                            @if($property->area)

                                <span>
                                    📐 {{ $property->area }}m²
                                </span>

                            @endif

                        </div>


                        <!-- AGENT -->

                        @if($property->user)

                            <div
                                class="flex
                                       items-center
                                       justify-between
                                       gap-3
                                       mt-5"
                            >

                                <div
                                    class="flex
                                           items-center
                                           gap-3
                                           min-w-0"
                                >

                                    <div
                                        class="w-10
                                               h-10
                                               shrink-0
                                               rounded-full
                                               bg-slate-950
                                               text-white
                                               flex
                                               items-center
                                               justify-center
                                               font-black"
                                    >

                                        {{ strtoupper(substr($property->user->name, 0, 1)) }}

                                    </div>


                                    <div class="min-w-0">

                                        <p
                                            class="text-xs
                                                  text-slate-400"
                                        >

                                            Listed by

                                        </p>

                                        <p
                                            class="font-bold
                                                  text-sm
                                                  truncate"
                                        >

                                            {{ $property->user->name }}

                                        </p>

                                    </div>

                                </div>


                                @if($property->user->whatsapp_number)

                                    @php

                                        $whatsapp =
                                            preg_replace(
                                                '/[^0-9]/',
                                                '',
                                                $property->user->whatsapp_number
                                            );

                                    @endphp

                                    <a
                                        href="https://wa.me/{{ $whatsapp }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="shrink-0
                                               w-10
                                               h-10
                                               rounded-full
                                               bg-emerald-50
                                               text-emerald-600
                                               flex
                                               items-center
                                               justify-center
                                               hover:bg-emerald-500
                                               hover:text-white
                                               transition
                                               hover:scale-105"
                                        title="Contact on WhatsApp"
                                    >

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24"
                                            fill="currentColor"
                                            class="w-5 h-5"
                                        >

                                            <path
                                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.611-.916-2.206-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.262.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"
                                            />

                                            <path
                                                d="M20.52 3.449A11.82 11.82 0 0 0 12.045 0C5.495 0 .16 5.335.157 11.89c0 2.096.547 4.142 1.588 5.946L.057 24l6.304-1.654a11.933 11.933 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.89a11.82 11.82 0 0 0-3.422-8.455zM12.05 21.785h-.004a9.897 9.897 0 0 1-5.044-1.378l-.362-.215-3.741.982.999-3.648-.236-.374a9.897 9.897 0 0 1-1.516-5.262C2.149 6.41 6.57 1.99 12.05 1.99a9.9 9.9 0 0 1 7.05 2.925 9.9 9.9 0 0 1 2.92 7.055c-.003 5.48-4.425 9.9-9.97 9.815z"
                                            />

                                        </svg>

                                    </a>

                                @endif

                            </div>

                        @endif


                        <!-- BUTTON -->

                        <a
                            href="{{ route('properties.show', $property) }}"
                            class="group
                                   mt-6
                                   flex
                                   items-center
                                   justify-between
                                   bg-slate-950
                                   hover:bg-emerald-500
                                   text-white
                                   hover:text-slate-950
                                   rounded-2xl
                                   px-5
                                   py-4
                                   font-bold
                                   transition
                                   duration-300"
                        >

                            <span>
                                View property
                            </span>

                            <span
                                class="text-lg
                                       group-hover:translate-x-1
                                       transition"
                            >

                                →

                            </span>

                        </a>

                    </div>

                </article>

            @endforeach

        </div>


        <!-- PAGINATION -->

        <div class="mt-12">

            {{ $properties->links() }}

        </div>


    @else

        <!-- EMPTY -->

        <div
            class="bg-white
                   rounded-[32px]
                   border
                   border-slate-100
                   p-12
                   sm:p-20
                   text-center
                   soft-shadow"
        >

            <div
                class="w-20
                       h-20
                       rounded-3xl
                       bg-emerald-50
                       mx-auto
                       flex
                       items-center
                       justify-center
                       text-4xl
                       animate-float"
            >

                🏠

            </div>


            <h3
                class="text-2xl
                       sm:text-3xl
                       font-black
                       mt-7"
            >

                No properties found.

            </h3>


            <p
                class="text-slate-500
                       max-w-md
                       mx-auto
                       mt-3
                       leading-7"
            >

                We couldn't find a property matching
                your current search. Try another
                location or remove your filters.

            </p>


            <a
                href="{{ route('properties.index') }}"
                class="inline-flex
                       mt-7
                       bg-slate-950
                       text-white
                       px-7
                       py-3.5
                       rounded-xl
                       font-bold
                       hover:bg-emerald-500
                       hover:text-slate-950
                       transition"
            >

                View all properties

            </a>

        </div>

    @endif

</main>


<!-- ========================================================= -->
<!-- PREMIUM CTA -->
<!-- ========================================================= -->

<section class="px-4 sm:px-6 pb-16">

    <div
        class="max-w-7xl
               mx-auto
               relative
               overflow-hidden
               rounded-[32px]
               sm:rounded-[40px]
               bg-slate-950
               text-white
               p-8
               sm:p-12
               lg:p-16"
    >

        <div
            class="absolute
                   -right-24
                   -top-24
                   w-80
                   h-80
                   rounded-full
                   bg-emerald-400/10
                   blur-2xl
                   animate-float"
        ></div>


        <div
            class="absolute
                   -left-20
                   -bottom-32
                   w-72
                   h-72
                   rounded-full
                   bg-emerald-500/10
                   blur-3xl"
        ></div>


        <div
            class="relative
                   z-10
                   max-w-2xl"
        >

            <p
                class="text-emerald-400
                       text-xs
                       font-black
                       uppercase
                       tracking-[.2em]"
            >

                Own property? List it with us.

            </p>


            <h2
                class="text-3xl
                       sm:text-4xl
                       lg:text-5xl
                       font-black
                       tracking-tight
                       mt-3"
            >

                Have a property
                to showcase?

            </h2>


            <p
                class="text-slate-400
                       mt-5
                       leading-7"
            >

                Agents and developers can list their
                properties on Wally Comfortthome Enterprise
                and connect directly with interested buyers.

            </p>


            @auth

                @if(in_array(auth()->user()->role, ['agent', 'developer']))

                    <a
                        href="{{ route('properties.create') }}"
                        class="inline-flex
                               items-center
                               gap-3
                               mt-7
                               bg-emerald-400
                               text-slate-950
                               px-7
                               py-4
                               rounded-2xl
                               font-black
                               hover:bg-emerald-300
                               hover:-translate-y-1
                               transition"
                    >

                        List your property

                        <span>→</span>

                    </a>

                @else

                    <a
                        href="{{ route('properties.index') }}"
                        class="inline-flex
                               items-center
                               gap-3
                               mt-7
                               bg-white
                               text-slate-950
                               px-7
                               py-4
                               rounded-2xl
                               font-black
                               hover:bg-emerald-400
                               transition"
                    >

                        Explore properties

                        <span>→</span>

                    </a>

                @endif

            @else

                <a
                    href="{{ route('register') }}"
                    class="inline-flex
                           items-center
                           gap-3
                           mt-7
                           bg-emerald-400
                           text-slate-950
                           px-7
                           py-4
                           rounded-2xl
                           font-black
                           hover:bg-emerald-300
                           hover:-translate-y-1
                           transition"
                >

                    Create an account

                    <span>→</span>

                </a>

            @endauth

        </div>

    </div>

</section>


<!-- ========================================================= -->
<!-- FOOTER -->
<!-- ========================================================= -->

<footer
    class="bg-slate-950
           text-white"
>

    <div
        class="max-w-7xl
               mx-auto
               px-4
               sm:px-6
               lg:px-8
               py-12
               sm:py-14"
    >

        <div
            class="grid
                   md:grid-cols-3
                   gap-10"
        >

            <!-- BRAND -->

            <div>

                <div
                    class="flex
                           items-center
                           gap-3"
                >

                    <div
                        class="w-10
                               h-10
                               rounded-xl
                               bg-emerald-400
                               text-slate-950
                               flex
                               items-center
                               justify-center
                               font-black"
                    >

                        W

                    </div>


                    <div>

                        <p
                            class="font-black
                                  text-lg"
                        >

                            Wally Comfortthome

                        </p>

                        <p
                            class="text-xs
                                  text-emerald-400
                                  uppercase
                                  tracking-widest"
                        >

                            Enterprise

                        </p>

                    </div>

                </div>


                <p
                    class="text-slate-500
                          text-sm
                          leading-6
                          mt-5
                          max-w-sm"
                >

                    A modern platform for discovering
                    properties and connecting buyers with
                    trusted agents and developers.

                </p>

            </div>


            <!-- NAV -->

            <div>

                <p
                    class="font-bold
                          text-sm
                          mb-4"
                >

                    Explore

                </p>


                <div
                    class="space-y-3
                           text-sm
                           text-slate-500"
                >

                    <a
                        href="{{ route('home') }}"
                        class="block hover:text-white transition"
                    >

                        Home

                    </a>


                    <a
                        href="{{ route('properties.index') }}"
                        class="block hover:text-white transition"
                    >

                        Properties

                    </a>


                    @auth

                        <a
                            href="{{ route('dashboard') }}"
                            class="block hover:text-white transition"
                        >

                            Dashboard

                        </a>

                    @endauth

                </div>

            </div>


            <!-- CONTACT -->

            <div>

                <p
                    class="font-bold
                          text-sm
                          mb-4"
                >

                    Wally Comfortthome

                </p>


                <p
                    class="text-slate-500
                          text-sm
                          leading-6"
                >

                    Find a place.
                    Connect with the right person.
                    Make your next move.

                </p>

            </div>

        </div>


        <div
            class="border-t
                   border-white/10
                   mt-10
                   pt-6
                   flex
                   flex-col
                   sm:flex-row
                   sm:items-center
                   sm:justify-between
                   gap-3"
        >

            <p
                class="text-xs
                      text-slate-600"
            >

                © {{ date('Y') }}
                Wally Comfortthome Enterprise.
                All rights reserved.

            </p>


            <p
                class="text-xs
                      text-slate-600"
            >

                Property marketplace & discovery platform

            </p>

        </div>

    </div>

</footer>


<!-- ========================================================= -->
<!-- SCROLL ANIMATION -->
<!-- ========================================================= -->

<script>

    const observer = new IntersectionObserver(

        entries => {

            entries.forEach(entry => {

                if (entry.isIntersecting) {

                    entry.target.style.opacity = '1';

                    entry.target.style.transform =
                        'translateY(0)';

                    observer.unobserve(entry.target);

                }

            });

        },

        {
            threshold: 0.08
        }

    );


    document
        .querySelectorAll('.property-card')
        .forEach((card, index) => {

            card.style.opacity = '0';

            card.style.transform =
                'translateY(30px)';

            card.style.transitionDelay =
                `${Math.min(index * 80, 480)}ms`;

            observer.observe(card);

        });

</script>


</body>
</html>