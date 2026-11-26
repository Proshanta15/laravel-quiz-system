<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f3f5f7] flex items-center justify-center p-4">

    <div class="w-full max-w-[500px] rounded-[22px] bg-white px-6 py-10 shadow-[0_12px_20px_rgba(0,0,0,0.12)] sm:px-10">

        <h1 class="mb-8 text-center text-[30px] font-normal leading-tight text-[#171e29]">
            Admin Login
        </h1>
        @error('user')
            <p class="mb-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <form action="/admin-login" method="POST">
            @csrf

            {{-- Admin Name --}}
            <div class="mb-6">
                <label for="name" class="mb-1 block text-[16px] text-[#3f4650]">
                    Admin name
                </label>

                <input type="text" name="name" id="name" placeholder="Enter Admin name"
                    class="h-[55px] w-full rounded-[16px] border border-[#d6d6d6] bg-white px-5 text-[15px] text-[#333] outline-none transition placeholder:text-[#858585] focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-5">
                <label for="password" class="mb-1 block text-[16px] text-[#3f4650]">
                    Password
                </label>

                <input type="password" name="password" id="password" placeholder="Enter Admin password"
                    class="h-[55px] w-full rounded-[16px] border border-[#d6d6d6] bg-white px-5 text-[15px] text-[#333] outline-none transition placeholder:text-[#858585] focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Login Button --}}
            <button type="submit"
                class="h-[53px] w-full rounded-[16px] border border-blue-500 bg-[#3b7cf6] text-[22px] font-medium text-white transition hover:bg-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-200 active:scale-[0.99]">
                Login
            </button>

        </form>
    </div>

</body>

</html>
