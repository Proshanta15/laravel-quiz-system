 <header class="w-full border-t-[3px] border-[#e5e5e5] bg-white shadow-[0_2px_8px_rgba(0,0,0,0.12)]">
     <nav class="flex min-h-[58px] items-center justify-between gap-4 px-4 py-3 sm:px-6">

         {{-- Logo / Site Name --}}
         <a href="{{ url('/') }}" class="shrink-0 text-[24px] font-medium leading-none text-[#343a40]">
             Quiz System
         </a>

         {{-- Navigation Links --}}
         <div class="flex flex-wrap items-center justify-end gap-x-5 gap-y-2 text-[16px] text-[#343a40] sm:gap-x-6">

             <a href="/dashboard" class="transition-colors hover:text-blue-600">
                 Dashboard
             </a>

             <a href="/admin-categories" class="transition-colors hover:text-blue-600">
                 Categories
             </a>

             <a href="/add-quiz" class="transition-colors hover:text-blue-600">
                 Quiz
             </a>

             <span class="whitespace-nowrap">
                 Welcome {{ $name }}
             </span>

             <a href="/admin-logout" class="transition-colors hover:text-blue-600">
                 Logout
             </a>

         </div>

     </nav>
 </header>
