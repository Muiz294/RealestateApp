<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ $property->title }} — Wally Comfortthome Enterprise
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet"
    >

    <style>

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #f5f6f4;
        }

        .slider-track {
            transition: transform 500ms cubic-bezier(.22,.61,.36,1);
        }

        .thumbnail-active {
            outline: 2px solid #10b981;
            outline-offset: 3px;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            scrollbar-width: none;
        }

    </style>

</head>


<body class="font-sans text-slate-900">


<!-- ========================================================= -->
<!-- NAVBAR -->
<!-- ========================================================= -->

<nav class="bg-[#0b120f] text-white">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="min-h-[78px] flex items-center justify-between gap-5">

            <!-- BRAND -->

            <a
                href="{{ route('home') }}"
                class="flex items-center gap-3"
            >

                <div
                    class="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center font-bold text-lg"
                >
                    W
                </div>

                <div>

                    <div class="font-semibold tracking-wide">
                        Wally Comfortthome
                    </div>

                    <div class="text-[10px] uppercase tracking-[0.2em] text-slate-500">
                        Enterprise
                    </div>

                </div>

            </a>


            <!-- NAV -->

            <div class="flex items-center gap-4 sm:gap-7 text-sm">

                <a
                    href="{{ route('properties.index') }}"
                    class="text-slate-300 hover:text-white transition"
                >
                    Properties
                </a>

                @auth

                    <a
                        href="{{ route('dashboard') }}"
                        class="text-slate-300 hover:text-white transition"
                    >
                        Dashboard
                    </a>

                @else

                    <a
                        href="{{ route('login') }}"
                        class="text-slate-300 hover:text-white transition"
                    >
                        Login
                    </a>

                @endauth

            </div>

        </div>

    </div>

</nav>



<!-- ========================================================= -->
<!-- BREADCRUMB -->
<!-- ========================================================= -->

<div class="bg-white border-b border-slate-200">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="py-4 flex items-center gap-2 text-sm text-slate-500">

            <a
                href="{{ route('properties.index') }}"
                class="hover:text-emerald-600 transition"
            >
                Properties
            </a>

            <span>/</span>

            <span class="truncate text-slate-800">
                {{ $property->title }}
            </span>

        </div>

    </div>

</div>



@php

    /*
    |--------------------------------------------------------------------------
    | BUILD IMAGE ARRAY
    |--------------------------------------------------------------------------
    |
    | We combine featured_image + property gallery images.
    | If featured_image doesn't exist, gallery images are still used.
    |
    */

    $propertyImages = collect();

    if ($property->featured_image) {
        $propertyImages->push($property->featured_image);
    }

    if ($property->images) {

        foreach ($property->images as $galleryImage) {

            if ($galleryImage->image) {

                if (!$propertyImages->contains($galleryImage->image)) {
                    $propertyImages->push($galleryImage->image);
                }

            }

        }

    }

@endphp



