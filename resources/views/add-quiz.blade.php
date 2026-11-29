<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Quiz</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <x-navbar :name=$name></x-navbar>
    <div class="mt-10 flex flex-col items-center justify-center">
        @if (!Session('quizDetails'))
            <div
                class="w-full max-w-[500px] rounded-[22px] bg-white px-6 py-10 shadow-[0_12px_20px_rgba(0,0,0,0.12)] sm:px-10">



                <h1 class="mb-8 text-center text-[30px] font-normal leading-tight text-[#171e29]">
                    Add Quiz
                </h1>

                <form action="/add-quiz" method="GET">

                    {{-- Quiz Name --}}
                    <div class="mb-6">
                        <label for="quiz" class="mb-1 block text-[16px] text-[#3f4650]">
                            Quiz name
                        </label>

                        <input type="text" name="quiz" id="quiz" required placeholder="Enter quiz name"
                            class="h-[55px] w-full rounded-[16px] border border-[#d6d6d6] bg-white px-5 text-[15px] text-[#333] outline-none transition placeholder:text-[#858585] focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                        {{-- @error('category')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror --}}
                    </div>

                    <div class="mb-6">
                        <select name="category_id"
                            class="h-[55px] w-full rounded-[16px] border border-[#d6d6d6] bg-white px-5 text-[15px] text-[#333] outline-none transition placeholder:text-[#858585] focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Login Button --}}
                    <button type="submit"
                        class="h-[53px] w-full rounded-[16px] border border-blue-500 bg-[#3b7cf6] text-[22px] font-medium text-white transition hover:bg-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-200 active:scale-[0.99]">
                        Add Quiz
                    </button>

                </form>
            </div>
        @else
            <div
                class="w-full max-w-[500px] rounded-[22px] bg-white px-6 py-10 shadow-[0_12px_20px_rgba(0,0,0,0.12)] sm:px-10">


                <span class="font-bold text-green-500 mb-2.5">Topic: {{ Session('quizDetails')->name }}</span>
                <p class="flex flex-row items-center gap-2.5 font-[500] text-gray-80000">Total MCQs : <span
                        class="w-[20px] h-[20px] rounded-full bg-amber-700 text-white flex justify-center items-center text-[12px]">{{ $totalMCQs }}</span>
                    @if ($totalMCQs > 0)
                        <a class="text-blue-500 underline text-[15px]"
                            href="show-quiz/{{ Session('quizDetails')->id }}">Show Mcq</a>
                    @endif
                </p>
                <h1 class="mb-8 text-center text-[30px] font-normal leading-tight text-[#171e29]">
                    Add MCQs
                </h1>

                <form action="/add-mcq" method="POST">
                    @csrf
                    {{-- Question Name --}}
                    <div class="mb-6">
                        <label for="quiz" class="mb-1 block text-[16px] text-[#3f4650]">
                            Question name
                        </label>

                        <textarea type="text" name="question" id="quiz" placeholder="Enter your question"
                            class=" w-full rounded-[16px] border border-[#d6d6d6] bg-white px-5 text-[15px] text-[#333] outline-none transition placeholder:text-[#858585] focus:border-blue-500 focus:ring-2 focus:ring-blue-100"></textarea>

                        @error('question')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-6">
                        <input type="text" name="a" placeholder="Enter first option"
                            class="h-[55px] w-full rounded-[16px] border border-[#d6d6d6] bg-white px-5 text-[15px] text-[#333] outline-none transition placeholder:text-[#858585] focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        @error('a')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-6">
                        <input type="text" name="b" placeholder="Enter second option"
                            class="h-[55px] w-full rounded-[16px] border border-[#d6d6d6] bg-white px-5 text-[15px] text-[#333] outline-none transition placeholder:text-[#858585] focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        @error('b')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-6">
                        <input type="text" name="c" placeholder="Enter third option"
                            class="h-[55px] w-full rounded-[16px] border border-[#d6d6d6] bg-white px-5 text-[15px] text-[#333] outline-none transition placeholder:text-[#858585] focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        @error('c')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-6">
                        <input type="text" name="d" placeholder="Enter fourth option"
                            class="h-[55px] w-full rounded-[16px] border border-[#d6d6d6] bg-white px-5 text-[15px] text-[#333] outline-none transition placeholder:text-[#858585] focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        @error('d')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <select name="correct_ans"
                            class="h-[55px] w-full rounded-[16px] border border-[#d6d6d6] bg-white px-5 text-[15px] text-[#333] outline-none transition placeholder:text-[#858585] focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                            <option value="">Select right answer</option>
                            <option value="a">A</option>
                            <option value="b">B</option>
                            <option value="c">C</option>
                            <option value="d">D</option>


                        </select>
                        @error('correct_ans')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex flex-row gap-4">
                        {{-- Add more Button --}}
                        <button type="submit" name="submit" value="add-more"
                            class="h-[45px] w-full rounded-[16px] border border-blue-500 bg-[#3b7cf6] text-[15px] font-medium text-white transition hover:bg-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-200 active:scale-[0.99]">
                            Add More
                        </button>

                        {{-- Add and Submit --}}
                        <button type="submit" name="submit" value="done"
                            class="h-[45px] w-full rounded-[16px] border border-green-500 bg-green-500 text-[15px] font-medium text-white transition hover:bg-green-600 focus:outline-none focus:ring-4 focus:ring-blue-200 active:scale-[0.99]">
                            Add and Submit
                        </button>
                        <a href="/end-quiz"
                            class="h-[45px] flex justify-center items-center text-center w-full rounded-[16px] border border-red-500 bg-red-500 text-[15px] font-medium text-white transition hover:bg-red-600 focus:outline-none focus:ring-4 focus:ring-blue-200 active:scale-[0.99]">Exit
                            Quiz</a>
                    </div>


                </form>
            </div>
        @endif

    </div>
</body>

</html>
