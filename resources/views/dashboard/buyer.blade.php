<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">

```
<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Buyer Dashboard — Wally Comfortthome Enterprise</title>

<script src="https://cdn.tailwindcss.com"></script>

<script>
    tailwind.config = {
        theme: {
            extend: {

                animation: {
                    'fade-up': 'fadeUp .8s ease-out forwards',
                    'fade-in': 'fadeIn 1s ease-out forwards',
                    'float': 'float 4s ease-in-out infinite',
                    'float-slow': 'float 7s ease-in-out infinite',
                    'pulse-soft': 'pulseSoft 3s ease-in-out infinite',
                },

                keyframes: {

                    fadeUp: {
                        '0%': {
                            opacity: '0',
                            transform: 'translateY(30px)'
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
                            transform: 'translateY(-15px)'
                        }
                    },

                    pulseSoft: {
                        '0%, 100%': {
                            transform: 'scale(1)',
                            opacity: '.5'
                        },
                        '50%': {
                            transform: 'scale(1.08)',
                            opacity: '.8'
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

    /* HERO BACKGROUND */

    .hero-bg {
        background:
            linear-gradient(
                115deg,
                rgba(2, 6, 23, .98),
                rgba(6, 78, 59, .92)
            );
    }


    /* GLASS */

    .glass {
        background: rgba(255, 255, 255, .08);
        border: 1px solid rgba(255, 255, 255, .12);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
    }


    /* DASHBOARD CARD */

    .dashboard-card {
        transition:
            transform .35s ease,
            box-shadow .35s ease,
            border-color .35s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 25px 50px rgba(0,0,0,.10);
    }


    /* FLOATING BLOBS */

    .blob {
        filter: blur(1px);
        pointer-events: none;
    }


    /* SCROLLBAR */

    ::-webkit-scrollbar {
        width: 7px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    ::-webkit-scrollbar-thumb {
        background: #10b981;
        border-radius: 999px;
    }


    /* MOBILE */

    @media(max-width: 640px) {

        .mobile-hide {
            display: none;
        }

    }

</style>


</head>

<body class="bg-slate-50 text-gray-900">

<!-- ========================================================= -->

<!-- NAVBAR -->

<!-- ========================================================= -->

<nav class="fixed top-0 left-0 right-0 z-50
            bg-gray-950/90
            backdrop-blur-xl
            border-b border-white/10
            text-white">


<div class="max-w-7xl mx-auto
            px-4 sm:px-6 lg:px-8
            h-16 sm:h-20
            flex items-center
            justify-between">


    <!-- LOGO -->

    <a href="{{ route('home') }}"
       class="text-xl sm:text-2xl
              font-extrabold
              tracking-tight">

        Wally

        <span class="text-emerald-400">
            Comfortthome
        </span>

    </a>


    <!-- DESKTOP -->

    <div class="hidden md:flex
                items-center
                gap-7">

        <a href="{{ route('home') }}"
           class="text-gray-300
                  hover:text-white
                  transition">

            Home

        </a>


        <a href="{{ route('properties.index') }}"
           class="text-gray-300
                  hover:text-emerald-400
                  transition">

            Properties

        </a>


        <span class="text-gray-500">
            |
        </span>


        <div class="flex items-center gap-3">

            <div class="w-9 h-9
                        rounded-full
                        bg-emerald-500
                        text-gray-950
                        flex items-center
                        justify-center
                        font-bold">

                {{ strtoupper(substr($user->name, 0, 1)) }}

            </div>

            <span class="text-sm
                         font-semibold">

                {{ $user->name }}

            </span>

        </div>


        <form method="POST"
              action="{{ route('logout') }}">

            @csrf

            <button
                class="text-red-400
                       hover:text-red-300
                       transition">

                Logout

            </button>

        </form>

    </div>


    <!-- MOBILE USER -->

    <div class="md:hidden flex items-center gap-3">

        <div class="w-9 h-9
                    rounded-full
                    bg-emerald-400
                    text-gray-950
                    flex items-center
                    justify-center
                    font-bold">

            {{ strtoupper(substr($user->name, 0, 1)) }}

        </div>

        <form method="POST"
              action="{{ route('logout') }}">

            @csrf

            <button
                class="text-red-400
                       text-sm">

                Logout

            </button>

        </form>

    </div>

</div>


</nav>

<!-- ========================================================= -->

<!-- HERO -->

<!-- ========================================================= -->

<section class="hero-bg
                relative
                overflow-hidden
                text-white
                pt-28
                sm:pt-36
                pb-24">


<!-- BACKGROUND BLOBS -->

<div class="blob
            absolute
            -top-20
            -right-20
            w-72
            h-72
            bg-emerald-400/20
            rounded-full
            animate-float-slow">
</div>


<div class="blob
            absolute
            top-40
            -left-32
            w-80
            h-80
            bg-emerald-500/10
            rounded-full
            animate-float">
</div>


<div class="blob
            absolute
            bottom-0
            right-1/3
            w-40
            h-40
            bg-white/5
            rounded-full
            animate-pulse-soft">
</div>



<div class="relative
            max-w-7xl
            mx-auto
            px-4 sm:px-6 lg:px-8">


    <div class="max-w-3xl
                animate-fade-up">


        <p class="text-emerald-400
                  font-bold
                  text-sm
                  tracking-[.2em]
                  uppercase
                  mb-4">

            Buyer Dashboard

        </p>


        <h1 class="text-4xl
                   sm:text-5xl
                   lg:text-6xl
                   font-extrabold
                   leading-tight">

            Welcome back,
            <span class="text-emerald-400">
                {{ $user->name }}
            </span>
            👋

        </h1>


        <p class="text-gray-300
                  text-base
                  sm:text-lg
                  mt-6
                  leading-8
                  max-w-2xl">

            Your next home could be closer than you think.
            Explore verified properties and discover a
            place that feels right for you.

        </p>


        <!-- CTA -->

        <div class="flex flex-col
                    sm:flex-row
                    gap-4
                    mt-8">


            <a href="{{ route('properties.index') }}"
               class="group
                      inline-flex
                      items-center
                      justify-center
                      gap-3
                      bg-emerald-400
                      hover:bg-emerald-300
                      text-gray-950
                      px-7 py-4
                      rounded-2xl
                      font-bold
                      shadow-xl
                      shadow-emerald-500/20
                      hover:-translate-y-1
                      transition
                      duration-300">

                Explore Properties

                <span class="group-hover:translate-x-1
                             transition">

                    →

                </span>

            </a>


            <a href="{{ route('home') }}"
               class="inline-flex
                      items-center
                      justify-center
                      border
                      border-white/20
                      hover:bg-white/10
                      px-7 py-4
                      rounded-2xl
                      font-semibold
                      transition">

                Back to Home

            </a>

        </div>

    </div>



    <!-- HERO FLOATING CARD -->

    <div class="hidden lg:block
                absolute
                right-8
                top-10
                w-72
                animate-float">


        <div class="glass
                    rounded-3xl
                    p-6
                    shadow-2xl">


            <div class="flex
                        items-center
                        justify-between
                        mb-5">

                <span class="text-gray-300
                             text-sm">

                    Your journey

                </span>

                <span class="text-2xl">
                    🏡
                </span>

            </div>


            <div class="text-3xl
                        font-extrabold">

                Find Your

            </div>

            <div class="text-3xl
                        font-extrabold
                        text-emerald-400">

                Perfect Home

            </div>


            <div class="h-px
                        bg-white/10
                        my-5">
            </div>


            <p class="text-gray-400
                      text-sm
                      leading-6">

                Browse properties,
                compare options and
                contact trusted agents.

            </p>

        </div>

    </div>

</div>
```

