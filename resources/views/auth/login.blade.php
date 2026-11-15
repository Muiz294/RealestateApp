<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sign In — Wally Comfortthome Enterprise</title>

    <meta name="description"
          content="Sign in to Wally Comfortthome Enterprise and access your property dashboard.">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fonts -->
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

            margin: 0;

            font-family: 'DM Sans', sans-serif;

            background: #f7f6f1;

            color: #17251f;

            overflow-x: hidden;

        }


        .serif {

            font-family: 'Playfair Display', serif;

        }


        /* ==========================================
           PAGE ENTRANCE
        ========================================== */

        .page-enter {

            opacity: 0;

            transform:
                translateY(25px)
                scale(.985);

            animation:
                pageEnter 1s
                cubic-bezier(.16,1,.3,1)
                forwards;

        }


        .page-enter-delay {

            opacity: 0;

            transform:
                translateY(30px);

            animation:
                pageEnterDelay 1s .15s
                cubic-bezier(.16,1,.3,1)
                forwards;

        }


        @keyframes pageEnter {

            to {

                opacity: 1;

                transform:
                    translateY(0)
                    scale(1);

            }

        }


        @keyframes pageEnterDelay {

            to {

                opacity: 1;

                transform:
                    translateY(0);

            }

        }


        /* ==========================================
           BACKGROUND IMAGE
        ========================================== */

        .auth-image {

            animation:
                slowZoom 18s
                ease-in-out
                infinite
                alternate;

        }


        @keyframes slowZoom {

            from {

                transform: scale(1);

            }

            to {

                transform: scale(1.08);

            }

        }


        /* ==========================================
           BACKGROUND ORBS
        ========================================== */

        .orb {

            position: absolute;

            border-radius: 9999px;

            pointer-events: none;

            animation:
                floatOrb 9s
                ease-in-out
                infinite;

        }


        .orb-one {

            width: 430px;

            height: 430px;

            top: -180px;

            right: -170px;

            background:
                rgba(185,154,98,.08);

            filter: blur(3px);

        }


        .orb-two {

            width: 330px;

            height: 330px;

            bottom: -150px;

            left: -150px;

            background:
                rgba(113,129,112,.08);

            filter: blur(4px);

            animation-delay: -4s;

        }


        @keyframes floatOrb {

            0%,100% {

                transform:
                    translateY(0)
                    translateX(0);

            }

            50% {

                transform:
                    translateY(-22px)
                    translateX(8px);

            }

        }


        /* ==========================================
           LEFT SIDE
        ========================================== */

        .left-panel {

            position: relative;

            overflow: hidden;

            background: #17251f;

        }


        .left-panel::after {

            content: '';

            position: absolute;

            inset: 0;

            z-index: 1;

            background:

                linear-gradient(
                    120deg,
                    rgba(14,24,20,.96),
                    rgba(14,24,20,.75),
                    rgba(14,24,20,.28)
                );

        }


        .left-content {

            position: relative;

            z-index: 5;

        }


        /* ==========================================
           LOGO
        ========================================== */

        .logo {

            display: inline-flex;

            align-items: center;

            gap: 13px;

        }


        .logo-mark {

            width: 46px;

            height: 46px;

            border-radius: 50%;

            border:
                1px solid
                rgba(255,255,255,.28);

            display: flex;

            align-items: center;

            justify-content: center;

            font-family:
                'Playfair Display',
                serif;

            color: white;

            font-size: 20px;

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


        /* ==========================================
           GOLD LINE
        ========================================== */

        .gold-line {

            width: 52px;

            height: 1px;

            background: #b99a62;

        }


        /* ==========================================
           FORM CARD
        ========================================== */

        .login-shell {

            position: relative;

            background:
                rgba(255,255,255,.97);

            border:
                1px solid
                rgba(23,37,31,.07);

            box-shadow:
                0 35px 100px
                rgba(23,37,31,.09);

        }


        /* ==========================================
           INPUTS
        ========================================== */

        .premium-input {

            width: 100%;

            padding:
                15px
                16px;

            border-radius: 14px;

            border:
                1px solid #e3e7e2;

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

            border-color: #ccd3cc;

            background: white;

        }


        .premium-input:focus {

            border-color: #718170;

            background: white;

            transform:
                translateY(-1px);

            box-shadow:
                0 0 0 4px
                rgba(113,129,112,.10);

        }


        .premium-input::placeholder {

            color: #a6aca7;

        }


        /* ==========================================
           LABEL
        ========================================== */

        .field-label {

            display: block;

            color: #344039;

            font-size: 13px;

            font-weight: 600;

            margin-bottom: 8px;

        }


        /* ==========================================
           LOGIN BUTTON
        ========================================== */

        .login-button {

            position: relative;

            width: 100%;

            overflow: hidden;

            padding: 16px;

            border-radius: 14px;

            background: #17251f;

            color: white;

            font-weight: 700;

            transition:
                transform .35s ease,
                background .35s ease,
                box-shadow .35s ease;

        }


        .login-button::before {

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


        .login-button:hover::before {

            transform:
                translateX(110%);

        }


        .login-button:hover {

            background: #263b31;

            transform:
                translateY(-3px);

            box-shadow:
                0 18px 42px
                rgba(23,37,31,.20);

        }


        .login-button:active {

            transform:
                translateY(-1px);

        }


        /* ==========================================
           CREATE ACCOUNT BUTTON
        ========================================== */

        .register-button {

            position: relative;

            overflow: hidden;

            transition:
                background .35s ease,
                border-color .35s ease,
                transform .35s ease;

        }


        .register-button:hover {

            background: #f1f3ee;

            border-color: #cdd4cd;

            transform:
                translateY(-2px);

        }


        /* ==========================================
           STATUS
        ========================================== */

        .status-box {

            animation:
                statusEnter .5s
                cubic-bezier(.16,1,.3,1);

        }


        @keyframes statusEnter {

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


        /* ==========================================
           ERROR
        ========================================== */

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


        /* ==========================================
           FEATURE
        ========================================== */

        .feature-item {

            transition:
                transform .35s ease;

        }


        .feature-item:hover {

            transform:
                translateX(6px);

        }


        .feature-icon {

            width: 38px;

            height: 38px;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            background:
                rgba(185,154,98,.13);

            color: #b99a62;

        }


        /* ==========================================
           MOBILE
        ========================================== */

        .mobile-header {

            background:
                linear-gradient(
                    135deg,
                    #17251f,
                    #263a31
                );

        }


        /* ==========================================
           REDUCED MOTION
        ========================================== */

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


    <!-- ==================================================
         LEFT PREMIUM PANEL
    =================================================== -->

    <section class="left-panel hidden lg:block">


        <!-- Background -->

        <img
            src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1800&q=90"
            alt="Luxury modern interior"
            class="auth-image absolute inset-0
                   w-full h-full
                   object-cover">


        <!-- Decorative orbs -->

        <div class="orb orb-one"></div>

        <div class="orb orb-two"></div>


        <div class="left-content
                    min-h-screen
                    flex flex-col
                    justify-between
                    p-10 xl:p-14">


            <!-- LOGO -->

            <a href="{{ route('home') }}"
               class="logo group">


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



            <!-- MAIN CONTENT -->

            <div class="max-w-xl page-enter">


                <div class="flex items-center
                            gap-4 mb-7">

                    <div class="gold-line"></div>

                    <span class="text-white/60
                                 uppercase
                                 tracking-[.28em]
                                 text-[10px]">

                        Welcome Home

                    </span>

                </div>


                <h1 class="serif
                           text-white
                           text-5xl
                           xl:text-7xl
                           leading-[1.06]
                           font-medium">

                    Come back to

                    <span class="block
                                 text-white/55">

                        a better way

                    </span>

                    <span class="block">

                        of finding home.

                    </span>

                </h1>


                <p class="text-white/55
                          text-base
                          xl:text-lg
                          leading-8
                          max-w-lg
                          mt-7">

                    Your next property,
                    investment or opportunity
                    is waiting. Sign in to continue
                    your journey with Wally
                    Comfortthome Enterprise.

                </p>



                <!-- FEATURES -->

                <div class="grid grid-cols-2
                            gap-6
                            mt-10">


                    <div class="feature-item
                                flex items-center
                                gap-3">

                        <div class="feature-icon">

                            ✓

                        </div>

                        <div>

                            <p class="text-white
                                      text-sm
                                      font-semibold">

                                Curated Listings

                            </p>

                            <p class="text-white/40
                                      text-xs
                                      mt-1">

                                Quality properties

                            </p>

                        </div>

                    </div>


                    <div class="feature-item
                                flex items-center
                                gap-3">

                        <div class="feature-icon">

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

                                Agents & developers

                            </p>

                        </div>

                    </div>


                </div>


            </div>



            <!-- FOOTER -->

            <p class="text-white/30
                      text-xs">

                © {{ date('Y') }}
                Wally Comfortthome Enterprise.
                All rights reserved.

            </p>


        </div>

    </section>



    <!-- ==================================================
         RIGHT SIDE
    =================================================== -->

    <main class="relative
                 min-h-screen
                 bg-cream
                 flex items-center
                 justify-center
                 px-5 sm:px-8
                 py-10
                 overflow-hidden">


        <!-- MOBILE HEADER -->

        <div class="absolute
                    top-0 left-0 right-0
                    lg:hidden
                    mobile-header
                    px-5 py-5
                    flex items-center
                    justify-between">


            <a href="{{ route('home') }}"
               class="logo">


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



        <!-- LOGIN CONTENT -->

        <div class="relative z-10
                    w-full
                    max-w-[480px]
                    page-enter-delay
                    mt-16 lg:mt-0">


            <div class="login-shell
                        rounded-[28px]
                        p-7 sm:p-9 lg:p-10">


                <!-- HEADING -->

                <div class="mb-8">


                    <div class="flex items-center
                                gap-3">

                        <div class="gold-line"></div>

                        <span class="text-sage
                                     uppercase
                                     tracking-[.22em]
                                     text-[10px]
                                     font-bold">

                            Welcome Back

                        </span>

                    </div>


                    <h2 class="serif
                               text-4xl sm:text-5xl
                               text-forest
                               leading-tight
                               mt-4">

                        Sign in to continue

                    </h2>


                    <p class="text-gray-500
                              text-sm
                              sm:text-base
                              leading-7
                              mt-4">

                        Access your properties,
                        dashboard and account
                        from one place.

                    </p>


                </div>



                <!-- SESSION STATUS -->

                @if (session('status'))

                    <div class="status-box
                                mb-6
                                p-4
                                rounded-2xl
                                bg-[#eef4ed]
                                border
                                border-[#d9e5d7]
                                text-sage
                                text-sm">

                        <div class="flex
                                    items-center
                                    gap-3">

                            <span class="w-7 h-7
                                         rounded-full
                                         bg-sage/10
                                         flex items-center
                                         justify-center">

                                ✓

                            </span>

                            <span>

                                {{ session('status') }}

                            </span>

                        </div>

                    </div>

                @endif



                <!-- VALIDATION ERRORS -->

                @if ($errors->any())

                    <div class="error-box
                                mb-6
                                p-4
                                rounded-2xl
                                bg-red-50
                                border
                                border-red-100">

                        <div class="flex gap-3">

                            <div class="w-7 h-7
                                        rounded-full
                                        bg-red-100
                                        text-red-500
                                        flex items-center
                                        justify-center
                                        flex-shrink-0">

                                !

                            </div>


                            <div>

                                <p class="text-red-700
                                          font-semibold
                                          text-sm
                                          mb-2">

                                    Sign in couldn't be completed

                                </p>


                                <div class="space-y-1">

                                    @foreach ($errors->all() as $error)

                                        <p class="text-red-600
                                                  text-xs">

                                            {{ $error }}

                                        </p>

                                    @endforeach

                                </div>

                            </div>

                        </div>

                    </div>

                @endif



                <!-- LOGIN FORM -->

                <form
                    method="POST"
                    action="{{ route('login') }}"
                    id="loginForm">

                    @csrf



                    <!-- EMAIL -->

                    <div class="mb-5">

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
                            autofocus
                            autocomplete="username"
                            placeholder="you@example.com"
                            class="premium-input">


                    </div>



                    <!-- PASSWORD -->

                    <div class="mb-5">


                        <div class="flex
                                    justify-between
                                    items-center
                                    mb-2">


                            <label
                                for="password"
                                class="field-label !mb-0">

                                Password

                            </label>


                            @if (Route::has('password.request'))

                                <a
                                    href="{{ route('password.request') }}"
                                    class="text-xs
                                           font-semibold
                                           text-sage
                                           hover:text-gold
                                           transition">

                                    Forgot password?

                                </a>

                            @endif


                        </div>


                        <div class="relative">

                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                class="premium-input pr-14">


                            <!-- SHOW PASSWORD -->

                            <button
                                type="button"
                                id="togglePassword"
                                class="absolute
                                       right-4
                                       top-1/2
                                       -translate-y-1/2
                                       text-gray-400
                                       hover:text-forest
                                       transition
                                       text-xs
                                       font-semibold">

                                Show

                            </button>

                        </div>


                    </div>



                    <!-- REMEMBER -->

                    <div class="flex
                                items-center
                                mb-7">


                        <input
                            id="remember"
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4
                                   rounded
                                   border-gray-300
                                   text-sage
                                   focus:ring-sage">


                        <label
                            for="remember"
                            class="ml-2
                                   text-xs
                                   sm:text-sm
                                   text-gray-500">

                            Keep me signed in

                        </label>


                    </div>



                    <!-- BUTTON -->

                    <button
                        type="submit"
                        id="loginButton"
                        class="login-button">


                        <span id="loginButtonContent"
                              class="relative z-10
                                     flex items-center
                                     justify-center
                                     gap-3">

                            Sign in

                            <span class="text-lg">

                                →

                            </span>

                        </span>


                    </button>


                </form>



                <!-- DIVIDER -->

                <div class="relative
                            my-8">


                    <div class="absolute
                                inset-0
                                flex items-center">

                        <div class="w-full
                                    border-t
                                    border-gray-100">

                        </div>

                    </div>


                    <div class="relative
                                flex justify-center">

                        <span class="bg-white
                                     px-4
                                     text-[10px]
                                     uppercase
                                     tracking-[.18em]
                                     text-gray-400">

                            New to Wally Comfortthome?

                        </span>

                    </div>


                </div>



                <!-- REGISTER -->

                <a
                    href="{{ route('register') }}"
                    class="register-button
                           block
                           w-full
                           text-center
                           py-4
                           rounded-[14px]
                           border
                           border-gray-200
                           text-forest
                           font-semibold
                           text-sm">

                    Create an account

                    <span class="ml-2">

                        →

                    </span>

                </a>



                <!-- SMALL FOOTER -->

                <p class="text-center
                          text-[10px]
                          text-gray-400
                          mt-7">

                    © {{ date('Y') }}
                    Wally Comfortthome Enterprise

                </p>


            </div>


        </div>


    </main>


</div>



<script>

    /*
    |--------------------------------------------------------------------------
    | SHOW / HIDE PASSWORD
    |--------------------------------------------------------------------------
    */

    const password =
        document.getElementById('password');

    const togglePassword =
        document.getElementById(
            'togglePassword'
        );


    togglePassword.addEventListener(
        'click',
        function () {

            if (
                password.type === 'password'
            ) {

                password.type = 'text';

                togglePassword.textContent =
                    'Hide';

            } else {

                password.type = 'password';

                togglePassword.textContent =
                    'Show';

            }

        }
    );



    /*
    |--------------------------------------------------------------------------
    | LOGIN LOADING STATE
    |--------------------------------------------------------------------------
    */

    const loginForm =
        document.getElementById('loginForm');

    const loginButton =
        document.getElementById('loginButton');

    const loginButtonContent =
        document.getElementById(
            'loginButtonContent'
        );


    loginForm.addEventListener(
        'submit',
        function () {

            loginButton.disabled = true;

            loginButtonContent.innerHTML = `

                <span class="w-4 h-4
                             border-2
                             border-white/30
                             border-t-white
                             rounded-full
                             animate-spin">
                </span>

                <span>
                    Signing you in...
                </span>

            `;

        }
    );



    /*
    |--------------------------------------------------------------------------
    | INPUT MICRO-INTERACTIONS
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('.premium-input')
        .forEach(function (input) {

            input.addEventListener(
                'focus',
                function () {

                    this.style.transform =
                        'translateY(-1px)';

                }
            );


            input.addEventListener(
                'blur',
                function () {

                    this.style.transform =
                        '';

                }
            );

        });

</script>


</body>

</html>