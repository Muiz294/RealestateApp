<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-site-verification" content="jnGlwokfgEBjhHUBoS-wkPiOmmToOj-mf9HSwjpA2jU" />

    <title>Wally Comfortthome Enterprise | Premium Real Estate</title>

    <meta name="description"
          content="Discover exceptional homes, apartments, villas, land and commercial properties with Wally Comfortthome Enterprise.">

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },

                    colors: {
                        forest: '#17251f',
                        sage: '#6f806f',
                        cream: '#f7f5ef',
                        gold: '#b99a62',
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
            font-family: 'DM Sans', sans-serif;
            background: #f7f5ef;
            color: #17251f;
            overflow-x: hidden;
        }

        .serif {
            font-family: 'Playfair Display', serif;
        }

        /* -------------------------------- */
        /* NAVBAR */
        /* -------------------------------- */

        .navbar {
            transition:
                background .5s ease,
                box-shadow .5s ease,
                padding .5s ease;
        }

        .navbar.scrolled {
            background: rgba(23, 37, 31, .96);
            box-shadow: 0 10px 40px rgba(0,0,0,.12);
        }

        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -8px;
            width: 0;
            height: 1px;
            background: #b99a62;
            transform: translateX(-50%);
            transition: width .35s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }


        /* -------------------------------- */
        /* HERO */
        /* -------------------------------- */

        .hero-image {
            transform: scale(1.05);
            transition: transform 1.5s ease;
        }

        .hero:hover .hero-image {
            transform: scale(1.09);
        }

        .hero-overlay {
            background:
                linear-gradient(
                    90deg,
                    rgba(14, 24, 20, .91) 0%,
                    rgba(14, 24, 20, .72) 45%,
                    rgba(14, 24, 20, .20) 100%
                );
        }

        @media(max-width: 768px) {
            .hero-overlay {
                background:
                    linear-gradient(
                        180deg,
                        rgba(14, 24, 20, .90),
                        rgba(14, 24, 20, .65)
                    );
            }
        }


        /* -------------------------------- */
        /* SCROLL REVEAL */
        /* -------------------------------- */

        .reveal {
            opacity: 0;
            transform: translateY(45px);
            transition:
                opacity 1s cubic-bezier(.16,1,.3,1),
                transform 1s cubic-bezier(.16,1,.3,1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-left {
            opacity: 0;
            transform: translateX(-60px);
            transition:
                opacity 1s cubic-bezier(.16,1,.3,1),
                transform 1s cubic-bezier(.16,1,.3,1);
        }

        .reveal-left.active {
            opacity: 1;
            transform: translateX(0);
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(60px);
            transition:
                opacity 1s cubic-bezier(.16,1,.3,1),
                transform 1s cubic-bezier(.16,1,.3,1);
        }

        .reveal-right.active {
            opacity: 1;
            transform: translateX(0);
        }


        /* -------------------------------- */
        /* HERO ENTRANCE */
        /* -------------------------------- */

        .hero-content {
            animation: heroEnter 1.2s cubic-bezier(.16,1,.3,1) forwards;
        }

        .hero-search {
            animation: heroSearch 1.2s .35s cubic-bezier(.16,1,.3,1) both;
        }

        @keyframes heroEnter {
            from {
                opacity: 0;
                transform: translateY(35px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes heroSearch {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        /* -------------------------------- */
        /* PROPERTY CARDS */
        /* -------------------------------- */

        .property-card {
            transition:
                transform .5s cubic-bezier(.16,1,.3,1),
                box-shadow .5s ease;
        }

        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 70px rgba(23,37,31,.12);
        }

        .property-image {
            transition: transform .8s cubic-bezier(.16,1,.3,1);
        }

        .property-card:hover .property-image {
            transform: scale(1.07);
        }


        /* -------------------------------- */
        /* BUTTONS */
        /* -------------------------------- */

        .premium-button {
            position: relative;
            overflow: hidden;
            transition:
                transform .35s ease,
                box-shadow .35s ease;
        }

        .premium-button::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,.15);
            transform: translateX(-105%);
            transition: transform .5s ease;
        }

        .premium-button:hover::before {
            transform: translateX(0);
        }

        .premium-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(23,37,31,.16);
        }


        /* -------------------------------- */
        /* IMAGE WRAPPER */
        /* -------------------------------- */

        .image-wrapper {
            overflow: hidden;
        }

        .image-wrapper img {
            transition: transform 1s cubic-bezier(.16,1,.3,1);
        }

        .image-wrapper:hover img {
            transform: scale(1.06);
        }


        /* -------------------------------- */
        /* FLOATING DECORATION */
        /* -------------------------------- */

        .soft-orb {
            animation: softFloat 8s ease-in-out infinite;
        }

        @keyframes softFloat {
            0%,100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-18px);
            }
        }


        /* -------------------------------- */
        /* GOLD LINE */
        /* -------------------------------- */

        .gold-line {
            width: 55px;
            height: 1px;
            background: #b99a62;
        }


        /* -------------------------------- */
        /* SCROLL INDICATOR */
        /* -------------------------------- */

        .scroll-line {
            width: 1px;
            height: 45px;
            background: rgba(255,255,255,.5);
            position: relative;
            overflow: hidden;
        }

        .scroll-line::after {
            content: '';
            position: absolute;
            top: -100%;
            left: 0;
            width: 100%;
            height: 50%;
            background: white;
            animation: scrollLine 2s infinite;
        }

        @keyframes scrollLine {
            0% {
                top: -50%;
            }

            100% {
                top: 120%;
            }
        }


        /* -------------------------------- */
        /* MOBILE */
        /* -------------------------------- */

        #mobileMenu {
            transition:
                opacity .3s ease,
                transform .3s ease;
        }

        #mobileMenu.hidden {
            display: none;
        }


        /* -------------------------------- */
        /* REDUCED MOTION */
        /* -------------------------------- */

        @media(prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
            /* ==========================================
   RESPONSIVE DESIGN - COMFORTHOME ENTERPRISE
========================================== */

/* Prevent horizontal scrolling */
html,
body {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
}

* {
    box-sizing: border-box;
}

img {
    max-width: 100%;
}

/* Tablets and smaller laptops */
@media (max-width: 1024px) {

    .navbar > div {
        padding-left: 24px;
        padding-right: 24px;
    }

    .property-card:hover {
        transform: none;
    }

    .premium-button:hover {
        transform: none;
    }
}

/* Mobile phones */
@media (max-width: 767px) {

    body {
        font-size: 14px;
    }

    /* NAVBAR */

    .navbar > div:first-child {
        height: 70px;
        padding-left: 16px;
        padding-right: 16px;
    }

    .navbar a {
        max-width: 100%;
    }

    /* HERO */

    .hero {
        min-height: auto;
        padding-top: 105px;
        padding-bottom: 45px;
    }

    .hero-content {
        width: 100%;
    }

    .hero h1 {
        font-size: clamp(42px, 12vw, 58px);
        line-height: 1.08;
        overflow-wrap: break-word;
    }

    .hero p {
        font-size: 14px;
        line-height: 1.8;
    }

    .hero .pt-24 {
        padding-top: 0;
    }

    .hero-search {
        margin-top: 35px;
    }

    .hero-search form {
        width: 100%;
    }

    .hero-search form > div {
        border-radius: 16px;
        padding: 7px;
    }

    .hero-search input,
    .hero-search select {
        min-width: 0;
        width: 100%;
        font-size: 14px;
    }

    .hero-search button {
        width: 100%;
        min-height: 54px;
    }

    .scroll-line,
    .hero > a[href="#properties"] {
        display: none;
    }

    .soft-orb {
        display: none;
    }

    /* SECTION SPACING */

    section {
        scroll-margin-top: 75px;
    }

    section.py-24,
    section.py-28,
    section.py-32 {
        padding-top: 65px;
        padding-bottom: 65px;
    }

    /* HEADINGS */

    h2 {
        font-size: clamp(30px, 8vw, 42px) !important;
        line-height: 1.2 !important;
        overflow-wrap: break-word;
    }

    /* STATISTICS */

    .divide-x > div {
        padding: 18px 8px;
    }

    /* PROPERTY CARDS */

    .property-card {
        width: 100%;
        min-width: 0;
        border-radius: 18px;
    }

    .property-card .image-wrapper {
        height: 230px;
    }

    .property-card > div:last-child {
        padding: 18px;
    }

    .property-card h3 {
        font-size: 19px;
        overflow-wrap: anywhere;
    }

    .property-card .flex.items-center.gap-4 {
        flex-wrap: wrap;
        row-gap: 10px;
    }

    .property-card .mt-6.pt-5 {
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
    }

    .property-card .mt-6.pt-5 a {
        flex-shrink: 0;
    }

    /* ABOUT SECTION */

    #about .image-wrapper img {
        height: 300px;
    }

    #about .relative.-mt-16 {
        margin-top: -35px;
        margin-left: 15px;
        max-width: 240px;
    }

    /* PROFESSIONALS */

    #professionals h2 {
        font-size: 36px !important;
    }

    #professionals a {
        max-width: 100%;
        text-align: center;
        justify-content: center;
    }

    /* CONTACT */

    #contact .rounded-\\[28px\\] {
        padding: 22px;
    }

    #contact a {
        overflow-wrap: anywhere;
    }

    /* FOOTER */

    footer {
        text-align: left;
    }

    footer .grid {
        gap: 32px;
    }

    footer .flex-col {
        align-items: flex-start;
    }

    /* BUTTONS */

    button,
    .premium-button,
    a {
        -webkit-tap-highlight-color: transparent;
    }

    /* ANIMATIONS */

    .reveal-left,
    .reveal-right {
        transform: translateY(20px);
    }

    .reveal-left.active,
    .reveal-right.active {
        transform: translateY(0);
    }

}

