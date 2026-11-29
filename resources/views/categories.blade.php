<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Categories</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <x-navbar :name=$name></x-navbar>

    @if (session('category'))
        <div
            class="mx-auto my-6 flex w-full max-w-7xl items-center gap-3 rounded-lg border border-blue-200 border-l-4 border-l-blue-500 bg-blue-50 px-5 py-4 text-blue-800 shadow-sm">

            <svg class="h-5 w-5 shrink-0 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>

            <div>
                <p class="mt-0.5 text-sm">
                    {{ session('category') }}
                </p>
            </div>
        </div>
    @endif

    <div class="mt-10 flex flex-col items-center justify-center">
        <div
            class="w-full max-w-[500px] rounded-[22px] bg-white px-6 py-10 shadow-[0_12px_20px_rgba(0,0,0,0.12)] sm:px-10">



            <h1 class="mb-8 text-center text-[30px] font-normal leading-tight text-[#171e29]">
                Add Category
            </h1>

            <form action="/add-category" method="POST">
                @csrf

                {{-- Admin Name --}}
                <div class="mb-6">
                    <label for="category" class="mb-1 block text-[16px] text-[#3f4650]">
                        Category name
                    </label>

                    <input type="text" name="category" id="category" placeholder="Enter Category name"
                        class="h-[55px] w-full rounded-[16px] border border-[#d6d6d6] bg-white px-5 text-[15px] text-[#333] outline-none transition placeholder:text-[#858585] focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('category')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Login Button --}}
                <button type="submit"
                    class="h-[53px] w-full rounded-[16px] border border-blue-500 bg-[#3b7cf6] text-[22px] font-medium text-white transition hover:bg-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-200 active:scale-[0.99]">
                    Add
                </button>

            </form>
        </div>

        <section class="mx-auto max-w-4xl px-4 py-8">
            <h1 class="mb-6 text-2xl font-semibold text-slate-900">Categories List</h1>

            <!-- List wrapper (replaces <table>) -->
            <div role="table" aria-label="Categories"
                class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <!-- Header row (replaces <thead>) -->
                <div role="row"
                    class="grid grid-cols-[60px_1fr_1fr_80px] items-center gap-4 border-b border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-600 sm:grid-cols-[80px_2fr_1.5fr_100px]">
                    <div role="columnheader">S.No</div>
                    <div role="columnheader">Category</div>
                    <div role="columnheader">Creator</div>
                    <div role="columnheader" class="text-center">Action</div>
                </div>

                <!-- Body rows (replaces <tbody>) -->
                <div role="rowgroup">
                    @foreach ($categories as $category)
                        <div role="row"
                            class="grid grid-cols-[60px_1fr_1fr_80px] items-center gap-4 bg-slate-100 px-4 py-2 text-sm transition hover:bg-slate-200 sm:grid-cols-[80px_2fr_1.5fr_100px]">
                            <div role="cell">{{ $category->id }}</div>
                            <div role="cell" class="font-medium">{{ $category->name }}</div>
                            <div role="cell">{{ $category->creator }}</div>
                            <div role="cell" class="flex justify-center">
                                <a href="/category/delete/{{ $category->id }}"
                                    class="rounded-md p-1.5 text-slate-700 transition hover:bg-red-100 hover:text-red-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </a>
                                <a href="quiz-list/{{ $category->id }}/{{ $category->name }}"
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
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
    </div>


</body>

</html>
