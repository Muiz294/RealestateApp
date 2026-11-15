<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Create Account — Wally Comfortthome Enterprise</title>

    <meta name="description"
          content="Create your account with Wally Comfortthome Enterprise and discover exceptional properties.">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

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

                        sage: '#718170',

                        cream: '#f7f6f1',

                        gold: '#b99a62',

                    }

                }

            }

        }

    </script>


    <style>

        * {
            box-sizing: border-box;
        }


        html {
            scroll-behavior: smooth;
        }


        body {

            font-family: 'DM Sans', sans-serif;

            background: #f7f6f1;

            color: #17251f;

            overflow-x: hidden;

        }


        .serif {

            font-family: 'Playfair Display', serif;

        }


        /* -----------------------------------------
           PAGE INTRO
        ----------------------------------------- */

        .page-enter {

            animation:
                pageEnter 1s cubic-bezier(.16,1,.3,1)
                forwards;

        }


        @keyframes pageEnter {

            from {

                opacity: 0;

                transform:
                    translateY(25px)
                    scale(.985);

            }

            to {

                opacity: 1;

                transform:
                    translateY(0)
                    scale(1);

            }

        }


        /* -----------------------------------------
           IMAGE
        ----------------------------------------- */

        .image-zoom {

            animation:
                imageZoom 1.8s
                cubic-bezier(.16,1,.3,1)
                forwards;

        }


        @keyframes imageZoom {

            from {

                opacity: 0;

                transform: scale(1.08);

            }

            to {

                opacity: 1;

                transform: scale(1);

            }

        }


        /* -----------------------------------------
           FLOATING ORBS
        ----------------------------------------- */

        .orb {

            position: absolute;

            border-radius: 999px;

            pointer-events: none;

            animation:
                floatingOrb 10s
                ease-in-out
                infinite;

        }


        .orb-one {

            width: 420px;

            height: 420px;

            right: -180px;

            top: -120px;

            background:
                rgba(185,154,98,.08);

            filter: blur(2px);

        }


        .orb-two {

            width: 300px;

            height: 300px;

            left: -140px;

            bottom: -100px;

            background:
                rgba(113,129,112,.09);

            filter: blur(3px);

            animation-delay: -4s;

        }


        @keyframes floatingOrb {

            0%,100% {

                transform:
                    translate3d(0,0,0);

            }

            50% {

                transform:
                    translate3d(0,-22px,0);

            }

        }


        /* -----------------------------------------
           LEFT PANEL
        ----------------------------------------- */

        .left-panel {

            position: relative;

            overflow: hidden;

            background: #17251f;

        }


        .left-panel::after {

            content: '';

            position: absolute;

            inset: 0;

            background:

                linear-gradient(
                    120deg,
                    rgba(23,37,31,.96),
                    rgba(23,37,31,.72),
                    rgba(23,37,31,.22)
                );

            z-index: 1;

        }


        .left-content {

            position: relative;

            z-index: 5;

        }


        /* -----------------------------------------
           GOLD LINE
        ----------------------------------------- */

        .gold-line {

            width: 52px;

            height: 1px;

            background: #b99a62;

        }


        /* -----------------------------------------
           LOGO
        ----------------------------------------- */

        .logo-mark {

            width: 46px;

            height: 46px;

            border: 1px solid
                rgba(255,255,255,.30);

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            font-family:
                'Playfair Display',
                serif;

            font-size: 20px;

            color: white;

            transition:
                all .4s ease;

        }


        .logo:hover .logo-mark {

            background: white;

            color: #17251f;

            transform:
                rotate(-8deg)
                scale(1.05);

        }


        /* -----------------------------------------
           FORM CONTAINER
        ----------------------------------------- */

        .form-shell {

            position: relative;

            background:
                rgba(255,255,255,.96);

            border: 1px solid
                rgba(23,37,31,.07);

            box-shadow:
                0 35px 90px
                rgba(23,37,31,.08);

        }


        /* -----------------------------------------
           INPUTS
        ----------------------------------------- */

        .input-wrap {

            position: relative;

        }


        .premium-input {

            width: 100%;

            padding:
                15px
                16px
                15px
                16px;

            border-radius: 14px;

            border:
                1px solid #e5e7e3;

            background: #fbfbf8;

            color: #17251f;

            outline: none;

            transition:

                border-color .35s ease,

                background .35s ease,

                box-shadow .35s ease,

                transform .35s ease;

        }


        .premium-input:hover {

            border-color: #cfd5cd;

            background: white;

        }


        .premium-input:focus {

            border-color: #718170;

            background: white;

            box-shadow:
                0 0 0 4px
                rgba(113,129,112,.10);

            transform:
                translateY(-1px);

        }


        .premium-input::placeholder {

            color: #a5aaa5;

        }


        /* -----------------------------------------
           SELECT
        ----------------------------------------- */

        select.premium-input {

            cursor: pointer;

        }


        /* -----------------------------------------
           LABEL
        ----------------------------------------- */

        .field-label {

            display: block;

            margin-bottom: 8px;

            color: #344039;

            font-size: 13px;

            font-weight: 600;

        }


        /* -----------------------------------------
           SUBMIT BUTTON
        ----------------------------------------- */

        .submit-button {

            position: relative;

            overflow: hidden;

            width: 100%;

            padding: 16px;

            border-radius: 14px;

            background: #17251f;

            color: white;

            font-weight: 700;

            transition:

                transform .35s ease,

                box-shadow .35s ease,

                background .35s ease;

        }


        .submit-button::before {

            content: '';

            position: absolute;

            inset: 0;

            background:
                linear-gradient(
                    90deg,
                    transparent,
                    rgba(255,255,255,.14),
                    transparent
                );

            transform:
                translateX(-110%);

            transition:
                transform .7s ease;

        }


        .submit-button:hover::before {

            transform:
                translateX(110%);

        }


        .submit-button:hover {

            background: #24382f;

            transform:
                translateY(-3px);

            box-shadow:
                0 18px 40px
                rgba(23,37,31,.20);

        }


        .submit-button:active {

            transform:
                translateY(-1px);

        }


        /* -----------------------------------------
           BENEFITS
        ----------------------------------------- */

        .benefit {

            transition:
                transform .35s ease;

        }


        .benefit:hover {

            transform:
                translateX(5px);

        }


        .benefit-icon {

            width: 34px;

            height: 34px;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            background:
                rgba(185,154,98,.13);

            color: #b99a62;

            font-size: 13px;

        }


        /* -----------------------------------------
           ERROR
        ----------------------------------------- */

        .error-box {

            animation:
                errorEnter .5s
                cubic-bezier(.16,1,.3,1);

        }


        @keyframes errorEnter {

            from {

                opacity: 0;

                transform:
                    translateY(-8px);

            }

            to {

                opacity: 1;

                transform:
                    translateY(0);

            }

        }


        /* -----------------------------------------
           MOBILE
        ----------------------------------------- */

        @media(max-width: 1023px) {

            .mobile-top {

                background:
                    linear-gradient(
                        135deg,
                        #17251f,
                        #263a31
                    );

            }

        }


        /* -----------------------------------------
           REDUCED MOTION
        ----------------------------------------- */

        @media(prefers-reduced-motion: reduce) {

            * {

                animation-duration:
                    .01ms !important;

                animation-iteration-count:
                    1 !important;

                transition-duration:
                    .01ms !important;

            }

        }

    </style>