/* Very small phones */
@media (max-width: 380px) {

    .navbar > div:first-child {
        padding-left: 12px;
        padding-right: 12px;
    }

    .hero h1 {
        font-size: 40px;
    }

    .hero .px-5 {
        padding-left: 14px;
        padding-right: 14px;
    }

    .property-card .mt-6.pt-5 a {
        padding: 10px 12px;
        font-size: 11px;
    }

    .property-card .mt-6.pt-5 p.text-lg {
        font-size: 16px;
    }

    .divide-x > div {
        padding-left: 5px;
        padding-right: 5px;
    }

}

/* Landscape phone screens */
@media (max-height: 500px) and (max-width: 900px) {

    .hero {
        min-height: auto;
        padding-top: 110px;
        padding-bottom: 50px;
    }

}

/* Accessibility */
@media (prefers-reduced-motion: reduce) {

    *,
    *::before,
    *::after {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
    }

}

        }

    </style>
</head>


<body>


<!-- ===================================================== -->
<!-- NAVBAR -->
<!-- ===================================================== -->

<header id="navbar"
        class="navbar fixed top-0 left-0 right-0 z-50
               bg-transparent">

    <div class="max-w-7xl mx-auto
                px-5 sm:px-8 lg:px-10
                h-[82px]
                flex items-center
                justify-between">


        <!-- LOGO -->

        <a href="{{ route('home') }}"
           class="flex items-center gap-3 group">

            <div class="w-11 h-11
                        rounded-full
                        border border-white/30
                        flex items-center
                        justify-center
                        text-white
                        text-lg
                        font-semibold
                        transition
                        group-hover:bg-white
                        group-hover:text-forest">

                W

            </div>

            <div>

                <div class="text-white
                            font-semibold
                            tracking-wide
                            text-[15px] sm:text-base">

                    Wally Comfortthome

                </div>

                <div class="text-[8px]
                            uppercase
                            tracking-[.32em]
                            text-white/55
                            mt-1">

                    Enterprise

                </div>

            </div>

        </a>


        <!-- DESKTOP NAV -->

        <nav class="hidden lg:flex
                    items-center
                    gap-9">

            <a href="#home"
               class="nav-link text-sm
                      text-white/80
                      hover:text-white
                      transition">

                Home

            </a>

            <a href="{{ route('properties.index') }}"
               class="nav-link text-sm
                      text-white/80
                      hover:text-white
                      transition">

                Properties

            </a>

            <a href="#about"
               class="nav-link text-sm
                      text-white/80
                      hover:text-white
                      transition">

                About

            </a>

            <a href="#professionals"
               class="nav-link text-sm
                      text-white/80
                      hover:text-white
                      transition">

                Professionals

            </a>

            <a href="#contact"
               class="nav-link text-sm
                      text-white/80
                      hover:text-white
                      transition">

                Contact

            </a>

        </nav>


        <!-- AUTH -->

        <div class="hidden sm:flex items-center gap-3">

            @auth

                <a href="{{ route('dashboard') }}"
                   class="premium-button
                          px-5 py-2.5
                          rounded-full
                          bg-white
                          text-forest
                          text-sm
                          font-semibold">

                    Dashboard

                </a>

            @else

                <a href="{{ route('login') }}"
                   class="text-sm
                          text-white/80
                          hover:text-white
                          px-3
                          transition">

                    Login

                </a>

                <a href="{{ route('register') }}"
                   class="premium-button
                          px-5 py-2.5
                          rounded-full
                          bg-white
                          text-forest
                          text-sm
                          font-semibold">

                    Get Started

                </a>

            @endauth

        </div>


        <!-- MOBILE BUTTON -->

        <button id="menuButton"
                onclick="toggleMenu()"
                class="lg:hidden
                       w-11 h-11
                       rounded-full
                       border border-white/20
                       text-white
                       flex items-center
                       justify-center
                       text-xl">

            ☰

        </button>

    </div>


    <!-- MOBILE MENU -->

    <div id="mobileMenu"
         class="hidden lg:hidden
                bg-forest
                border-t border-white/10">

        <div class="px-5 py-7 space-y-5">

            <a href="#home"
               onclick="toggleMenu()"
               class="block text-white/80">

                Home

            </a>

            <a href="{{ route('properties.index') }}"
               class="block text-white/80">

                Properties

            </a>

            <a href="#about"
               onclick="toggleMenu()"
               class="block text-white/80">

                About

            </a>

            <a href="#professionals"
               onclick="toggleMenu()"
               class="block text-white/80">

                Professionals

            </a>

            <a href="#contact"
               onclick="toggleMenu()"
               class="block text-white/80">

                Contact

            </a>


            <div class="pt-5 border-t border-white/10">

                @auth

                    <a href="{{ route('dashboard') }}"
                       class="block text-center
                              bg-white
                              text-forest
                              py-3
                              rounded-full
                              font-semibold">

                        Dashboard

                    </a>

                @else

                    <div class="grid grid-cols-2 gap-3">

                        <a href="{{ route('login') }}"
                           class="text-center
                                  border border-white/20
                                  text-white
                                  py-3
                                  rounded-full">

                            Login

                        </a>

                        <a href="{{ route('register') }}"
                           class="text-center
                                  bg-white
                                  text-forest
                                  py-3
                                  rounded-full
                                  font-semibold">

                            Sign Up

                        </a>

                    </div>

                @endauth

            </div>

        </div>

    </div>