<!-- ========================================================= -->
<!-- MAIN -->
<!-- ========================================================= -->

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">


    <!-- ===================================================== -->
    <!-- PROPERTY HEADER -->
    <!-- ===================================================== -->

    <section>

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">


            <!-- LEFT -->

            <div class="max-w-4xl">

                <div class="flex flex-wrap items-center gap-2 mb-5">

                    <span
                        class="px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold uppercase tracking-wide"
                    >
                        {{ ucfirst($property->status) }}
                    </span>

                    <span
                        class="px-3 py-1.5 rounded-full bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wide"
                    >
                        {{ ucfirst($property->property_type) }}
                    </span>

                    @if($property->featured)

                        <span
                            class="px-3 py-1.5 rounded-full bg-amber-100 text-amber-700 text-xs font-bold uppercase tracking-wide"
                        >
                            Featured
                        </span>

                    @endif

                </div>


                <h1
                    class="font-display text-4xl sm:text-5xl lg:text-[4.3rem] leading-[1.05] font-semibold tracking-tight"
                >
                    {{ $property->title }}
                </h1>


                <div class="flex items-start gap-2 mt-5 text-slate-500">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5 mt-0.5 text-emerald-600 shrink-0"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                        />

                    </svg>

                    <span>
                        {{ $property->location }},
                        {{ $property->city }},
                        {{ $property->state }}
                    </span>

                </div>

            </div>


            <!-- PRICE -->

            <div class="lg:text-right">

                <p class="text-sm text-slate-500 mb-1">
                    {{ $property->status === 'rent' ? 'Rental Price' : 'Property Price' }}
                </p>

                <p class="text-3xl sm:text-4xl font-bold tracking-tight">
                    ₦{{ number_format($property->price) }}
                </p>

                @if($property->status === 'rent')

                    <p class="text-sm text-slate-400 mt-1">
                        Rental period
                    </p>

                @endif

            </div>

        </div>

    </section>



    <!-- ========================================================= -->
    <!-- IMAGE SLIDER -->
    <!-- ========================================================= -->

    <section class="mt-10">


        @if($propertyImages->count() > 0)

            <!-- SLIDER -->

            <div
                id="propertySlider"
                class="relative overflow-hidden rounded-[28px] bg-[#101714] group"
            >

                <!-- TRACK -->

                <div
                    id="sliderTrack"
                    class="slider-track flex"
                >

                    @foreach($propertyImages as $image)

                        <div
                            class="min-w-full relative aspect-[16/9] sm:aspect-[16/8]"
                        >

                            <img
                                src="{{ asset('storage/' . $image) }}"
                                alt="{{ $property->title }}"
                                class="absolute inset-0 w-full h-full object-cover"
                            >


                            <!-- IMAGE OVERLAY -->

                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/10 pointer-events-none"
                            ></div>


                            <!-- LOCATION -->

                            <div class="absolute left-5 sm:left-8 bottom-5 sm:bottom-7 text-white">

                                <p class="text-sm sm:text-base font-medium">
                                    {{ $property->location }}
                                </p>

                                <p class="text-xs sm:text-sm text-white/70 mt-1">
                                    {{ $property->city }}, {{ $property->state }}
                                </p>

                            </div>

                        </div>

                    @endforeach

                </div>



                <!-- PREVIOUS BUTTON -->

                @if($propertyImages->count() > 1)

                    <button
                        id="prevButton"
                        type="button"
                        class="absolute left-4 sm:left-6 top-1/2 -translate-y-1/2 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white/90 hover:bg-white text-slate-900 flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition"
                        aria-label="Previous image"
                    >

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 19l-7-7 7-7"
                            />

                        </svg>

                    </button>



                    <!-- NEXT BUTTON -->

                    <button
                        id="nextButton"
                        type="button"
                        class="absolute right-4 sm:right-6 top-1/2 -translate-y-1/2 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white/90 hover:bg-white text-slate-900 flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition"
                        aria-label="Next image"
                    >

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 5l7 7-7 7"
                            />

                        </svg>

                    </button>

                @endif



                <!-- IMAGE COUNTER -->

                @if($propertyImages->count() > 1)

                    <div
                        class="absolute top-5 right-5 sm:top-7 sm:right-7 px-3 py-1.5 rounded-full bg-black/50 text-white text-xs font-medium backdrop-blur"
                    >

                        <span id="currentImage">
                            1
                        </span>

                        /
                        {{ $propertyImages->count() }}

                    </div>

                @endif

            </div>



            <!-- THUMBNAILS -->

            @if($propertyImages->count() > 1)

                <div
                    class="mt-4 flex gap-3 overflow-x-auto hide-scrollbar pb-2"
                    id="thumbnailContainer"
                >

                    @foreach($propertyImages as $index => $image)

                        <button
                            type="button"
                            data-index="{{ $index }}"
                            class="thumbnail {{ $index === 0 ? 'thumbnail-active' : '' }} shrink-0 w-24 h-16 sm:w-32 sm:h-20 rounded-xl overflow-hidden bg-slate-200"
                        >

                            <img
                                src="{{ asset('storage/' . $image) }}"
                                alt="Property image {{ $index + 1 }}"
                                class="w-full h-full object-cover"
                            >

                        </button>

                    @endforeach

                </div>

            @endif


        @else

            <!-- NO IMAGE -->

            <div
                class="rounded-[28px] bg-slate-200 aspect-[16/8] flex items-center justify-center"
            >

                <div class="text-center text-slate-400">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-14 h-14 mx-auto mb-3"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            d="M3 16l5-5 4 4 3-3 6 6M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                        />

                    </svg>

                    <p>
                        No property images available
                    </p>

                </div>

            </div>

        @endif

    </section>



    <!-- ========================================================= -->
    <!-- PROPERTY CONTENT -->
    <!-- ========================================================= -->

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-10">


        <!-- ===================================================== -->
        <!-- MAIN CONTENT -->
        <!-- ===================================================== -->

        <div class="lg:col-span-2 space-y-8">


            <!-- PROPERTY DETAILS -->

            <section
                class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8"
            >

                <p class="text-xs uppercase tracking-[0.2em] text-emerald-600 font-bold">
                    Property Overview
                </p>

                <h2 class="font-display text-2xl sm:text-3xl font-semibold mt-2 mb-7">
                    Everything you need to know
                </h2>


                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">


                    <!-- BEDROOMS -->

                    <div class="border border-slate-200 rounded-2xl p-5">

                        <p class="text-sm text-slate-400">
                            Bedrooms
                        </p>

                        <p class="text-2xl font-bold mt-2">
                            {{ $property->bedrooms ?? '—' }}
                        </p>

                    </div>


                    <!-- BATHROOMS -->

                    <div class="border border-slate-200 rounded-2xl p-5">

                        <p class="text-sm text-slate-400">
                            Bathrooms
                        </p>

                        <p class="text-2xl font-bold mt-2">
                            {{ $property->bathrooms ?? '—' }}
                        </p>

                    </div>


                    <!-- AREA -->

                    <div class="border border-slate-200 rounded-2xl p-5">

                        <p class="text-sm text-slate-400">
                            Area
                        </p>

                        <p class="text-2xl font-bold mt-2">
                            {{ $property->area ? number_format($property->area) : '—' }}
                        </p>

                        @if($property->area)

                            <p class="text-xs text-slate-400 mt-1">
                                m²
                            </p>

                        @endif

                    </div>


                    <!-- TYPE -->

                    <div class="border border-slate-200 rounded-2xl p-5">

                        <p class="text-sm text-slate-400">
                            Type
                        </p>

                        <p class="text-lg font-bold mt-2 capitalize">
                            {{ $property->property_type }}
                        </p>

                    </div>

                </div>

            </section>



            <!-- DESCRIPTION -->

            <section
                class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8"
            >

                <p class="text-xs uppercase tracking-[0.2em] text-emerald-600 font-bold">
                    Description
                </p>

                <h2 class="font-display text-2xl sm:text-3xl font-semibold mt-2 mb-6">
                    About this property
                </h2>

                <div class="text-slate-600 leading-8 whitespace-pre-line">
                    {{ $property->description }}
                </div>

            </section>



            <!-- LOCATION -->

            <section
                class="relative overflow-hidden rounded-3xl bg-[#101714] text-white p-6 sm:p-8"
            >

                <div class="relative z-10">

                    <p class="text-xs uppercase tracking-[0.2em] text-emerald-400 font-bold">
                        Location
                    </p>

                    <h2 class="font-display text-2xl sm:text-3xl font-semibold mt-2">
                        Property Location
                    </h2>


                    <div class="mt-7 flex gap-4">

                        <div
                            class="w-11 h-11 shrink-0 rounded-xl bg-emerald-500/10 flex items-center justify-center"
                        >

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5 text-emerald-400"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                                />

                            </svg>

                        </div>


                        <div>

                            <p class="font-semibold text-lg">
                                {{ $property->location }}
                            </p>

                            <p class="text-slate-400 mt-1">
                                {{ $property->city }},
                                {{ $property->state }}
                            </p>

                        </div>

                    </div>

                </div>


                <div
                    class="absolute -right-24 -bottom-32 w-80 h-80 bg-emerald-500/10 rounded-full blur-3xl"
                ></div>

            </section>



            <!-- ================================================= -->
            <!-- OWNER MANAGEMENT -->
            <!-- ================================================= -->

            @auth

                @if(auth()->id() === $property->user_id)

                    <section
                        class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8"
                    >

                        <p class="text-xs uppercase tracking-[0.2em] text-emerald-600 font-bold">
                            Listing Management
                        </p>

                        <h2 class="font-display text-2xl font-semibold mt-2">
                            Manage this property
                        </h2>

                        <p class="text-sm text-slate-500 mt-2 mb-6">
                            Update your property information or remove this listing.
                        </p>


                        <div class="flex flex-col sm:flex-row gap-3">


                            <!-- EDIT -->

                            <a
                                href="{{ route('properties.edit', $property) }}"
                                class="flex-1 inline-flex items-center justify-center gap-2 rounded-xl bg-[#101714] text-white px-5 py-3.5 font-semibold hover:bg-emerald-700 transition"
                            >

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1-9.5-9.5z"
                                    />

                                </svg>

                                Edit Property

                            </a>


                            <!-- DELETE -->

                            <form
                                action="{{ route('properties.destroy', $property) }}"
                                method="POST"
                                class="flex-1"
                                onsubmit="return confirm('Are you sure you want to delete this property? This action cannot be undone.');"
                            >

                                @csrf

                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 text-red-600 px-5 py-3.5 font-semibold hover:bg-red-600 hover:text-white transition"
                                >

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                        />

                                    </svg>

                                    Delete Property

                                </button>

                            </form>

                        </div>

                    </section>

                @endif

            @endauth

        </div>



        <!-- ===================================================== -->
        <!-- SIDEBAR -->
        <!-- ===================================================== -->

        <aside class="space-y-6">


            <!-- ================================================= -->
            <!-- OWNER -->
            <!-- ================================================= -->

            <section
                class="bg-white rounded-3xl border border-slate-200 p-6 lg:sticky lg:top-6"
            >

                <p class="text-xs uppercase tracking-[0.2em] text-emerald-600 font-bold">
                    Listed By
                </p>


                <div class="flex items-center gap-4 mt-5">

                    <div
                        class="w-14 h-14 rounded-2xl bg-[#101714] text-white flex items-center justify-center text-xl font-bold"
                    >

                        {{ strtoupper(substr($property->user->name ?? 'U', 0, 1)) }}

                    </div>


                    <div>

                        <h3 class="font-semibold text-lg">
                            {{ $property->user->name ?? 'Property Owner' }}
                        </h3>

                        <p class="text-sm text-slate-500 capitalize">
                            {{ $property->user->role ?? 'Agent' }}
                        </p>

                    </div>

                </div>


                <div class="mt-6 pt-6 border-t border-slate-100">

                    <p class="text-sm text-slate-500 mb-4">
                        Interested in this property?
                    </p>


                    @if(!empty($property->user->whatsapp_number))

                        @php

                            $whatsapp = preg_replace(
                                '/[^0-9]/',
                                '',
                                $property->user->whatsapp_number
                            );

                            if (str_starts_with($whatsapp, '0')) {
                                $whatsapp = '234' . substr($whatsapp, 1);
                            }

                        @endphp


                        <a
                            href="https://wa.me/{{ $whatsapp }}"
                            target="_blank"
                            rel="noopener"
                            class="w-full flex items-center justify-center gap-3 rounded-xl bg-[#25D366] text-white py-3.5 font-semibold hover:brightness-95 transition"
                        >

                            <span class="text-lg">
                                WhatsApp
                            </span>

                            Contact Owner

                        </a>

                    @else

                        <div
                            class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-sm text-slate-500"
                        >
                            WhatsApp contact is not available.
                        </div>

                    @endif

                </div>


                <!-- FAVORITE -->

                @auth

                    <form
                        action="{{ route('favorites.toggle', $property) }}"
                        method="POST"
                        class="mt-3"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="w-full flex items-center justify-center gap-2 rounded-xl border border-slate-300 py-3.5 font-semibold text-slate-700 hover:border-emerald-500 hover:text-emerald-600 transition"
                        >

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 000-7.78z"
                                />

                            </svg>

                            Save Property

                        </button>

                    </form>

                @endauth

            </section>



            <!-- ================================================= -->
            <!-- INQUIRY -->
            <!-- ================================================= -->

            @auth

                <section
                    class="bg-white rounded-3xl border border-slate-200 p-6"
                >

                    <p class="text-xs uppercase tracking-[0.2em] text-emerald-600 font-bold">
                        Contact
                    </p>

                    <h2 class="font-display text-2xl font-semibold mt-2">
                        Send an Inquiry
                    </h2>

                    <p class="text-sm text-slate-500 leading-6 mt-2">
                        Have a question about this property? Send a message to the listing owner.
                    </p>


                    <form
                        action="{{ route('properties.inquiries.store', $property) }}"
                        method="POST"
                        class="mt-6"
                    >

                        @csrf

                        <textarea
                            name="message"
                            rows="5"
                            required
                            placeholder="I'm interested in this property..."
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none resize-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                        >{{ old('message') }}</textarea>


                        <button
                            type="submit"
                            class="w-full mt-3 rounded-xl bg-[#101714] text-white py-3.5 font-semibold hover:bg-emerald-700 transition"
                        >
                            Send Inquiry
                        </button>

                    </form>

                </section>

            @else

                <section
                    class="bg-[#101714] text-white rounded-3xl p-6"
                >

                    <p class="text-sm text-slate-400">
                        Interested in this property?
                    </p>

                    <h2 class="font-display text-2xl font-semibold mt-2">
                        Sign in to contact the owner.
                    </h2>

                    <a
                        href="{{ route('login') }}"
                        class="block text-center mt-6 rounded-xl bg-emerald-500 py-3.5 font-semibold hover:bg-emerald-400 transition"
                    >
                        Sign In
                    </a>

                </section>

            @endauth

        </aside>

    </div>



    <!-- ========================================================= -->
    <!-- SIMILAR PROPERTIES -->
    <!-- ========================================================= -->

    @if(isset($similarProperties) && $similarProperties->count())

        <section class="mt-16 sm:mt-20">

            <div class="mb-8">

                <p class="text-xs uppercase tracking-[0.2em] text-emerald-600 font-bold">
                    You may also like
                </p>

                <h2 class="font-display text-3xl sm:text-4xl font-semibold mt-2">
                    Similar Properties
                </h2>

            </div>


            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach($similarProperties as $similar)

                    <article
                        class="group bg-white rounded-3xl overflow-hidden border border-slate-200 hover:shadow-xl transition duration-500"
                    >

                        <div class="aspect-[4/3] overflow-hidden bg-slate-200">

                            @if($similar->featured_image)

                                <img
                                    src="{{ asset('storage/' . $similar->featured_image) }}"
                                    alt="{{ $similar->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                                >

                            @else

                                <div class="w-full h-full flex items-center justify-center text-slate-400">
                                    No Image
                                </div>

                            @endif

                        </div>


                        <div class="p-5">

                            <p class="text-emerald-600 font-bold text-lg">
                                ₦{{ number_format($similar->price) }}
                            </p>

                            <h3 class="font-semibold text-lg mt-2">
                                {{ $similar->title }}
                            </h3>

                            <p class="text-sm text-slate-500 mt-2">
                                {{ $similar->location }},
                                {{ $similar->city }}
                            </p>


                            <a
                                href="{{ route('properties.show', $similar) }}"
                                class="block mt-5 pt-4 border-t border-slate-100 text-sm font-semibold hover:text-emerald-600 transition"
                            >
                                View Property →
                            </a>

                        </div>

                    </article>

                @endforeach

            </div>

        </section>

    @endif

