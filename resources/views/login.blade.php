
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite('resources/css/app.css')
</head>
<h1>Login</h1>

<body class="bg-sky-800">

    <x-navbar />

    <div class="flex flex-col items-center justify-center h-screen container mx-auto">
        <form action="/login" method="POST" class="flex flex-col space-y-4 w-100 w-1/3 bg-zinc-100 rounded-lg p-8">
            @csrf
            <h1 class="text-3xl font-bold flex items-center justify-center">Login</h1>

            <x-input label="Personal ID" type="text" name="personal_id" id="personal_id" placeholder="0152012861" />
            <x-input label="Password" type="password" name="password" id="password"
                placeholder="Password" />

            <x-auth-button>Log In</x-auth-button>
        </form>
    </div>
</body>

<x-footer />

</html>
