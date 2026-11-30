 <header class="w-full border-t-[3px] border-[#e5e5e5] bg-white shadow-[0_2px_8px_rgba(0,0,0,0.12)]">
     <nav class="flex min-h-[58px] items-center justify-between gap-4 px-4 py-3 sm:px-6">

         {{-- Logo / Site Name --}}
         <a href="{{ url('/') }}" class="shrink-0 text-[24px] font-medium leading-none text-green-900">
             Quiz System
         </a>

         {{-- Navigation Links --}}
         <div class="flex flex-wrap items-center justify-end gap-x-5 gap-y-2 text-[16px] text-green-900 sm:gap-x-6">

             <a href="/" class="transition-colors hover:text-green-600">
                 Home
             </a>

             <a href="/" class="transition-colors hover:text-green-600">
                 Categories
             </a>
             @if (session('user'))
                 <p class="">
                     Welcome, {{ session('user')->name }}
                 </p>

                 <a href="/user-logout" class="transition-colors hover:text-green-600">
                     Logout
                 </a>
             @else
                 <a href="/user-signup" class="transition-colors hover:text-green-600">
                     Signup
                 </a>

                 <a href="/user-login" class="transition-colors hover:text-green-600">
                     Login
                 </a>
             @endif

             <a href="" class="transition-colors hover:text-green-600">
                 Blog
             </a>

         </div>

     </nav>
 </header>