</head>


<body>


<div class="min-h-screen grid lg:grid-cols-2">


    <!-- =====================================================
         LEFT SIDE
    ====================================================== -->

    <section class="left-panel hidden lg:block">


        <!-- Background image -->

        <img
            src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1800&q=90"
            alt="Luxury modern home"
            class="image-zoom absolute inset-0 w-full h-full object-cover">


        <!-- Floating decoration -->

        <div class="orb orb-one"></div>

        <div class="orb orb-two"></div>


        <div class="left-content min-h-screen
                    flex flex-col
                    justify-between
                    p-10 xl:p-14">


            <!-- LOGO -->

            <a href="{{ route('home') }}"
               class="logo group flex items-center gap-3">

                <div class="logo-mark">
                    W
                </div>

                <div>

                    <div class="text-white
                                font-semibold
                                tracking-wide">

                        Wally Comfortthome

                    </div>

                    <div class="text-white/40
                                uppercase
                                tracking-[.35em]
                                text-[8px]
                                mt-1">

                        Enterprise

                    </div>

                </div>

            </a>


            <!-- MAIN MESSAGE -->

            <div class="max-w-xl page-enter">


                <div class="flex items-center gap-4 mb-7">

                    <div class="gold-line"></div>

                    <span class="text-white/60
                                 uppercase
                                 tracking-[.28em]
                                 text-[10px]">

                        A Better Way Home

                    </span>

                </div>


                <h1 class="serif text-white
                           text-5xl xl:text-7xl
                           leading-[1.06]
                           font-medium">

                    Find a place

                    <span class="block text-white/55">
                        that feels
                    </span>

                    <span class="block">
                        like yours.
                    </span>

                </h1>


                <p class="text-white/55
                          text-base
                          xl:text-lg
                          leading-8
                          max-w-lg
                          mt-7">

                    Join Wally Comfortthome Enterprise
                    and discover carefully selected
                    properties from trusted agents
                    and developers.

                </p>


                <!-- BENEFITS -->

                <div class="mt-10 space-y-5">


                    <div class="benefit flex items-center gap-4">

                        <div class="benefit-icon">
                            ✓
                        </div>

                        <div>

                            <p class="text-white
                                      text-sm
                                      font-semibold">

                                Curated Properties

                            </p>

                            <p class="text-white/40
                                      text-xs
                                      mt-1">

                                Homes, apartments,
                                land and more.

                            </p>

                        </div>

                    </div>


                    <div class="benefit flex items-center gap-4">

                        <div class="benefit-icon">
                            ✓
                        </div>

                        <div>

                            <p class="text-white
                                      text-sm
                                      font-semibold">

                                Trusted Professionals

                            </p>

                            <p class="text-white/40
                                      text-xs
                                      mt-1">

                                Connect with agents
                                and developers.

                            </p>

                        </div>

                    </div>


                    <div class="benefit flex items-center gap-4">

                        <div class="benefit-icon">
                            ✓
                        </div>

                        <div>

                            <p class="text-white
                                      text-sm
                                      font-semibold">

                                Simple Experience

                            </p>

                            <p class="text-white/40
                                      text-xs
                                      mt-1">

                                Search, discover
                                and connect with ease.

                            </p>

                        </div>

                    </div>


                </div>


            </div>


            <!-- FOOTER -->

            <div>

                <p class="text-white/30 text-xs">

                    © {{ date('Y') }}
                    Wally Comfortthome Enterprise.
                    All rights reserved.

                </p>

            </div>


        </div>

    </section>



    <!-- =====================================================
         RIGHT SIDE
    ====================================================== -->

    <main class="relative min-h-screen
                 bg-cream
                 flex items-center
                 justify-center
                 px-5 sm:px-8
                 py-10 lg:py-14
                 overflow-hidden">


        <!-- MOBILE HEADER -->

        <div class="absolute
                    top-0 left-0 right-0
                    lg:hidden
                    mobile-top
                    px-5 py-5
                    flex items-center
                    justify-between">


            <a href="{{ route('home') }}"
               class="flex items-center gap-3">

                <div class="logo-mark">

                    W

                </div>

                <div>

                    <div class="text-white
                                font-semibold
                                text-sm">

                        Wally Comfortthome

                    </div>

                    <div class="text-white/40
                                uppercase
                                tracking-[.3em]
                                text-[7px]">

                        Enterprise

                    </div>

                </div>

            </a>


            <a href="{{ route('home') }}"
               class="text-white/60
                      text-xs
                      hover:text-white
                      transition">

                Home →

            </a>


        </div>



        <!-- DECORATION -->

        <div class="orb orb-one"></div>

        <div class="orb orb-two"></div>



        <!-- FORM -->

        <div class="relative z-10
                    w-full
                    max-w-[500px]
                    page-enter
                    mt-16 lg:mt-0">


            <div class="form-shell
                        rounded-[28px]
                        p-7 sm:p-9 lg:p-10">


                <!-- TOP -->

                <div class="mb-8">


                    <div class="flex items-center gap-3">

                        <div class="gold-line"></div>

                        <span class="text-sage
                                     uppercase
                                     tracking-[.2em]
                                     text-[10px]
                                     font-bold">

                            Welcome

                        </span>

                    </div>


                    <h2 class="serif
                               text-4xl sm:text-5xl
                               text-forest
                               leading-tight
                               mt-4">

                        Create your account

                    </h2>


                    <p class="text-gray-500
                              text-sm sm:text-base
                              leading-7
                              mt-4">

                        Start exploring properties
                        and connect with the right
                        people for your next move.

                    </p>


                </div>



                <!-- ERRORS -->

                @if ($errors->any())

                    <div class="error-box
                                bg-red-50
                                border border-red-100
                                text-red-700
                                rounded-2xl
                                p-4
                                mb-6">

                        <div class="flex gap-3">

                            <div class="text-red-500">
                                !
                            </div>

                            <div>

                                <p class="font-semibold
                                          text-sm
                                          mb-2">

                                    Please check the
                                    following:

                                </p>

                                <ul class="space-y-1
                                           text-xs
                                           text-red-600">

                                    @foreach ($errors->all() as $error)

                                        <li>
                                            {{ $error }}
                                        </li>

                                    @endforeach

                                </ul>

                            </div>

                        </div>

                    </div>

                @endif



                <!-- FORM -->

                <form
                    method="POST"
                    action="{{ route('register') }}"
                    class="space-y-5">

                    @csrf



                    <!-- NAME -->

                    <div>

                        <label
                            for="name"
                            class="field-label">

                            Full name

                        </label>

                        <div class="input-wrap">

                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Your full name"
                                class="premium-input">

                        </div>

                    </div>



                    <!-- EMAIL -->

                    <div>

                        <label
                            for="email"
                            class="field-label">

                            Email address

                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            placeholder="you@example.com"
                            class="premium-input">

                    </div>



                    <!-- WHATSAPP -->

                    <div>

                        <label
                            for="whatsapp_number"
                            class="field-label">

                            WhatsApp number

                            <span class="font-normal
                                         text-gray-400">

                                (optional)

                            </span>

                        </label>

                        <input
                            id="whatsapp_number"
                            type="tel"
                            name="whatsapp_number"
                            value="{{ old('whatsapp_number') }}"
                            placeholder="2348012345678"
                            autocomplete="tel"
                            class="premium-input">

                        <p class="text-[11px]
                                  text-gray-400
                                  mt-2
                                  leading-5">

                            Include your country code,
                            for example 234 for Nigeria.

                        </p>

                    </div>



                    <!-- ROLE -->

                    <div>

                        <label
                            for="role"
                            class="field-label">

                            I am a...

                        </label>

                        <select
                            id="role"
                            name="role"
                            required
                            class="premium-input">

                            <option value="">
                                Select your role
                            </option>

                            <option
                                value="buyer"
                                {{ old('role') == 'buyer' ? 'selected' : '' }}>

                                Buyer

                            </option>

                            <option
                                value="agent"
                                {{ old('role') == 'agent' ? 'selected' : '' }}>

                                Real Estate Agent

                            </option>

                            <option
                                value="developer"
                                {{ old('role') == 'developer' ? 'selected' : '' }}>

                                Property Developer

                            </option>

                        </select>

                    </div>



                    <!-- PASSWORD GRID -->

                    <div class="grid sm:grid-cols-2 gap-5">


                        <!-- PASSWORD -->

                        <div>

                            <label
                                for="password"
                                class="field-label">

                                Password

                            </label>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Create password"
                                class="premium-input">

                        </div>


                        <!-- CONFIRM -->

                        <div>

                            <label
                                for="password_confirmation"
                                class="field-label">

                                Confirm password

                            </label>

                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Repeat password"
                                class="premium-input">

                        </div>


                    </div>



                    <!-- TERMS -->

                    <div class="flex items-start gap-3
                                pt-2">

                        <div class="mt-0.5
                                    w-4 h-4
                                    rounded
                                    border border-gray-300
                                    bg-white
                                    flex-shrink-0">

                        </div>

                        <p class="text-[11px]
                                  text-gray-400
                                  leading-5">

                            By creating an account,
                            you agree to use the
                            Wally Comfortthome Enterprise
                            platform responsibly.

                        </p>

                    </div>



                    <!-- BUTTON -->

                    <button
                        type="submit"
                        class="submit-button mt-2">

                        <span class="relative z-10
                                     flex items-center
                                     justify-center
                                     gap-3">

                            Create account

                            <span class="text-lg">
                                →
                            </span>

                        </span>

                    </button>


                </form>



                <!-- LOGIN -->

                <div class="text-center
                            mt-7
                            pt-6
                            border-t
                            border-gray-100">

                    <p class="text-sm
                              text-gray-500">

                        Already have an account?

                        <a
                            href="{{ route('login') }}"
                            class="font-bold
                                   text-forest
                                   hover:text-gold
                                   transition">

                            Sign in

                        </a>

                    </p>

                </div>


            </div>



            <!-- MOBILE FOOTER -->

            <p class="lg:hidden
                      text-center
                      text-[10px]
                      text-gray-400
                      mt-6">

                © {{ date('Y') }}
                Wally Comfortthome Enterprise

            </p>


        </div>

    </main>