</main>



<!-- ========================================================= -->
<!-- FOOTER -->
<!-- ========================================================= -->

<footer class="bg-[#0b120f] text-white mt-20">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <div class="flex flex-col sm:flex-row justify-between gap-6">

            <div>

                <div class="flex items-center gap-3">

                    <div
                        class="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center font-bold"
                    >
                        W
                    </div>

                    <div>

                        <p class="font-semibold">
                            Wally Comfortthome
                        </p>

                        <p class="text-[10px] uppercase tracking-widest text-slate-500">
                            Enterprise
                        </p>

                    </div>

                </div>

                <p class="text-sm text-slate-400 mt-4">
                    Premium property solutions.
                </p>

            </div>


            <div class="text-sm text-slate-500 sm:text-right">

                <p>
                    © {{ date('Y') }} Wally Comfortthome Enterprise.
                </p>

                <p class="mt-1">
                    All rights reserved.
                </p>

            </div>

        </div>

    </div>

</footer>



<!-- ========================================================= -->
<!-- SLIDER JAVASCRIPT -->
<!-- ========================================================= -->

@if($propertyImages->count() > 1)

<script>

    const track = document.getElementById('sliderTrack');

    const nextButton = document.getElementById('nextButton');

    const prevButton = document.getElementById('prevButton');

    const currentImage = document.getElementById('currentImage');

    const thumbnails = document.querySelectorAll('.thumbnail');

    const slider = document.getElementById('propertySlider');

    const totalImages = {{ $propertyImages->count() }};

    let currentIndex = 0;

    let autoSlide;


    /*
    |--------------------------------------------------------------------------
    | SHOW IMAGE
    |--------------------------------------------------------------------------
    */

    function showImage(index) {

        if (index >= totalImages) {
            currentIndex = 0;
        }

        else if (index < 0) {
            currentIndex = totalImages - 1;
        }

        else {
            currentIndex = index;
        }


        track.style.transform =
            `translateX(-${currentIndex * 100}%)`;


        if (currentImage) {
            currentImage.textContent = currentIndex + 1;
        }


        thumbnails.forEach((thumbnail, index) => {

            thumbnail.classList.remove('thumbnail-active');

            if (index === currentIndex) {
                thumbnail.classList.add('thumbnail-active');
            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | NEXT
    |--------------------------------------------------------------------------
    */

    nextButton.addEventListener('click', function () {

        showImage(currentIndex + 1);

        resetAutoSlide();

    });


    /*
    |--------------------------------------------------------------------------
    | PREVIOUS
    |--------------------------------------------------------------------------
    */

    prevButton.addEventListener('click', function () {

        showImage(currentIndex - 1);

        resetAutoSlide();

    });


    /*
    |--------------------------------------------------------------------------
    | THUMBNAILS
    |--------------------------------------------------------------------------
    */

    thumbnails.forEach((thumbnail) => {

        thumbnail.addEventListener('click', function () {

            const index = Number(
                this.dataset.index
            );

            showImage(index);

            resetAutoSlide();

        });

    });


    /*
    |--------------------------------------------------------------------------
    | AUTOMATIC SLIDE
    |--------------------------------------------------------------------------
    */

    function startAutoSlide() {

        autoSlide = setInterval(function () {

            showImage(currentIndex + 1);

        }, 5000);

    }


    function resetAutoSlide() {

        clearInterval(autoSlide);

        startAutoSlide();

    }


    /*
    |--------------------------------------------------------------------------
    | PAUSE WHEN MOUSE IS OVER IMAGE
    |--------------------------------------------------------------------------
    */

    slider.addEventListener('mouseenter', function () {

        clearInterval(autoSlide);

    });


    slider.addEventListener('mouseleave', function () {

        startAutoSlide();

    });


    /*
    |--------------------------------------------------------------------------
    | MOBILE SWIPE
    |--------------------------------------------------------------------------
    */

    let touchStartX = 0;

    let touchEndX = 0;


    slider.addEventListener('touchstart', function (event) {

        touchStartX =
            event.changedTouches[0].screenX;

    });


    slider.addEventListener('touchend', function (event) {

        touchEndX =
            event.changedTouches[0].screenX;


        const difference =
            touchStartX - touchEndX;


        if (Math.abs(difference) < 50) {
            return;
        }


        if (difference > 0) {

            showImage(currentIndex + 1);

        }

        else {

            showImage(currentIndex - 1);

        }


        resetAutoSlide();

    });


    /*
    |--------------------------------------------------------------------------
    | START
    |--------------------------------------------------------------------------
    */

    showImage(0);

    startAutoSlide();

</script>

@endif

</body>

</html>