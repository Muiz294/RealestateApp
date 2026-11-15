
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Property — Wally Comfortthome Enterprise</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif']
                    },
                    animation: {
                        'fade-up': 'fadeUp .7s ease-out',
                        'float': 'float 4s ease-in-out infinite'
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
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0)'
                            },
                            '50%': {
                                transform: 'translateY(-8px)'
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

        .glass {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .input-field {
            transition:
                border-color .25s ease,
                box-shadow .25s ease,
                transform .25s ease;
        }

        .input-field:focus {
            transform: translateY(-1px);
        }

        .preview-card {
            transition:
                transform .3s ease,
                box-shadow .3s ease;
        }

        .preview-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, .10);
        }

        .preview-image {
            transition: transform .4s ease;
        }

        .preview-card:hover .preview-image {
            transform: scale(1.06);
        }

        .upload-zone {
            transition: all .3s ease;
        }

        .upload-zone:hover {
            transform: translateY(-2px);
        }

        /* Mobile adjustments */
        @media (max-width: 640px) {

            .mobile-padding {
                padding-left: 16px;
                padding-right: 16px;
            }

            input,
            select,
            textarea {
                font-size: 16px !important;
            }
        }
    </style>
</head>

<body class="bg-[#f7f8f6] text-gray-900">

    <!-- ===================================================== -->
    <!-- NAVBAR -->
    <!-- ===================================================== -->

    <nav class="sticky top-0 z-50 bg-gray-950 text-white shadow-lg">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="min-h-[72px] flex items-center justify-between gap-4">

                <!-- LOGO -->

                <a href="{{ url('/') }}"
                   class="shrink-0">

                    <div class="text-xl sm:text-2xl font-black tracking-tight">
                        Wally
                        <span class="text-emerald-400">
                            Comfortthome
                        </span>
                    </div>

                    <div class="text-[9px] sm:text-[10px] text-gray-400 tracking-[.25em] uppercase">
                        Enterprise
                    </div>

                </a>


                <!-- NAVIGATION -->

                <div class="flex items-center gap-2 sm:gap-5 text-sm">

                    <a href="{{ route('properties.index') }}"
                       class="px-3 py-2 rounded-lg text-gray-300
                              hover:text-white hover:bg-white/10 transition">

                        Properties

                    </a>

                    @auth

                        <a href="{{ route('dashboard') }}"
                           class="px-3 py-2 rounded-lg text-gray-300
                                  hover:text-white hover:bg-white/10 transition">

                            Dashboard

                        </a>

                    @endauth

                </div>

            </div>

        </div>

    </nav>



    <!-- ===================================================== -->
    <!-- MAIN -->
    <!-- ===================================================== -->

    <main class="w-full max-w-5xl mx-auto
                 px-4 sm:px-6 lg:px-8
                 py-8 sm:py-12 lg:py-16">


        <!-- HEADER -->

        <div data-aos="fade-up"
             class="mb-8 sm:mb-10">

            <div class="inline-flex items-center gap-2
                        bg-emerald-50
                        border border-emerald-100
                        text-emerald-700
                        px-3 py-1.5
                        rounded-full
                        text-xs font-bold
                        tracking-wide">

                <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>

                LIST A PROPERTY

            </div>


            <h1 class="mt-4
                       text-3xl
                       sm:text-4xl
                       lg:text-5xl
                       font-black
                       tracking-tight
                       leading-tight">

                Add a new property

            </h1>


            <p class="text-gray-500
                      mt-3
                      text-sm
                      sm:text-base
                      max-w-2xl
                      leading-relaxed">

                Add your property details, location, pricing and photos.
                Make your listing stand out to potential buyers and renters.

            </p>

        </div>



        <!-- ================================================= -->
        <!-- ERRORS -->
        <!-- ================================================= -->

        @if ($errors->any())

            <div data-aos="fade-down"
                 class="bg-red-50
                        border border-red-200
                        text-red-700
                        rounded-2xl
                        p-4 sm:p-5
                        mb-6">

                <p class="font-bold mb-2">
                    Please fix the following:
                </p>

                <ul class="list-disc ml-5 space-y-1 text-sm">

                    @foreach ($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif



        <!-- ================================================= -->
        <!-- FORM -->
        <!-- ================================================= -->

        <form
            action="{{ route('properties.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-5 sm:space-y-6">

            @csrf



            <!-- ================================================= -->
            <!-- BASIC INFORMATION -->
            <!-- ================================================= -->

            <section data-aos="fade-up"
                     class="bg-white
                            rounded-2xl sm:rounded-3xl
                            border border-gray-100
                            shadow-sm
                            p-5 sm:p-7 lg:p-9">

                <div class="mb-6">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10
                                    rounded-xl
                                    bg-emerald-50
                                    flex items-center justify-center
                                    text-xl">

                            🏠

                        </div>

                        <div>

                            <h2 class="font-black text-lg sm:text-xl">
                                Basic Information
                            </h2>

                            <p class="text-sm text-gray-500">
                                Tell people about the property.
                            </p>

                        </div>

                    </div>

                </div>



                <!-- TITLE -->

                <div>

                    <label class="block font-bold text-sm mb-2">
                        Property title
                    </label>

                    <input
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Modern 4 Bedroom Villa"
                        required
                        class="input-field
                               w-full
                               border border-gray-200
                               rounded-xl
                               px-4 py-3.5
                               bg-gray-50
                               focus:bg-white
                               outline-none
                               focus:ring-2
                               focus:ring-emerald-400
                               focus:border-emerald-400">

                </div>



                <!-- DESCRIPTION -->

                <div class="mt-5">

                    <label class="block font-bold text-sm mb-2">
                        Description
                    </label>

                    <textarea
                        name="description"
                        rows="5"
                        required
                        placeholder="Describe the property, its features, surroundings and what makes it special..."
                        class="input-field
                               w-full
                               border border-gray-200
                               rounded-xl
                               px-4 py-3.5
                               bg-gray-50
                               focus:bg-white
                               outline-none
                               focus:ring-2
                               focus:ring-emerald-400
                               focus:border-emerald-400
                               resize-y">{{ old('description') }}</textarea>

                </div>

            </section>



            <!-- ================================================= -->
            <!-- PRICE + LISTING -->
            <!-- ================================================= -->

            <section data-aos="fade-up"
                     data-aos-delay="100"
                     class="bg-white
                            rounded-2xl sm:rounded-3xl
                            border border-gray-100
                            shadow-sm
                            p-5 sm:p-7 lg:p-9">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">

                    <!-- PRICE -->

                    <div>

                        <label class="block font-bold text-sm mb-2">
                            Price
                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2
                                         -translate-y-1/2
                                         text-gray-400
                                         font-bold">

                                ₦

                            </span>

                            <input
                                type="number"
                                name="price"
                                value="{{ old('price') }}"
                                placeholder="185000000"
                                min="0"
                                required
                                class="input-field
                                       w-full
                                       border border-gray-200
                                       rounded-xl
                                       pl-9 pr-4 py-3.5
                                       bg-gray-50
                                       focus:bg-white
                                       outline-none
                                       focus:ring-2
                                       focus:ring-emerald-400
                                       focus:border-emerald-400">

                        </div>

                    </div>



                    <!-- LISTING TYPE -->

                    <div>

                        <label class="block font-bold text-sm mb-2">
                            Listing type
                        </label>

                        <select
                            name="status"
                            required
                            class="input-field
                                   w-full
                                   border border-gray-200
                                   rounded-xl
                                   px-4 py-3.5
                                   bg-gray-50
                                   focus:bg-white
                                   outline-none
                                   focus:ring-2
                                   focus:ring-emerald-400">

                            <option value="">
                                Select listing type
                            </option>

                            <option value="sale"
                                {{ old('status') === 'sale' ? 'selected' : '' }}>
                                For Sale
                            </option>

                            <option value="rent"
                                {{ old('status') === 'rent' ? 'selected' : '' }}>
                                For Rent
                            </option>

                        </select>

                    </div>

                </div>



                <!-- PROPERTY TYPE -->

                <div class="mt-5">

                    <label class="block font-bold text-sm mb-2">
                        Property type
                    </label>

                    <select
                        name="property_type"
                        required
                        class="input-field
                               w-full
                               border border-gray-200
                               rounded-xl
                               px-4 py-3.5
                               bg-gray-50
                               focus:bg-white
                               outline-none
                               focus:ring-2
                               focus:ring-emerald-400">

                        <option value="">
                            Select property type
                        </option>

                        <option value="house"
                            {{ old('property_type') === 'house' ? 'selected' : '' }}>
                            House
                        </option>

                        <option value="apartment"
                            {{ old('property_type') === 'apartment' ? 'selected' : '' }}>
                            Apartment
                        </option>

                        <option value="villa"
                            {{ old('property_type') === 'villa' ? 'selected' : '' }}>
                            Villa
                        </option>

                        <option value="duplex"
                            {{ old('property_type') === 'duplex' ? 'selected' : '' }}>
                            Duplex
                        </option>

                        <option value="land"
                            {{ old('property_type') === 'land' ? 'selected' : '' }}>
                            Land
                        </option>

                        <option value="commercial"
                            {{ old('property_type') === 'commercial' ? 'selected' : '' }}>
                            Commercial
                        </option>

                    </select>

                </div>

            </section>



            <!-- ================================================= -->
            <!-- LOCATION -->
            <!-- ================================================= -->

            <section data-aos="fade-up"
                     data-aos-delay="150"
                     class="bg-white
                            rounded-2xl sm:rounded-3xl
                            border border-gray-100
                            shadow-sm
                            p-5 sm:p-7 lg:p-9">

                <div class="flex items-center gap-3 mb-6">

                    <div class="w-10 h-10
                                rounded-xl
                                bg-emerald-50
                                flex items-center justify-center
                                text-xl">

                        📍

                    </div>

                    <div>

                        <h2 class="font-black text-lg sm:text-xl">
                            Location
                        </h2>

                        <p class="text-sm text-gray-500">
                            Where is this property located?
                        </p>

                    </div>

                </div>



                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3
                            gap-5">

                    <!-- LOCATION -->

                    <div class="sm:col-span-2 lg:col-span-1">

                        <label class="block font-semibold text-sm mb-2">
                            Address / Location
                        </label>

                        <input
                            type="text"
                            name="location"
                            value="{{ old('location') }}"
                            placeholder="Lekki Phase 1"
                            required
                            class="input-field
                                   w-full
                                   border border-gray-200
                                   rounded-xl
                                   px-4 py-3.5
                                   bg-gray-50
                                   focus:bg-white
                                   outline-none
                                   focus:ring-2
                                   focus:ring-emerald-400">

                    </div>



                    <!-- CITY -->

                    <div>

                        <label class="block font-semibold text-sm mb-2">
                            City
                        </label>

                        <input
                            type="text"
                            name="city"
                            value="{{ old('city') }}"
                            placeholder="Lagos"
                            required
                            class="input-field
                                   w-full
                                   border border-gray-200
                                   rounded-xl
                                   px-4 py-3.5
                                   bg-gray-50
                                   focus:bg-white
                                   outline-none
                                   focus:ring-2
                                   focus:ring-emerald-400">

                    </div>



                    <!-- STATE -->

                    <div>

                        <label class="block font-semibold text-sm mb-2">
                            State
                        </label>

                        <input
                            type="text"
                            name="state"
                            value="{{ old('state') }}"
                            placeholder="Lagos State"
                            required
                            class="input-field
                                   w-full
                                   border border-gray-200
                                   rounded-xl
                                   px-4 py-3.5
                                   bg-gray-50
                                   focus:bg-white
                                   outline-none
                                   focus:ring-2
                                   focus:ring-emerald-400">

                    </div>

                </div>

            </section>



            <!-- ================================================= -->
            <!-- PROPERTY DETAILS -->
            <!-- ================================================= -->

            <section data-aos="fade-up"
                     data-aos-delay="200"
                     class="bg-white
                            rounded-2xl sm:rounded-3xl
                            border border-gray-100
                            shadow-sm
                            p-5 sm:p-7 lg:p-9">

                <div class="flex items-center gap-3 mb-6">

                    <div class="w-10 h-10
                                rounded-xl
                                bg-emerald-50
                                flex items-center justify-center
                                text-xl">

                        ✨

                    </div>

                    <div>

                        <h2 class="font-black text-lg sm:text-xl">
                            Property Details
                        </h2>

                        <p class="text-sm text-gray-500">
                            Add the key features of the property.
                        </p>

                    </div>

                </div>



                <div class="grid grid-cols-1 sm:grid-cols-3
                            gap-5">

                    <!-- BEDROOMS -->

                    <div>

                        <label class="block font-semibold text-sm mb-2">
                            Bedrooms
                        </label>

                        <input
                            type="number"
                            name="bedrooms"
                            value="{{ old('bedrooms') }}"
                            min="0"
                            placeholder="4"
                            class="input-field
                                   w-full
                                   border border-gray-200
                                   rounded-xl
                                   px-4 py-3.5
                                   bg-gray-50
                                   focus:bg-white
                                   outline-none
                                   focus:ring-2
                                   focus:ring-emerald-400">

                    </div>



                    <!-- BATHROOMS -->

                    <div>

                        <label class="block font-semibold text-sm mb-2">
                            Bathrooms
                        </label>

                        <input
                            type="number"
                            name="bathrooms"
                            value="{{ old('bathrooms') }}"
                            min="0"
                            placeholder="3"
                            class="input-field
                                   w-full
                                   border border-gray-200
                                   rounded-xl
                                   px-4 py-3.5
                                   bg-gray-50
                                   focus:bg-white
                                   outline-none
                                   focus:ring-2
                                   focus:ring-emerald-400">

                    </div>



                    <!-- AREA -->

                    <div>

                        <label class="block font-semibold text-sm mb-2">
                            Area (m²)
                        </label>

                        <input
                            type="number"
                            name="area"
                            value="{{ old('area') }}"
                            min="0"
                            step="0.01"
                            placeholder="450"
                            class="input-field
                                   w-full
                                   border border-gray-200
                                   rounded-xl
                                   px-4 py-3.5
                                   bg-gray-50
                                   focus:bg-white
                                   outline-none
                                   focus:ring-2
                                   focus:ring-emerald-400">

                    </div>

                </div>

            </section>



            <!-- ================================================= -->
            <!-- IMAGES -->
            <!-- ================================================= -->

            <section data-aos="fade-up"
                     data-aos-delay="250"
                     class="bg-white
                            rounded-2xl sm:rounded-3xl
                            border border-gray-100
                            shadow-sm
                            p-5 sm:p-7 lg:p-9">

                <div class="flex items-center gap-3 mb-2">

                    <div class="w-10 h-10
                                rounded-xl
                                bg-emerald-50
                                flex items-center justify-center
                                text-xl">

                        📸

                    </div>

                    <div>

                        <h2 class="font-black text-lg sm:text-xl">
                            Property Images
                        </h2>

                        <p class="text-sm text-gray-500">
                            Showcase your property with beautiful photos.
                        </p>

                    </div>

                </div>



                <p class="text-sm text-gray-500 mb-5 ml-0 sm:ml-[52px]">

                    The first image you select will automatically become
                    the featured image.

                </p>



                <!-- UPLOAD -->

                <div id="uploadArea"
                     class="upload-zone
                            border-2
                            border-dashed
                            border-gray-300
                            rounded-2xl
                            p-6 sm:p-10
                            text-center
                            bg-gray-50
                            hover:border-emerald-400
                            hover:bg-emerald-50/30">

                    <div class="text-4xl sm:text-5xl mb-4 animate-float">
                        📸
                    </div>


                    <h3 class="font-black text-base sm:text-lg">
                        Add property photos
                    </h3>


                    <p class="text-sm text-gray-500 mt-2 max-w-sm mx-auto">
                        Select one or multiple images from your device.
                    </p>


                    <label
                        for="images"
                        class="inline-flex
                               items-center
                               justify-center
                               mt-5
                               px-6
                               py-3.5
                               rounded-xl
                               bg-gray-950
                               text-white
                               font-bold
                               cursor-pointer
                               hover:bg-emerald-500
                               hover:text-gray-950
                               transition
                               active:scale-95">

                        Choose Images

                    </label>


                    <input
                        id="images"
                        type="file"
                        name="images[]"
                        accept="image/jpeg,image/png,image/webp,image/jpg"
                        multiple
                        class="hidden">


                    <p class="text-xs text-gray-400 mt-4">

                        JPG, JPEG, PNG or WEBP · Maximum 5MB each

                    </p>

                </div>



                <!-- SELECTED -->

                <div
                    id="selectedInfo"
                    class="hidden mt-4
                           bg-emerald-50
                           border border-emerald-100
                           rounded-xl
                           px-4 py-3
                           text-sm
                           text-emerald-700">

                    <span id="selectedCount">0</span>
                    image(s) selected

                </div>



                <!-- PREVIEWS -->

                <div
                    id="previewContainer"
                    class="grid
                           grid-cols-2
                           sm:grid-cols-3
                           lg:grid-cols-4
                           gap-3 sm:gap-4
                           mt-5">

                </div>

            </section>



            <!-- ================================================= -->
            <!-- SUBMIT -->
            <!-- ================================================= -->

            <div data-aos="fade-up"
                 data-aos-delay="300"
                 class="pt-2">

                <button
                    type="submit"
                    class="group
                           w-full
                           min-h-[56px]
                           bg-gray-950
                           hover:bg-emerald-500
                           text-white
                           hover:text-gray-950
                           px-6
                           py-4
                           rounded-2xl
                           font-black
                           text-base
                           sm:text-lg
                           shadow-lg
                           hover:shadow-xl
                           transition
                           active:scale-[.98]">

                    <span class="inline-flex items-center justify-center gap-2">

                        Publish Property

                        <span class="group-hover:translate-x-1 transition">
                            →
                        </span>

                    </span>

                </button>

            </div>

        </form>

    </main>



    <!-- ===================================================== -->
    <!-- AOS -->
    <!-- ===================================================== -->

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init({
            duration: 700,
            once: true,
            offset: 60
        });
    </script>



    <!-- ===================================================== -->
    <!-- IMAGE UPLOAD JAVASCRIPT -->
    <!-- ===================================================== -->

    <script>

        const imageInput =
            document.getElementById('images');

        const previewContainer =
            document.getElementById('previewContainer');

        const selectedInfo =
            document.getElementById('selectedInfo');

        const selectedCount =
            document.getElementById('selectedCount');


        let selectedFiles =
            new DataTransfer();



        imageInput.addEventListener('change', function () {

            const newFiles =
                Array.from(this.files);


            newFiles.forEach(file => {

                const alreadyExists =
                    Array.from(selectedFiles.files)
                        .some(existing =>
                            existing.name === file.name &&
                            existing.size === file.size
                        );


                if (!alreadyExists) {

                    selectedFiles.items.add(file);

                }

            });


            imageInput.files =
                selectedFiles.files;


            showPreviews();

        });



        function showPreviews() {

            previewContainer.innerHTML = '';


            const files =
                Array.from(selectedFiles.files);


            selectedCount.textContent =
                files.length;


            if (files.length > 0) {

                selectedInfo.classList.remove('hidden');

            } else {

                selectedInfo.classList.add('hidden');

            }


            files.forEach((file, index) => {

                const reader =
                    new FileReader();


                reader.onload = function (event) {

                    const card =
                        document.createElement('div');


                    card.className =
                        'preview-card relative rounded-2xl overflow-hidden border border-gray-200 bg-white shadow-sm';


                    card.innerHTML = `

                        <div class="relative h-32 sm:h-40 overflow-hidden">

                            <img
                                src="${event.target.result}"
                                class="preview-image w-full h-full object-cover"
                                alt="Property image">

                            ${
                                index === 0
                                ?
                                `
                                <div class="absolute top-2 left-2">

                                    <span class="
                                        bg-emerald-500
                                        text-white
                                        text-[10px]
                                        sm:text-xs
                                        font-black
                                        px-2
                                        py-1.5
                                        rounded-lg
                                        shadow">

                                        Featured

                                    </span>

                                </div>
                                `
                                :
                                ''
                            }


                            <button
                                type="button"
                                onclick="removeImage(${index})"
                                class="
                                    absolute
                                    top-2
                                    right-2
                                    w-8
                                    h-8
                                    rounded-full
                                    bg-red-500
                                    text-white
                                    font-bold
                                    shadow-lg
                                    hover:bg-red-600
                                    transition
                                    active:scale-90">

                                ×

                            </button>

                        </div>


                        <div class="px-3 py-2.5">

                            <p class="
                                text-xs
                                text-gray-500
                                truncate">

                                ${file.name}

                            </p>

                        </div>

                    `;


                    previewContainer.appendChild(card);

                };


                reader.readAsDataURL(file);

            });

        }



        function removeImage(index) {

            const newData =
                new DataTransfer();


            Array.from(selectedFiles.files)
                .forEach((file, fileIndex) => {

                    if (fileIndex !== index) {

                        newData.items.add(file);

                    }

                });


            selectedFiles =
                newData;


            imageInput.files =
                selectedFiles.files;


            showPreviews();

        }

    </script>

</body>

</html>
```