</section>

<!-- ========================================================= -->

<!-- MAIN -->

<!-- ========================================================= -->

<main class="max-w-7xl
             mx-auto
             px-4 sm:px-6 lg:px-8
             py-12 sm:py-16">


<!-- ================================================= -->
<!-- STATS -->
<!-- ================================================= -->

<div class="grid
            grid-cols-2
            lg:grid-cols-3
            gap-4 sm:gap-6
            -mt-20
            relative
            z-10
            mb-12">


    <!-- INQUIRIES -->

    <div class="dashboard-card
                bg-white
                rounded-3xl
                p-5 sm:p-7
                shadow-xl
                border border-gray-100
                animate-fade-up">

        <div class="flex
                    items-center
                    justify-between">

            <div>

                <p class="text-gray-400
                          text-sm">

                    Inquiries

                </p>

                <p class="text-3xl
                          sm:text-4xl
                          font-extrabold
                          mt-2">

                    {{ $inquiries->count() }}

                </p>

            </div>


            <div class="w-12 h-12
                        rounded-2xl
                        bg-emerald-100
                        flex items-center
                        justify-center
                        text-2xl">

                💬

            </div>

        </div>

        <p class="text-gray-400
                  text-xs
                  mt-4">

            Property conversations

        </p>

    </div>



    <!-- ACCOUNT -->

    <div class="dashboard-card
                bg-white
                rounded-3xl
                p-5 sm:p-7
                shadow-xl
                border border-gray-100
                animate-fade-up">

        <div class="flex
                    items-center
                    justify-between">

            <div>

                <p class="text-gray-400
                          text-sm">

                    Account

                </p>

                <p class="text-xl
                          sm:text-2xl
                          font-extrabold
                          mt-2">

                    Active

                </p>

            </div>


            <div class="w-12 h-12
                        rounded-2xl
                        bg-blue-100
                        flex items-center
                        justify-center
                        text-2xl">

                ✓

            </div>

        </div>

        <p class="text-gray-400
                  text-xs
                  mt-4">

            Your account is ready

        </p>

    </div>



    <!-- ROLE -->

    <div class="dashboard-card
                hidden lg:block
                bg-white
                rounded-3xl
                p-7
                shadow-xl
                border border-gray-100
                animate-fade-up">

        <div class="flex
                    items-center
                    justify-between">

            <div>

                <p class="text-gray-400
                          text-sm">

                    Account Type

                </p>

                <p class="text-2xl
                          font-extrabold
                          mt-2">

                    Buyer

                </p>

            </div>


            <div class="w-12 h-12
                        rounded-2xl
                        bg-purple-100
                        flex items-center
                        justify-center
                        text-2xl">

                👤

            </div>

        </div>

        <p class="text-gray-400
                  text-xs
                  mt-4">

            Property explorer

        </p>

    </div>

