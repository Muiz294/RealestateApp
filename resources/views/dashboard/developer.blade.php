<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Developer Dashboard — Muzzy.</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<nav class="bg-gray-950 text-white">

    <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

        <a href="{{ route('home') }}" class="text-2xl font-bold">
            Muzzy<span class="text-emerald-400">.</span>
        </a>

        <div class="flex items-center gap-6">

            <a href="{{ route('properties.index') }}"
               class="text-gray-300 hover:text-white">

                Properties

            </a>

            <span class="text-gray-300">
                {{ $user->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button class="text-red-400">
                    Logout
                </button>

            </form>

        </div>

    </div>

</nav>


<main class="max-w-7xl mx-auto px-6 py-10">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-10">

        <div>

            <p class="text-emerald-500 font-semibold">
                DEVELOPER DASHBOARD
            </p>

            <h1 class="text-4xl font-bold mt-2">
                Welcome, {{ $user->name }}
            </h1>

            <p class="text-gray-500 mt-2">
                Manage your developments and property listings.
            </p>

        </div>


        <a href="{{ route('properties.create') }}"
           class="bg-emerald-500 hover:bg-emerald-400 text-gray-950 font-bold px-6 py-4 rounded-xl">

            + List a Property

        </a>

    </div>


    <div class="grid md:grid-cols-2 gap-6 mb-10">

        <div class="bg-white rounded-3xl p-7 shadow-sm">

            <p class="text-gray-500">
                My Properties
            </p>

            <p class="text-4xl font-bold mt-2">
                {{ $propertyCount }}
            </p>

        </div>


        <div class="bg-white rounded-3xl p-7 shadow-sm">

            <p class="text-gray-500">
                Inquiries
            </p>

            <p class="text-4xl font-bold mt-2">
                {{ $inquiryCount }}
            </p>

        </div>

    </div>


    <div class="bg-white rounded-3xl shadow-sm p-8">

        <h2 class="text-2xl font-bold mb-7">
            My Properties
        </h2>


        @if($properties->count())

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach($properties as $property)

                    <div class="border border-gray-100 rounded-2xl overflow-hidden">

                        @if($property->featured_image)

                            <img
                                src="{{ asset('storage/' . $property->featured_image) }}"
                                alt="{{ $property->title }}"
                                class="w-full h-52 object-cover"
                            >

                        @else

                            <div class="w-full h-52 bg-gray-100 flex items-center justify-center">
                                No image
                            </div>

                        @endif


                        <div class="p-5">

                            <span class="text-xs uppercase font-bold text-emerald-600">
                                {{ $property->status }}
                            </span>

                            <h3 class="font-bold text-lg mt-2">
                                {{ $property->title }}
                            </h3>

                            <p class="text-gray-500 text-sm mt-1">
                                {{ $property->location }}, {{ $property->city }}
                            </p>

                            <p class="font-bold text-xl mt-4">
                                ₦{{ number_format($property->price) }}
                            </p>


                            <div class="flex gap-3 mt-5">

                                <a href="{{ route('properties.show', $property) }}"
                                   class="flex-1 text-center bg-gray-950 text-white py-2 rounded-lg">

                                    View

                                </a>

                                <a href="{{ route('properties.edit', $property) }}"
                                   class="flex-1 text-center border py-2 rounded-lg">

                                    Edit

                                </a>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="text-center py-16">

                <div class="text-5xl mb-4">
                    🏗️
                </div>

                <h3 class="text-xl font-bold">
                    No properties yet
                </h3>

                <p class="text-gray-500 mt-2">
                    Start listing your development.
                </p>

                <a href="{{ route('properties.create') }}"
                   class="inline-block mt-6 bg-gray-950 text-white px-6 py-3 rounded-xl">

                    Add Property

                </a>

            </div>

        @endif

    </div>

</main>

</body>
</html>