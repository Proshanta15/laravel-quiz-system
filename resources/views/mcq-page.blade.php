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

        <div class="min-h-screen bg-gray-100 flex flex-col items-center px-4 py-8">

            <!-- Quiz Heading -->
            <div class="text-center mb-5">
                <h1 class="text-3xl md:text-4xl font-bold text-green-800">
                    {{ $quizName }}
                </h1>

                <h2 class="text-[20px] font-bold text-green-800 mt-2">
                    Question No. {{ session('currentQuiz')['totalMcq'] }}
                </h2>
                <h2 class="text-lg font-bold text-green-800 mt-2">
                    {{ session('currentQuiz')['currentMcq'] }} of {{ session('currentQuiz')['totalMcq'] }}
                </h2>
            </div>

            <!-- Quiz Card -->
            <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6">
                <form action="/submit-next/{{ $mcqData->id }}" method="post">
                    @csrf
                    <!-- Question -->
                    <h3 class="text-lg font-bold text-gray-900 mb-4">
                        {{ $mcqData->question }}
                    </h3>

                    <!-- Options -->

                    <div class="space-y-4">

                        <label
                            class="flex items-center gap-3 border-2 border-gray-500 rounded-xl px-3 py-2.5 cursor-pointer hover:border-blue-500 transition">
                            <input type="radio" name="answer" value="A" class="w-4 h-4 accent-blue-600">
                            <span class="text-base text-gray-700">A) {{ $mcqData->a }}</span>
                        </label>

                        <label
                            class="flex items-center gap-3 border-2 border-gray-500 rounded-xl px-3 py-2.5 cursor-pointer hover:border-blue-500 transition">
                            <input type="radio" name="answer" value="B" class="w-4 h-4 accent-blue-600">
                            <span class="text-base text-gray-700">B) {{ $mcqData->b }}</span>
                        </label>

                        <label
                            class="flex items-center gap-3 border-2 border-gray-500 rounded-xl px-3 py-2.5 cursor-pointer hover:border-blue-500 transition">
                            <input type="radio" name="answer" value="C" class="w-4 h-4 accent-blue-600">
                            <span class="text-base text-gray-700">C) {{ $mcqData->c }}</span>
                        </label>

                        <label
                            class="flex items-center gap-3 border-2 border-gray-500 rounded-xl px-3 py-2.5 cursor-pointer hover:border-blue-500 transition">
                            <input type="radio" name="answer" value="D" class="w-4 h-4 accent-blue-600">
                            <span class="text-base text-gray-700">D) {{ $mcqData->d }}</span>
                        </label>

                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl mt-10 transition duration-200">
                        Submit and Next
                    </button>
                </form>
            </div>

        </div>

    </div>

    <x-footer-user></x-footer-user>
</body>

</html>
