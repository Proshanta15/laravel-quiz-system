<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz List</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <x-user-navbar></x-user-navbar>


    <div class="flex flex-col items-center bg-gray-100 min-h-screen w-full px-6 py-4">

        <!-- Heading -->
        <h2 class="text-center text-xl font-semibold text-gray-800 mb-6">
            Quiz Name : {{ $quizName }}
        </h2>

        <section class="flex flex-col items-center px-4 pt-8 pb-16 text-center">
            <p class="text-lg sm:text-xl font-bold text-[#2f6844]">
                This Quiz contains {{ $quizCount }} Questions and no limit to attempt this Quiz
            </p>

            <h2 class="mt-8 text-[27px] font-bold text-[#2f6844]">
                Good Luck
            </h2>
            @if (session('user'))
                <a href="/mcq/{{ session('firstMCQ')->id . '/' . $quizName }}"
                    class="mt-12 inline-block rounded-md bg-[#3f7ffb] px-5 py-2.5 text-lg text-white transition hover:bg-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-300">
                    Start Quiz
                </a>
            @else
                <div class="flex flex-row gap-2.5">
                    <a href="/user-signup-quiz"
                        class="mt-12 inline-block rounded-md bg-[#3f7ffb] px-5 py-2.5 text-md text-white transition hover:bg-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-300">
                        SignUp for Start Quiz
                    </a>
                    <a href="/user-login-quiz"
                        class="mt-12 inline-block rounded-md bg-[#3f7ffb] px-5 py-2.5 text-md text-white transition hover:bg-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-300">
                        Login for Start Quiz
                    </a>
                </div>
            @endif

        </section>

    </div>

    <x-footer-user></x-footer-user>
</body>

</html>
