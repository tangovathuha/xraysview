<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up</title>
    <script src="//unpkg.com/alpinejs" defer></script>
    @vite('resources/css/app.css')
</head>
<h1>
    Sign up
</h1>

<body class="bg-sky-800">

    <x-navbar />


    <div x-data="{ confirmOpen: false }" class="flex flex-col items-center justify-center min-h-screen px-4 py-10">

        <form x-ref="form" action="/registration" method="POST"
            class="bg-zinc-100 rounded-lg p-6 sm:p-8 w-full max-w-md sm:max-w-xl lg:max-w-3xl space-y-6 shadow-lg">
            @csrf

            <h1 class="text-2xl lg:text-3xl font-bold text-center">Sign Up</h1>

            <!-- jmeno, prijmeni, titul -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <x-input label="First name" type="text" name="first_name" placeholder="Peter" />
                <x-input label="Surname" type="text" name="surname" placeholder="Smith" />
                <x-input label="title" type="text" name="title" placeholder="Ing." />
            </div>

            <!-- email, tel. cislo -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <x-input label="Email" type="email" name="email" placeholder="peter.smith@gmail.com" />
                <x-input label="Phone number" type="text" name="phone_number" id="phone_number"
                    placeholder="704456156" />
            </div>

            <!-- rodne cislo -->
            <div>
                <x-input label="Personal ID" type="text" name="personal_id" id="personal_id"
                    placeholder="0152012861" />
            </div>

            <!-- Heslo -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <x-input label="Password" type="password" name="password" id="password"
                    placeholder="Password" />
                <x-input label="Password confirmation" type="password" name="password_confirmation"
                    id="password_confirmation" placeholder="Password" />
            </div>

            <!-- Souhlas -->
            <div class="flex items-center justify-center gap-2 text-sm lg:text-md mx-4">
                <input type="checkbox" name="gdpr_confirmation" id="gdpr_confirmation">
                <label for="gdpr_confirmation">I agree with <strong>Processing of Personal Data </strong></label>
                <!-- vyskakovaci okno pro terms of service -->
            </div>

            <!-- Tlačítko na přihlášení -->
            <button type="button" @click="confirmOpen = true"
                class="w-full border rounded-lg p-3 mt-4 text-white bg-blue-400 hover:bg-blue-700 duration-300 cursor-pointer">
                Sign Up
            </button> <!-- vyskakovaci okno pro opetovne potvrzeni, ze se pacient prihlasi -->

        </form>

        {{-- MODÁLNÍ OKNO PRO POTVRZENÍ REGISTRACE --}}
        <template x-teleport="body">
            <div x-show="confirmOpen"
                class="fixed top-0 left-0 z-[99] flex items-center justify-center w-screen h-screen" x-cloak>

                <!-- BACKDROP -->
                <div @click="confirmOpen=false" class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>

                <!-- MODAL WINDOW -->
                <div x-show="confirmOpen" x-transition
                    class="relative px-7 py-6 w-full bg-white border shadow-lg border-neutral-200 sm:max-w-lg sm:rounded-lg">

                    <div class="flex justify-between items-center pb-3">
                        <h3 class="text-lg font-semibold">Confirm Registration</h3>

                        <button @click="confirmOpen=false"
                            class="absolute top-0 right-0 mt-5 mr-5 w-8 h-8 text-gray-600 hover:bg-gray-100 rounded-full">
                            ✕
                        </button>
                    </div>

                    <div class="relative pb-8 w-auto">
                        <p>Are you sure you want to create your account?</p>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <button @click="confirmOpen=false" type="button" class="px-4 py-2 h-10 border rounded-md">
                            Cancel
                        </button>

                        <button type="button" @click="confirmOpen=false; $refs.form.submit()"
                            class="px-4 py-2 h-10 text-white bg-neutral-950 hover:bg-neutral-900 rounded-md">
                            Continue
                        </button>
                    </div>
                </div>
            </div>
        </template>


    </div>

</body>

<x-footer />

</html>
