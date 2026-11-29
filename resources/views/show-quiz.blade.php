<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Quiz</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <x-navbar :name=$name></x-navbar>


    <div class="w-full px-6 py-4">

        <!-- Heading -->
        <h2 class="text-center text-xl font-semibold text-gray-800 mb-6">
            Quiz's Name : {{ $quizName }}
        </h2>
        <a class="text-center px-4 py-2 mb-6  w-full rounded-[10px] border border-gray-600 bg-gray-600 text-[15px] font-medium text-white transition hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-blue-200 active:scale-[0.99] "
            href="/add-quiz">Back</a>

        <!-- Table -->
        <div class="w-full overflow-x-auto mt-5">
            <table class="w-full border-collapse text-left">

                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="px-2 py-3 text-sm font-bold text-gray-900">
                            MCQ Id
                        </th>
                        <th class="px-2 py-3 text-sm font-bold text-gray-900">
                            Question
                        </th>
                    </tr>
                </thead>

                <tbody class="text-sm text-gray-900">
                    @foreach ($mcqs as $mcq)
                        <tr class="bg-gray-200">
                            <td class="px-2 py-3">{{ $mcq->id }}</td>
                            <td class="px-2 py-3">
                                {{ $mcq->question }}
                            </td>
                        </tr>
                    @endforeach

                </tbody>

            </table>
        </div>

    </div>


</body>

</html>