</header>



<!-- ===================================================== -->
<!-- HERO -->
<!-- ===================================================== -->

<section id="home"
         class="hero relative
                min-h-screen
                flex items-center
                overflow-hidden">


    <!-- IMAGE -->

    <div class="absolute inset-0">

        <img
            src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=2200&q=90"
            alt="Luxury modern home"
            class="hero-image
                   w-full h-full
                   object-cover">

    </div>


    <!-- OVERLAY -->

    <div class="absolute inset-0 hero-overlay"></div>


    <!-- SOFT ORB -->

    <div class="soft-orb
                absolute
                right-[-100px]
                top-[20%]
                w-[350px]
                h-[350px]
                rounded-full
                bg-white/5
                blur-3xl">
    </div>


    <!-- HERO CONTENT -->

    <div class="relative z-10
                max-w-7xl
                mx-auto
                w-full
                px-5 sm:px-8 lg:px-10
                pt-24">


        <div class="max-w-3xl hero-content">


            <!-- SMALL LABEL -->

            <div class="flex items-center gap-4 mb-7">

                <div class="gold-line"></div>

                <span class="text-white/70
                             uppercase
                             tracking-[.25em]
                             text-[10px] sm:text-xs">

                    Wally Comfortthome Enterprise

                </span>

            </div>


            <!-- HEADING -->

            <h1 class="serif
                       text-5xl
                       sm:text-6xl
                       md:text-7xl
                       lg:text-[86px]
                       leading-[1.04]
                       text-white
                       font-medium">

                A place

                <span class="block text-white/60">

                    worth calling

                </span>

                <span class="block">

                    home.

                </span>

            </h1>


            <!-- DESCRIPTION -->

            <p class="mt-7
                      max-w-xl
                      text-base
                      sm:text-lg
                      text-white/65
                      leading-8">

                Discover thoughtfully selected properties,
                from contemporary apartments to distinguished
                homes and investment opportunities.

            </p>


            <!-- BUTTONS -->

            <div class="flex flex-col sm:flex-row
                        gap-3 sm:gap-4
                        mt-9">

                <a href="{{ route('properties.index') }}"
                   class="premium-button
                          inline-flex
                          items-center
                          justify-center
                          gap-3
                          px-7
                          py-4
                          rounded-full
                          bg-white
                          text-forest
                          font-semibold">

                    Explore Properties

                    <span>→</span>

                </a>


                <a href="#about"
                   class="inline-flex
                          items-center
                          justify-center
                          px-7
                          py-4
                          rounded-full
                          border border-white/25
                          text-white
                          font-medium
                          hover:bg-white/10
                          transition">

                    Discover More

                </a>

            </div>

        </div>


        <!-- SEARCH -->

        <div class="hero-search mt-14 sm:mt-16">

            <form action="{{ route('properties.index') }}"
                  method="GET"
                  class="max-w-5xl">

                <div class="bg-white
                            rounded-[22px]
                            p-2
                            shadow-2xl
                            shadow-black/20">

                    <div class="grid
                                grid-cols-1
                                sm:grid-cols-2
                                lg:grid-cols-4
                                gap-1">


                        <!-- LOCATION -->

                        <div class="px-5 py-4
                                    border-b
                                    sm:border-b-0
                                    lg:border-r
                                    border-gray-100">

                            <label class="block
                                          text-[10px]
                                          uppercase
                                          tracking-[.18em]
                                          text-gray-400">

                                Location

                            </label>

                            <input
                                type="text"
                                name="location"
                                placeholder="Lagos, Abuja..."
                                class="w-full
                                       mt-1
                                       bg-transparent
                                       outline-none
                                       text-forest
                                       placeholder-gray-400
                                       text-sm">

                        </div>


                        <!-- TYPE -->

                        <div class="px-5 py-4
                                    border-b
                                    sm:border-b-0
                                    lg:border-r
                                    border-gray-100">

                            <label class="block
                                          text-[10px]
                                          uppercase
                                          tracking-[.18em]
                                          text-gray-400">

                                Property Type

                            </label>

                            <select name="property_type"
                                    class="w-full
                                           mt-1
                                           bg-transparent
                                           outline-none
                                           text-forest
                                           text-sm">

                                <option value="">Any Type</option>
                                <option value="house">House</option>
                                <option value="apartment">Apartment</option>
                                <option value="villa">Villa</option>
                                <option value="duplex">Duplex</option>
                                <option value="land">Land</option>
                                <option value="commercial">Commercial</option>

                            </select>

                        </div>


                        <!-- STATUS -->

                        <div class="px-5 py-4
                                    border-b
                                    sm:border-b-0
                                    lg:border-r
                                    border-gray-100">

                            <label class="block
                                          text-[10px]
                                          uppercase
                                          tracking-[.18em]
                                          text-gray-400">

                                Looking For

                            </label>

                            <select name="status"
                                    class="w-full
                                           mt-1
                                           bg-transparent
                                           outline-none
                                           text-forest
                                           text-sm">

                                <option value="">Buy or Rent</option>
                                <option value="sale">For Sale</option>
                                <option value="rent">For Rent</option>

                            </select>

                        </div>


                        <!-- SEARCH -->

                        <button type="submit"
                                class="premium-button
                                       bg-forest
                                       text-white
                                       rounded-[17px]
                                       min-h-[62px]
                                       font-semibold
                                       hover:bg-[#26382f]
                                       transition">

                            Search Properties

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <!-- SCROLL -->

    <a href="#properties"
       class="absolute
              bottom-8
              right-6 sm:right-10
              flex items-center
              gap-3
              text-white/55
              text-[10px]
              uppercase
              tracking-[.2em]">

        Scroll

        <span class="scroll-line"></span>

    </a>

</section>



<!-- ===================================================== -->
<!-- INTRO / STATS -->
<!-- ===================================================== -->

<section class="bg-white">

    <div class="max-w-7xl mx-auto
                px-5 sm:px-8 lg:px-10
                py-16 sm:py-20">

        <div class="grid
                    grid-cols-2
                    lg:grid-cols-4
                    divide-x
                    divide-gray-200">

            <div class="reveal text-center px-4">

                <div class="serif
                            text-4xl sm:text-5xl
                            text-forest">

                    100+

                </div>

                <p class="text-xs
                          uppercase
                          tracking-[.15em]
                          text-gray-400
                          mt-3">

                    Properties

                </p>

            </div>


            <div class="reveal text-center px-4">

                <div class="serif
                            text-4xl sm:text-5xl
                            text-forest">

                    50+

                </div>

                <p class="text-xs
                          uppercase
                          tracking-[.15em]
                          text-gray-400
                          mt-3">

                    Clients

                </p>

            </div>


            <div class="reveal text-center px-4 mt-8 lg:mt-0">

                <div class="serif
                            text-4xl sm:text-5xl
                            text-forest">

                    20+

                </div>

                <p class="text-xs
                          uppercase
                          tracking-[.15em]
                          text-gray-400
                          mt-3">

                    Professionals

                </p>

            </div>


            <div class="reveal text-center px-4 mt-8 lg:mt-0">

                <div class="serif
                            text-4xl sm:text-5xl
                            text-forest">

                    24/7

                </div>

                <p class="text-xs
                          uppercase
                          tracking-[.15em]
                          text-gray-400
                          mt-3">

                    Assistance

                </p>

            </div>

        </div>

    </div>

</section>



<!-- ===================================================== -->
<!-- FEATURED PROPERTIES -->
<!-- ===================================================== -->

<section id="properties"
         class="py-24 sm:py-28
                bg-cream">

    <div class="max-w-7xl mx-auto
                px-5 sm:px-8 lg:px-10">


        <!-- HEADER -->

        <div class="flex flex-col
                    md:flex-row
                    md:items-end
                    justify-between
                    gap-6
                    mb-12
                    reveal">

            <div>

                <div class="flex items-center gap-4">

                    <div class="gold-line"></div>

                    <span class="uppercase
                                 tracking-[.2em]
                                 text-xs
                                 text-sage
                                 font-semibold">

                        Curated Selection

                    </span>

                </div>

                <h2 class="serif
                           text-4xl
                           sm:text-5xl
                           text-forest
                           mt-4">

                    Featured Properties

                </h2>

                <p class="text-gray-500
                          mt-4
                          max-w-xl
                          leading-7">

                    Explore some of the latest properties
                    available through Wally Comfortthome Enterprise.

                </p>

            </div>


            <a href="{{ route('properties.index') }}"
               class="text-sm
                      font-semibold
                      text-forest
                      hover:text-gold
                      transition">

                View all properties →

            </a>

        </div>


        @php

            $featuredProperties =
                \App\Models\Property::with(['user', 'images'])
                    ->latest()
                    ->take(6)
                    ->get();

        @endphp


        @if($featuredProperties->count())

            <div class="grid
                        sm:grid-cols-2
                        lg:grid-cols-3
                        gap-7">


                @foreach($featuredProperties as $index => $property)

                    <article
                        class="property-card
                               reveal
                               bg-white
                               rounded-[24px]
                               overflow-hidden
                               border border-gray-100">

                        @php

                            $displayImage =
                                $property->featured_image
                                ?? optional($property->images->first())->image;

                        @endphp


                        <!-- IMAGE -->

                        <div class="image-wrapper
                                    relative
                                    h-[280px]
                                    bg-gray-100">

                            @if($displayImage)

                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::url($displayImage) }}"
                                    alt="{{ $property->title }}"
                                    class="property-image
                                           w-full h-full
                                           object-cover">

                            @else

                                <div class="w-full h-full
                                            flex items-center
                                            justify-center
                                            bg-[#e9ece7]">

                                    <div class="text-center">

                                        <div class="text-4xl opacity-30">
                                            🏡
                                        </div>

                                        <p class="text-xs
                                                  text-gray-400
                                                  mt-2">

                                            Property Image

                                        </p>

                                    </div>

                                </div>

                            @endif


                            <!-- STATUS -->

                            <div class="absolute
                                        top-5 left-5">

                                <span class="px-3 py-1.5
                                             rounded-full
                                             bg-white/90
                                             backdrop-blur
                                             text-forest
                                             text-[10px]
                                             uppercase
                                             tracking-wider
                                             font-bold">

                                    {{ $property->status === 'sale'
                                        ? 'For Sale'
                                        : 'For Rent' }}

                                </span>

                            </div>


                            <!-- TYPE -->

                            <div class="absolute
                                        bottom-5 left-5">

                                <span class="px-3 py-1.5
                                             rounded-full
                                             bg-forest/90
                                             backdrop-blur
                                             text-white
                                             text-[10px]
                                             uppercase
                                             tracking-wider">

                                    {{ $property->property_type }}

                                </span>

                            </div>

                        </div>


                        <!-- CONTENT -->

                        <div class="p-6">


                            <p class="text-[10px]
                                      uppercase
                                      tracking-[.18em]
                                      text-sage
                                      font-bold">

                                {{ $property->city }},
                                {{ $property->state }}

                            </p>


                            <h3 class="serif
                                       text-xl
                                       text-forest
                                       mt-2
                                       line-clamp-1">

                                {{ $property->title }}

                            </h3>


                            <p class="text-sm
                                      text-gray-500
                                      mt-3
                                      truncate">

                                {{ $property->location }}

                            </p>


                            <!-- FEATURES -->

                            <div class="flex
                                        items-center
                                        gap-4
                                        mt-5
                                        text-xs
                                        text-gray-400">

                                @if($property->bedrooms !== null)

                                    <span>
                                        {{ $property->bedrooms }} Beds
                                    </span>

                                @endif

                                @if($property->bathrooms !== null)

                                    <span>
                                        {{ $property->bathrooms }} Baths
                                    </span>

                                @endif

                                @if($property->area)

                                    <span>
                                        {{ $property->area }}m²
                                    </span>

                                @endif

                            </div>


                            <!-- FOOTER -->

                            <div class="mt-6
                                        pt-5
                                        border-t
                                        border-gray-100
                                        flex items-end
                                        justify-between">

                                <div>

                                    <p class="text-[10px]
                                              uppercase
                                              tracking-wider
                                              text-gray-400">

                                        Price

                                    </p>

                                    <p class="text-lg
                                              font-bold
                                              text-forest
                                              mt-1">

                                        ₦{{ number_format($property->price) }}

                                    </p>

                                </div>


                                <a href="{{ route('properties.show', $property) }}"
                                   class="px-4 py-2.5
                                          rounded-full
                                          bg-forest
                                          text-white
                                          text-xs
                                          font-semibold
                                          hover:bg-gold
                                          transition">

                                    View Property

                                </a>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        @else

            <div class="bg-white
                        rounded-[24px]
                        p-16
                        text-center
                        reveal">

                <div class="text-5xl mb-5">
                    🏡
                </div>

                <h3 class="serif text-2xl">
                    Properties coming soon
                </h3>

                <p class="text-gray-500 mt-3">
                    Our agents and developers will be adding
                    properties shortly.
                </p>

            </div>

        @endif

    </div>

</section>



<!-- ===================================================== -->
<!-- ABOUT -->
<!-- ===================================================== -->

<section id="about"
         class="bg-white
                py-24 sm:py-32">

    <div class="max-w-7xl mx-auto
                px-5 sm:px-8 lg:px-10">


        <div class="grid
                    lg:grid-cols-2
                    gap-14
                    lg:gap-24
                    items-center">


            <!-- IMAGE -->

            <div class="reveal-left">

                <div class="image-wrapper
                            relative
                            rounded-[30px]
                            overflow-hidden">

                    <img
                        src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1400&q=85"
                        alt="Elegant modern interior"
                        class="w-full
                               h-[480px]
                               object-cover">

                </div>


                <!-- FLOAT CARD -->

                <div class="relative
                            -mt-16
                            ml-5 sm:ml-10
                            bg-forest
                            text-white
                            rounded-[20px]
                            p-6
                            max-w-[270px]
                            shadow-xl">

                    <p class="serif text-3xl">
                        24/7
                    </p>

                    <p class="text-sm
                              text-white/55
                              mt-2
                              leading-6">

                        Dedicated assistance whenever
                        you need us.

                    </p>

                </div>

            </div>


            <!-- TEXT -->

            <div class="reveal-right">

                <div class="flex items-center gap-4">

                    <div class="gold-line"></div>

                    <span class="uppercase
                                 tracking-[.2em]
                                 text-xs
                                 text-sage
                                 font-semibold">

                        About Us

                    </span>

                </div>


                <h2 class="serif
                           text-4xl
                           sm:text-5xl
                           lg:text-6xl
                           text-forest
                           leading-tight
                           mt-5">

                    Property search,
                    <span class="text-sage">
                        made personal.
                    </span>

                </h2>


                <p class="text-gray-500
                          leading-8
                          mt-7">

                    Wally Comfortthome Enterprise is built around
                    a simple idea: finding a property should feel
                    straightforward, transparent and comfortable.

                </p>


                <p class="text-gray-500
                          leading-8
                          mt-4">

                    Whether you're looking for a home, rental,
                    land or an investment opportunity, our platform
                    connects you with properties from agents and
                    developers.

                </p>


                <!-- FEATURES -->

                <div class="grid
                            sm:grid-cols-2
                            gap-6
                            mt-9">


                    <div class="flex gap-4">

                        <div class="w-10 h-10
                                    rounded-full
                                    bg-[#eef1ec]
                                    flex items-center
                                    justify-center
                                    text-sage
                                    flex-shrink-0">

                            ✓

                        </div>

                        <div>

                            <h3 class="font-semibold text-forest">
                                Trusted Listings
                            </h3>

                            <p class="text-sm
                                      text-gray-400
                                      mt-1">

                                Properties from professionals.

                            </p>

                        </div>

                    </div>


                    <div class="flex gap-4">

                        <div class="w-10 h-10
                                    rounded-full
                                    bg-[#eef1ec]
                                    flex items-center
                                    justify-center
                                    text-sage
                                    flex-shrink-0">

                            ✓

                        </div>

                        <div>

                            <h3 class="font-semibold text-forest">
                                Simple Search
                            </h3>

                            <p class="text-sm
                                      text-gray-400
                                      mt-1">

                                Find properties with ease.

                            </p>

                        </div>

                    </div>


                    <div class="flex gap-4">

                        <div class="w-10 h-10
                                    rounded-full
                                    bg-[#eef1ec]
                                    flex items-center
                                    justify-center
                                    text-sage
                                    flex-shrink-0">

                            ✓

                        </div>

                        <div>

                            <h3 class="font-semibold text-forest">
                                Direct Contact
                            </h3>

                            <p class="text-sm
                                      text-gray-400
                                      mt-1">

                                Connect with property owners.

                            </p>

                        </div>

                    </div>


                    <div class="flex gap-4">

                        <div class="w-10 h-10
                                    rounded-full
                                    bg-[#eef1ec]
                                    flex items-center
                                    justify-center
                                    text-sage
                                    flex-shrink-0">

                            ✓

                        </div>

                        <div>

                            <h3 class="font-semibold text-forest">
                                Built For You
                            </h3>

                            <p class="text-sm
                                      text-gray-400
                                      mt-1">

                                A comfortable property experience.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- ===================================================== -->
<!-- PROFESSIONALS -->
<!-- ===================================================== -->

<section id="professionals"
         class="py-24 sm:py-28
                bg-forest
                text-white">

    <div class="max-w-7xl mx-auto
                px-5 sm:px-8 lg:px-10">


        <div class="max-w-3xl reveal">

            <div class="flex items-center gap-4">

                <div class="gold-line"></div>

                <span class="uppercase
                             tracking-[.2em]
                             text-xs
                             text-white/50">

                    For Professionals

                </span>

            </div>


            <h2 class="serif
                       text-4xl
                       sm:text-5xl
                       lg:text-6xl
                       mt-5
                       leading-tight">

                Have a property
                to put on the market?

            </h2>


            <p class="text-white/50
                      leading-8
                      mt-6
                      max-w-2xl">

                Agents and developers can showcase their
                properties, connect with potential customers
                and manage their listings from one place.

            </p>

        </div>


        <div class="mt-12 reveal">

            @auth

                @if(in_array(auth()->user()->role, ['agent', 'developer']))

                    <a href="{{ route('properties.create') }}"
                       class="premium-button
                              inline-flex
                              items-center
                              gap-4
                              bg-white
                              text-forest
                              px-7 py-4
                              rounded-full
                              font-semibold">

                        List Your Property

                        <span>→</span>

                    </a>

                @else

                    <a href="{{ route('dashboard') }}"
                       class="premium-button
                              inline-flex
                              items-center
                              gap-4
                              bg-white
                              text-forest
                              px-7 py-4
                              rounded-full
                              font-semibold">

                        Go To Dashboard

                        <span>→</span>

                    </a>

                @endif

            @else

                <a href="{{ route('register') }}"
                   class="premium-button
                          inline-flex
                          items-center
                          gap-4
                          bg-white
                          text-forest
                          px-7 py-4
                          rounded-full
                          font-semibold">

                    Join Wally Comfortthome

                    <span>→</span>

                </a>

            @endauth

        </div>

    </div>

</section>



<!-- ===================================================== -->
<!-- CONTACT -->
<!-- ===================================================== -->

<section id="contact"
         class="py-24 sm:py-28
                bg-[#e9ede8]">

    <div class="max-w-7xl mx-auto
                px-5 sm:px-8 lg:px-10">


        <div class="grid
                    lg:grid-cols-2
                    gap-12
                    items-center">


            <div class="reveal-left">

                <div class="flex items-center gap-4">

                    <div class="gold-line"></div>

                    <span class="uppercase
                                 tracking-[.2em]
                                 text-xs
                                 text-sage">

                        Let's Talk

                    </span>

                </div>


                <h2 class="serif
                           text-4xl
                           sm:text-5xl
                           lg:text-6xl
                           text-forest
                           mt-5
                           leading-tight">

                    Your next property
                    could be closer
                    than you think.

                </h2>


                <p class="text-gray-500
                          leading-8
                          mt-6
                          max-w-xl">

                    Explore our listings or get in touch
                    with Wally Comfortthome Enterprise
                    whenever you're ready.

                </p>

            </div>


            <div class="reveal-right
                        bg-white
                        rounded-[28px]
                        p-7 sm:p-10">

                <div class="space-y-6">


                    <div>

                        <p class="text-[10px]
                                  uppercase
                                  tracking-[.2em]
                                  text-gray-400">

                            Explore

                        </p>

                        <a href="{{ route('properties.index') }}"
                           class="block
                                  text-xl
                                  font-semibold
                                  text-forest
                                  mt-2
                                  hover:text-gold
                                  transition">

                            Browse Properties →

                        </a>

                    </div>


                    <div class="border-t border-gray-100 pt-6">

                        <p class="text-[10px]
                                  uppercase
                                  tracking-[.2em]
                                  text-gray-400">

                            Email

                        </p>

                        <a href="mailto:olumuyiwamuiz@gmail.com"
                           class="block
                                  text-lg
                                  font-medium
                                  text-forest
                                  mt-2
                                  break-all
                                  hover:text-gold
                                  transition">

                            olumuyiwamuiz@gmail.com

                        </a>

                    </div>


                    <div class="border-t border-gray-100 pt-6">

                        <p class="text-[10px]
                                  uppercase
                                  tracking-[.2em]
                                  text-gray-400">

                            Platform

                        </p>

                        <p class="text-gray-500
                                  mt-2
                                  leading-7">

                            Homes · Apartments · Villas ·
                            Land · Commercial

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- ===================================================== -->
<!-- FOOTER -->
<!-- ===================================================== -->

<footer class="bg-forest
               text-white
               pt-16
               pb-8">

    <div class="max-w-7xl mx-auto
                px-5 sm:px-8 lg:px-10">


        <div class="grid
                    md:grid-cols-2
                    lg:grid-cols-4
                    gap-10
                    pb-12
                    border-b
                    border-white/10">


            <!-- BRAND -->

            <div class="lg:col-span-2">

                <div class="flex items-center gap-3">

                    <div class="w-11 h-11
                                rounded-full
                                border border-white/20
                                flex items-center
                                justify-center">

                        W

                    </div>

                    <div>

                        <h2 class="font-semibold">
                            Wally Comfortthome
                        </h2>

                        <p class="text-[8px]
                                  uppercase
                                  tracking-[.3em]
                                  text-white/40">

                            Enterprise

                        </p>

                    </div>

                </div>


                <p class="text-white/40
                          text-sm
                          leading-7
                          max-w-md
                          mt-6">

                    A modern property discovery platform
                    connecting people with places they can
                    proudly call home.

                </p>

            </div>


            <!-- EXPLORE -->

            <div>

                <h3 class="font-semibold">
                    Explore
                </h3>

                <div class="space-y-3
                            mt-5
                            text-sm
                            text-white/40">

                    <a href="{{ route('properties.index') }}"
                       class="block hover:text-white transition">

                        Properties

                    </a>

                    <a href="#about"
                       class="block hover:text-white transition">

                        About

                    </a>

                    <a href="#professionals"
                       class="block hover:text-white transition">

                        Professionals

                    </a>

                    <a href="#contact"
                       class="block hover:text-white transition">

                        Contact

                    </a>

                </div>

            </div>


            <!-- ACCOUNT -->

            <div>

                <h3 class="font-semibold">
                    Account
                </h3>

                <div class="space-y-3
                            mt-5
                            text-sm
                            text-white/40">

                    @auth

                        <a href="{{ route('dashboard') }}"
                           class="block hover:text-white transition">

                            Dashboard

                        </a>

                    @else

                        <a href="{{ route('login') }}"
                           class="block hover:text-white transition">

                            Login

                        </a>

                        <a href="{{ route('register') }}"
                           class="block hover:text-white transition">

                            Create Account

                        </a>

                    @endauth

                </div>

            </div>

        </div>


        <div class="flex flex-col
                    sm:flex-row
                    justify-between
                    items-center
                    gap-4
                    pt-7">

            <p class="text-xs text-white/25">

                © {{ date('Y') }}
                Wally Comfortthome Enterprise.
                All rights reserved.

            </p>

            <p class="text-xs text-white/25">

                Built for better property discovery.

            </p>

        </div>

    </div>

</footer>



<!-- ===================================================== -->
<!-- JAVASCRIPT -->
<!-- ===================================================== -->

<script>

    /*
    |--------------------------------------------------------------------------
    | MOBILE MENU
    |--------------------------------------------------------------------------
    */

    function toggleMenu() {

        const menu =
            document.getElementById('mobileMenu');

        menu.classList.toggle('hidden');

    }


    /*
    |--------------------------------------------------------------------------
    | NAVBAR ON SCROLL
    |--------------------------------------------------------------------------
    */

    const navbar =
        document.getElementById('navbar');

    window.addEventListener('scroll', () => {

        if (window.scrollY > 50) {

            navbar.classList.add('scrolled');

        } else {

            navbar.classList.remove('scrolled');

        }

    });


    /*
    |--------------------------------------------------------------------------
    | SCROLL REVEAL
    |--------------------------------------------------------------------------
    */

    const revealElements =
        document.querySelectorAll(
            '.reveal, .reveal-left, .reveal-right'
        );


    const revealObserver =
        new IntersectionObserver(
            (entries) => {

                entries.forEach((entry) => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add('active');

                        revealObserver.unobserve(
                            entry.target
                        );

                    }

                });

            },
            {
                threshold: 0.12,
                rootMargin: '0px 0px -60px 0px'
            }
        );


    revealElements.forEach((element, index) => {

        /*
        Slight stagger between cards.
        */

        if (
            element.classList.contains('property-card')
        ) {

            element.style.transitionDelay =
                `${(index % 3) * 100}ms`;

        }

        revealObserver.observe(element);

    });


    /*
    |--------------------------------------------------------------------------
    | CLOSE MOBILE MENU WHEN CLICKING OUTSIDE
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function(event) {

        const menu =
            document.getElementById('mobileMenu');

        const button =
            document.getElementById('menuButton');

        if (
            !menu.contains(event.target) &&
            !button.contains(event.target) &&
            !menu.classList.contains('hidden')
        ) {

            menu.classList.add('hidden');

        }

    });


    /*
    |--------------------------------------------------------------------------
    | SIMPLE PARALLAX EFFECT
    |--------------------------------------------------------------------------
    */

    const heroImage =
        document.querySelector('.hero-image');


    window.addEventListener('scroll', () => {

        if (!heroImage) return;

        const scroll =
            window.scrollY;

        if (scroll < window.innerHeight) {

            heroImage.style.transform =
                `scale(1.05) translateY(${scroll * 0.12}px)`;

        }

    });

</script>


</body>
</html>