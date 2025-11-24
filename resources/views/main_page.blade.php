<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Page</title>
    @vite('resources/css/app.css')
</head>
<h1>Main Page</h1>

<body class="bg-sky-800"><!-- RESPONZIVITA NA MALOU, STŘEDNÍ A VELKOU OBRAZOVKU!!! -->

    <x-navbar />

    <main>
        <section
            class="flex items-center justify-center bg-cover bg-center min-h-[calc(80vh-80px)]  text-white text-center"
            style="background-image:url('{{ asset('pics/xray_main.jpg') }}')">
            <div class="bg-black/50 p-8 rounded-3xl">
                <h1 class="text-5xl font-bold mb-4">Welcome to XraysView</h1>
                <p>Your trusted platform for managing and viewing your X-ray images securely online.</p>
            </div>
        </section>

        <section class="max-w-4xl mx-auto py-12 px-6">
            <h2 class="text-3xl font-bold text-white mb-6 border-l-4 border-cyan-400 pl-3">Features</h2>
            <ul class="space-y-4 text-white/90 text-lg">
                <li class="flex items-start space-x-3">
                    <span class="text-cyan-400 text-xl">•</span>
                    <span>Secure storage of X-ray images</span>
                </li>

                <li class="flex items-start space-x-3">
                    <span class="text-cyan-400 text-xl">•</span>
                    <span>Easy access from any device</span>
                </li>

                <li class="flex items-start space-x-3">
                    <span class="text-cyan-400 text-xl">•</span>
                    <span>Share images with healthcare providers</span>
                </li>

                <li class="flex items-start space-x-3">
                    <span class="text-cyan-400 text-xl">•</span>
                    <span>User-friendly interface</span>
                </li>
            </ul>
        </section>

        <section class="max-w-4xl mx-auto py-12 px-6">
            <h2 class="text-3xl font-bold text-white mb-4">Get Started</h2>

            <p class="text-white/90 text-lg mb-6">
                Sign up today to take control of your X-ray images and health records.
            </p>

            <a href="{{ route('register') }}"
                class="block mx-auto text-white text-3xl font-semibold py-3 px-12 rounded-xl underline underline-offset-2">
                Create an Account
            </a>
        </section>

    </main>


</body>

<x-footer />

</html>