</div>



<!-- ================================================= -->
<!-- EXPLORE SECTION -->
<!-- ================================================= -->

<section class="mb-12
                animate-fade-up">


    <div class="mb-7">

        <p class="text-emerald-600
                  font-bold
                  text-sm
                  uppercase
                  tracking-wider">

            Start exploring

        </p>


        <h2 class="text-3xl
                   sm:text-4xl
                   font-extrabold
                   mt-2">

            What are you looking for?

        </h2>


        <p class="text-gray-500
                  mt-3
                  max-w-2xl">

            Search through available properties
            and find an option that matches
            your needs.

        </p>

    </div>



    <div class="grid
                sm:grid-cols-2
                gap-6">


        <!-- PROPERTY SEARCH -->

        <a href="{{ route('properties.index') }}"
           class="group
                  dashboard-card
                  relative
                  overflow-hidden
                  bg-gray-950
                  text-white
                  rounded-3xl
                  p-7 sm:p-9
                  min-h-[230px]">


            <!-- BG CIRCLE -->

            <div class="absolute
                        -right-16
                        -bottom-20
                        w-56 h-56
                        rounded-full
                        bg-emerald-500/20
                        group-hover:scale-125
                        transition
                        duration-700">
            </div>


            <div class="relative">

                <div class="w-14 h-14
                            rounded-2xl
                            bg-emerald-400
                            text-gray-950
                            flex items-center
                            justify-center
                            text-2xl
                            mb-6
                            group-hover:rotate-6
                            transition">

                    🏠

                </div>


                <h3 class="text-2xl
                           font-bold">

                    Browse Properties

                </h3>


                <p class="text-gray-400
                          mt-3
                          leading-7">

                    Explore houses, apartments,
                    land and other properties
                    currently available.

                </p>


                <div class="mt-6
                            text-emerald-400
                            font-bold
                            flex items-center
                            gap-2">

                    View properties

                    <span class="group-hover:translate-x-2
                                 transition">

                        →

                    </span>

                </div>

            </div>

        </a>



        <!-- HOME CTA -->

        <div class="dashboard-card
                    relative
                    overflow-hidden
                    bg-emerald-500
                    text-gray-950
                    rounded-3xl
                    p-7 sm:p-9
                    min-h-[230px]">


            <div class="absolute
                        -right-12
                        -top-12
                        w-48 h-48
                        bg-white/20
                        rounded-full
                        animate-float-slow">
            </div>


            <div class="relative">

                <div class="w-14 h-14
                            rounded-2xl
                            bg-gray-950
                            text-white
                            flex items-center
                            justify-center
                            text-2xl
                            mb-6">

                    ✨

                </div>


                <h3 class="text-2xl
                           font-bold">

                    Find Your Next Home

                </h3>


                <p class="mt-3
                          text-gray-800
                          leading-7">

                    Whether you're buying,
                    renting or simply exploring,
                    start your property journey today.

                </p>


                <a href="{{ route('properties.index') }}"
                   class="inline-flex
                          mt-6
                          bg-gray-950
                          text-white
                          px-5 py-3
                          rounded-xl
                          font-semibold
                          hover:scale-105
                          transition">

                    Start searching

                </a>

            </div>

        </div>

    </div>

