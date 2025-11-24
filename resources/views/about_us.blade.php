<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-sky-800 text-white">

    <x-navbar />

    <section class="pt-28 max-w-2xl lg:max-w-4xl mx-auto px-6 lg:px-12 py-16 lg:px-24 space-y-8 lg:space-y-10">

        <h1 class="text-2xl lg:text-4xl font-bold text-center mb-6 lg:mb-10">About XraysView</h1>

        <p class="text-md lg:text-lg leading-relaxed">
            XraysView is a secure digital platform designed to help patients easily access, store,
            and manage their X-ray images online. We believe that every patient should have full
            control over their medical imaging data — anytime, anywhere.
        </p>

        <h2 class="text-xl lg:text-3xl font-semibold mt-8">Our Mission</h2>
        <p class="text-md lg:text-lg leading-relaxed">
            Our mission is to make radiology data accessible, organized, and meaningful for patients.
            We aim to simplify communication between healthcare providers and patients by offering a safe
            and intuitive way to share images and information.
        </p>

        <h2 class="text-xl lg:text-3xl font-semibold mt-8">What We Offer</h2>
        <ul class="list-disc list-inside space-y-2 text-md lg:text-lg">
            <li>Secure cloud storage for all your X-ray images</li>
            <li>Easy access from any device</li>
            <li>Share imaging results with healthcare specialists</li>
            <li>User-friendly interface for smooth navigation</li>
            <li>Tools to keep track of your medical imaging history</li>
        </ul>

        <h2 class="text-xl lg:text-3xl font-semibold mt-8">Our Commitment</h2>
        <p class="text-md lg:text-lg leading-relaxed pb-20">
            Your privacy and data protection are our top priorities. XraysView is developed with strong
            security standards to ensure that all medical information remains safe and confidential.
        </p>

    </section>

    <x-footer />

</body>

</html>
