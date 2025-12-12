<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pixel Positions</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&family=Hanken+Grotesk:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    @vite('resources/css/app.css')
</head>

<body class="bg-slate-900 text-white">

    <div class="px-10">
        <nav class="flex items-center justify-between border-b border-b-white/10 py-4">
            <div>
                <a href="/">
                    <img src="{{ Vite::asset('resources/images/logo.svg') }}" alt="">
                </a>
            </div>
            <div>

                <ul class="flex items-center space-x-6 font-bold">
                    <li>
                        <a href="/jobs">Jobs</a>
                    </li>

                    <li>
                        <a href="/career">Careers</a>
                    </li>

                    <li>
                        <a href="/salaries">Salaries</a>
                    </li>

                    <li>
                        <a href="/companies">Companies</a>
                    </li>
                </ul>
            </div>
            @auth
                <div class="flex items-center gap-6">
                    <div>
                        <a href="/jobs/create">Post Job</a>
                    </div>
                    <form method="POST" action="/logout">
                        @csrf
                        <x-forms.button type="submit">Log Out</x-form-button>
                    </form>
                </div>
            @endauth

            @guest
                <ul class="flex items-center space-x-6 font-bold">
                    <li>
                        <a href="/register">Sign Up</a>
                    </li>
                    <li>
                        <a href="/login">Log In</a>
                    </li>
                </ul>
            @endguest
        </nav>

        <main class="my-10 max-w-[986px] mx-auto">
            {{ $slot }}
        </main>
    </div>

</body>

</html>