</div>



<script>

    /*
    |--------------------------------------------------------------------------
    | PASSWORD MATCH FEEDBACK
    |--------------------------------------------------------------------------
    */

    const password =
        document.getElementById('password');

    const confirmation =
        document.getElementById(
            'password_confirmation'
        );


    function checkPasswords() {

        if (
            !password.value ||
            !confirmation.value
        ) {

            confirmation.style.borderColor =
                '';

            return;

        }


        if (
            password.value ===
            confirmation.value
        ) {

            confirmation.style.borderColor =
                '#718170';

        } else {

            confirmation.style.borderColor =
                '#d6a0a0';

        }

    }


    password.addEventListener(
        'input',
        checkPasswords
    );


    confirmation.addEventListener(
        'input',
        checkPasswords
    );


    /*
    |--------------------------------------------------------------------------
    | SUBMIT LOADING STATE
    |--------------------------------------------------------------------------
    */

    const form =
        document.querySelector('form');

    const button =
        document.querySelector(
            '.submit-button'
        );


    form.addEventListener(
        'submit',
        function() {

            button.disabled = true;

            button.innerHTML = `

                <span class="flex items-center
                             justify-center gap-3">

                    <span class="w-4 h-4
                                 border-2
                                 border-white/30
                                 border-t-white
                                 rounded-full
                                 animate-spin">
                    </span>

                    Creating your account...

                </span>

            `;

        }
    );


    /*
    |--------------------------------------------------------------------------
    | INPUT ANIMATION
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('.premium-input')
        .forEach((input) => {

            input.addEventListener(
                'focus',
                () => {

                    input.parentElement
                        ?.classList
                        .add('focused');

                }
            );


            input.addEventListener(
                'blur',
                () => {

                    input.parentElement
                        ?.classList
                        .remove('focused');

                }
            );

        });

</script>


</body>

</html>