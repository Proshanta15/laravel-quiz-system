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
            Category Name : {{ $category }}
        </h2>

        <!-- Table -->
        <div class="w-full overflow-x-auto mt-5">
            <table class="w-full border-collapse text-left">

                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="px-2 py-3 text-sm font-bold text-gray-900">
                            Quiz Id
                        </th>
                        <th class="px-2 py-3 text-sm font-bold text-gray-900">
                            Quiz Name
                        </th>
                        <th class="px-2 py-3 text-sm font-bold text-gray-900">
                            MCQ Count
                        </th>
                        <th class="px-2 py-3 text-sm font-bold text-gray-900">
                            Action
                        </th>
                    </tr>
                </thead>

                <tbody class="text-sm text-gray-900">
                    @foreach ($quizData as $item)
                        <tr class="bg-gray-200">
                            <td class="px-2 py-3">{{ $item->id }}</td>
                            <td class="px-2 py-3">
                                {{ $item->name }}
                            </td>
                            <td class="px-2 py-3">
                                {{ $item->mcq_count }}
                            </td>
                            <td class="px-2 py-3">
                                <div role="cell" class="flex justify-start">

                                    <a href="/start-quiz/{{ $item->id }}/{{ $item->name }}"
                                        class="rounded-md p-1.5 text-slate-700 transition hover:bg-green-100 hover:text-green-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-500">
                                        Attempt Quiz
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                </tbody>

            </table>
        </div>

    </div>

    <x-footer-user></x-footer-user>
</body>

</html>
