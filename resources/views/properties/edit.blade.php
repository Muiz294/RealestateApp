<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Property — Wally Comfortthome Enterprise</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'fade-up': 'fadeUp 0.7s ease-out forwards',
                        'fade-in': 'fadeIn 0.8s ease-out forwards',
                    },
                    keyframes: {
                        fadeUp: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateY(20px)'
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
                        }
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet"
    >
</head>

<body class="bg-[#f6f7f5] text-slate-900 font-sans">

    <!-- NAVBAR -->
    <nav class="bg-[#101714] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="h-20 flex items-center justify-between">

                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center font-bold text-lg">
                        W
                    </div>

                    <div>
                        <div class="font-semibold tracking-wide">
                            Wally Comfortthome
                        </div>

                        <div class="text-xs text-slate-400">
                            Enterprise
                        </div>
                    </div>
                </a>

                <div class="flex items-center gap-3 sm:gap-6 text-sm">

                    <a
                        href="{{ route('properties.index') }}"
                        class="text-slate-300 hover:text-white transition"
                    >
                        Properties
                    </a>

                    <a
                        href="{{ route('dashboard') }}"
                        class="text-slate-300 hover:text-white transition"
                    >
                        Dashboard
                    </a>

                </div>

            </div>
        </div>
    </nav>


    <!-- PAGE HEADER -->
    <section class="relative overflow-hidden bg-[#101714] text-white">

        <div class="absolute inset-0 opacity-20">
            <img
                src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1800&q=80"
                class="w-full h-full object-cover"
                alt=""
            >
        </div>

        <div class="absolute inset-0 bg-gradient-to-r from-[#101714] via-[#101714]/95 to-[#101714]/70"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

            <div class="max-w-3xl animate-fade-up">

                <p class="text-emerald-400 uppercase tracking-[0.25em] text-xs font-semibold mb-4">
                    Property Management
                </p>

                <h1
                    class="text-4xl sm:text-5xl font-semibold tracking-tight"
                    style="font-family: 'Playfair Display', serif;"
                >
                    Edit Property
                </h1>

                <p class="mt-5 text-slate-300 text-base sm:text-lg">
                    Update the information for
                    <span class="text-white font-medium">
                        {{ $property->title }}
                    </span>
                </p>

            </div>

        </div>
    </section>


    <!-- FORM AREA -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">

        <!-- VALIDATION ERRORS -->
        @if ($errors->any())
            <div class="mb-8 rounded-2xl border border-red-200 bg-red-50 p-5">

                <div class="flex gap-3">

                    <div class="text-red-500 text-xl">
                        !
                    </div>

                    <div>
                        <h3 class="font-semibold text-red-800">
                            Please correct the following:
                        </h3>

                        <ul class="mt-2 list-disc list-inside text-sm text-red-700 space-y-1">

                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>
                    </div>

                </div>

            </div>
        @endif


        <form
            action="{{ route('properties.update', $property) }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-8"
        >

            @csrf
            @method('PUT')


            <!-- BASIC INFORMATION -->
            <section class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">

                <div class="px-6 sm:px-8 py-6 border-b border-slate-100">

                    <p class="text-xs uppercase tracking-[0.2em] text-emerald-600 font-semibold">
                        Step 01
                    </p>

                    <h2 class="text-2xl font-semibold mt-2">
                        Property Information
                    </h2>

                    <p class="text-slate-500 text-sm mt-1">
                        Update the main information about your property.
                    </p>

                </div>


                <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- TITLE -->
                    <div class="md:col-span-2">

                        <label class="block text-sm font-semibold mb-2">
                            Property Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ old('title', $property->title) }}"
                            required
                            placeholder="e.g. Modern 4 Bedroom Duplex"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3.5 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition"
                        >

                    </div>


                    <!-- DESCRIPTION -->
                    <div class="md:col-span-2">

                        <label class="block text-sm font-semibold mb-2">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="6"
                            required
                            placeholder="Describe the property..."
                            class="w-full rounded-xl border border-slate-300 px-4 py-3.5 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition resize-none"
                        >{{ old('description', $property->description) }}</textarea>

                    </div>


                    <!-- PRICE -->
                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            Price
                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                ₦
                            </span>

                            <input
                                type="number"
                                name="price"
                                value="{{ old('price', $property->price) }}"
                                required
                                min="0"
                                step="0.01"
                                class="w-full rounded-xl border border-slate-300 pl-10 pr-4 py-3.5 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition"
                            >

                        </div>

                    </div>


                    <!-- STATUS -->
                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            Property Status
                        </label>

                        <select
                            name="status"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3.5 bg-white outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition"
                        >

                            <option value="sale"
                                {{ old('status', $property->status) === 'sale' ? 'selected' : '' }}>
                                For Sale
                            </option>

                            <option value="rent"
                                {{ old('status', $property->status) === 'rent' ? 'selected' : '' }}>
                                For Rent
                            </option>

                        </select>

                    </div>


                    <!-- PROPERTY TYPE -->
                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            Property Type
                        </label>

                        <select
                            name="property_type"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3.5 bg-white outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition"
                        >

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
                                    {{ old('property_type', $property->property_type) === $value ? 'selected' : '' }}
                                >
                                    {{ $label }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- BEDROOMS -->
                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            Bedrooms
                        </label>

                        <input
                            type="number"
                            name="bedrooms"
                            value="{{ old('bedrooms', $property->bedrooms) }}"
                            min="0"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3.5 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition"
                        >

                    </div>


                    <!-- BATHROOMS -->
                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            Bathrooms
                        </label>

                        <input
                            type="number"
                            name="bathrooms"
                            value="{{ old('bathrooms', $property->bathrooms) }}"
                            min="0"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3.5 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition"
                        >

                    </div>


                    <!-- AREA -->
                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            Property Area
                        </label>

                        <div class="relative">

                            <input
                                type="number"
                                name="area"
                                value="{{ old('area', $property->area) }}"
                                min="0"
                                step="0.01"
                                placeholder="e.g. 450"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3.5 pr-16 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition"
                            >

                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm text-slate-400">
                                m²
                            </span>

                        </div>

                    </div>

                </div>

            </section>


            <!-- LOCATION -->
            <section class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">

                <div class="px-6 sm:px-8 py-6 border-b border-slate-100">

                    <p class="text-xs uppercase tracking-[0.2em] text-emerald-600 font-semibold">
                        Step 02
                    </p>

                    <h2 class="text-2xl font-semibold mt-2">
                        Location
                    </h2>

                    <p class="text-slate-500 text-sm mt-1">
                        Update where the property is located.
                    </p>

                </div>


                <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- LOCATION -->
                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            Address / Location
                        </label>

                        <input
                            type="text"
                            name="location"
                            value="{{ old('location', $property->location) }}"
                            required
                            placeholder="e.g. Lekki Phase 1"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3.5 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition"
                        >

                    </div>


                    <!-- CITY -->
                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            City
                        </label>

                        <input
                            type="text"
                            name="city"
                            value="{{ old('city', $property->city) }}"
                            required
                            placeholder="e.g. Lagos"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3.5 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition"
                        >

                    </div>


                    <!-- STATE -->
                    <div>

                        <label class="block text-sm font-semibold mb-2">
                            State
                        </label>

                        <input
                            type="text"
                            name="state"
                            value="{{ old('state', $property->state) }}"
                            required
                            placeholder="e.g. Lagos State"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3.5 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition"
                        >

                    </div>

                </div>

            </section>


            <!-- CURRENT IMAGE -->
            <section class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">

                <div class="px-6 sm:px-8 py-6 border-b border-slate-100">

                    <p class="text-xs uppercase tracking-[0.2em] text-emerald-600 font-semibold">
                        Step 03
                    </p>

                    <h2 class="text-2xl font-semibold mt-2">
                        Property Image
                    </h2>

                    <p class="text-slate-500 text-sm mt-1">
                        Your current featured image is shown below.
                    </p>

                </div>


                <div class="p-6 sm:p-8">

                    @if($property->featured_image)

                        <div class="max-w-xl">

                            <div class="aspect-video rounded-2xl overflow-hidden bg-slate-100">

                                <img
                                    src="{{ asset('storage/' . $property->featured_image) }}"
                                    alt="{{ $property->title }}"
                                    class="w-full h-full object-cover"
                                >

                            </div>

                            <p class="text-xs text-slate-400 mt-3">
                                Current featured image
                            </p>

                        </div>

                    @else

                        <div class="rounded-2xl bg-slate-50 border border-dashed border-slate-300 p-10 text-center">

                            <p class="text-slate-500">
                                No featured image has been uploaded.
                            </p>

                        </div>

                    @endif

                </div>

            </section>


            <!-- ACTIONS -->
            <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-4 pt-2">

                <a
                    href="{{ route('properties.show', $property) }}"
                    class="w-full sm:w-auto text-center px-7 py-3.5 rounded-xl border border-slate-300 bg-white font-semibold text-slate-700 hover:bg-slate-50 transition"
                >
                    Cancel
                </a>


                <button
                    type="submit"
                    class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-[#101714] text-white font-semibold hover:bg-emerald-700 transition shadow-lg shadow-slate-900/10"
                >
                    Save Changes
                </button>

            </div>

        </form>

    </main>


    <!-- FOOTER -->
    <footer class="bg-[#101714] text-white mt-10">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <div class="flex flex-col sm:flex-row justify-between gap-6">

                <div>
                    <h3 class="font-semibold">
                        Wally Comfortthome Enterprise
                    </h3>

                    <p class="text-sm text-slate-400 mt-2">
                        Premium property solutions.
                    </p>
                </div>

                <p class="text-sm text-slate-500">
                    © {{ date('Y') }} Wally Comfortthome Enterprise
                </p>

            </div>

        </div>

    </footer>

</body>
</html>