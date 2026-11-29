<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz List</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <x-navbar :name=$name></x-navbar>


    <div class="w-full px-6 py-4">

        <!-- Heading -->
        <h2 class="text-center text-xl font-semibold text-gray-800 mb-6">
            Category Name : {{ $category }}
        </h2>
        <a class="text-center px-4 py-2 mb-6  w-full rounded-[10px] border border-gray-600 bg-gray-600 text-[15px] font-medium text-white transition hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-blue-200 active:scale-[0.99] "
            href="/admin-categories">Back</a>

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
                                <div role="cell" class="flex justify-start">

                                    <a href="/show-quiz/{{ $item->id }}/{{ $item->name }}"
                                        class="rounded-md p-1.5 text-slate-700 transition hover:bg-green-100 hover:text-green-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                </tbody>

            </table>
        </div>

    </div>


</body>

</html>