</section>



<!-- ================================================= -->
<!-- INQUIRIES -->
<!-- ================================================= -->

<section class="bg-white
                rounded-3xl
                shadow-sm
                border border-gray-100
                p-6 sm:p-8
                animate-fade-up">


    <div class="flex
                flex-col sm:flex-row
                sm:items-center
                sm:justify-between
                gap-4
                mb-7">


        <div>

            <p class="text-emerald-600
                      font-bold
                      text-sm
                      uppercase
                      tracking-wider">

                Activity

            </p>


            <h2 class="text-2xl
                       sm:text-3xl
                       font-extrabold
                       mt-1">

                Your inquiries

            </h2>

        </div>


        <span class="bg-gray-100
                     text-gray-600
                     px-4 py-2
                     rounded-full
                     text-sm
                     font-semibold">

            {{ $inquiries->count() }}
            total

        </span>

    </div>



    @if($inquiries->count())


        <div class="space-y-4">


            @foreach($inquiries->take(5) as $inquiry)

                <div class="group
                            border
                            border-gray-100
                            rounded-2xl
                            p-5
                            hover:border-emerald-200
                            hover:bg-emerald-50/30
                            transition">


                    <div class="flex
                                items-start
                                gap-4">


                        <div class="w-11 h-11
                                    rounded-xl
                                    bg-emerald-100
                                    flex items-center
                                    justify-center
                                    text-xl
                                    flex-shrink-0">

                            💬

                        </div>


                        <div class="flex-1">

                            <p class="font-bold">

                                Property Inquiry

                            </p>


                            <p class="text-gray-500
                                      text-sm
                                      mt-1">

                                {{ $inquiry->message ?? 'You contacted an agent about a property.' }}

                            </p>


                            @if(isset($inquiry->created_at))

                                <p class="text-xs
                                          text-gray-400
                                          mt-3">

                                    {{ $inquiry->created_at->diffForHumans() }}

                                </p>

                            @endif

                        </div>

                    </div>

                </div>

            @endforeach

        </div>


    @else


        <div class="text-center
                    py-12
                    bg-gray-50
                    rounded-2xl">


            <div class="text-4xl mb-4">
                💬
            </div>


            <h3 class="font-bold
                       text-lg">

                No inquiries yet

            </h3>


            <p class="text-gray-500
                      text-sm
                      mt-2
                      max-w-md
                      mx-auto">

                When you contact an agent about
                a property, your conversations
                will appear here.

            </p>


            <a href="{{ route('properties.index') }}"
               class="inline-flex
                      mt-5
                      bg-gray-950
                      text-white
                      px-6 py-3
                      rounded-xl
                      font-semibold
                      hover:bg-emerald-500
                      hover:text-gray-950
                      transition">

                Explore Properties

            </a>

        </div>


    @endif

</section>

</main>

<!-- ========================================================= -->

<!-- FOOTER -->

<!-- ========================================================= -->

<footer class="bg-gray-950
               text-gray-400
               mt-10">

```
<div class="max-w-7xl
            mx-auto
            px-4 sm:px-6 lg:px-8
            py-12">


    <div class="flex
                flex-col
                md:flex-row
                justify-between
                gap-8">


        <div>

            <h3 class="text-xl
                       font-extrabold
                       text-white">

                Wally

                <span class="text-emerald-400">
                    Comfortthome
                </span>

            </h3>


            <p class="text-sm
                      mt-3
                      max-w-sm
                      leading-6">

                Helping you discover properties
                and find a place you'll be proud
                to call home.

            </p>

        </div>


        <div class="flex
                    gap-6
                    text-sm">

            <a href="{{ route('home') }}"
               class="hover:text-white
                      transition">

                Home

            </a>


            <a href="{{ route('properties.index') }}"
               class="hover:text-white
                      transition">

                Properties

            </a>

        </div>

    </div>


    <div class="border-t
                border-white/10
                mt-10
                pt-6">

        <p class="text-xs
                  text-gray-600">

            © {{ date('Y') }}
            Wally Comfortthome Enterprise.
            All rights reserved.

        </p>

    </div>

</div>


</footer>

</body>
</html>
