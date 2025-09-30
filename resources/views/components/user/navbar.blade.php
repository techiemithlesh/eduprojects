<nav x-data="{ mobileOpen: false }" class="sticky top-0 bg-white shadow-md relative z-40">
    <div class="container mx-auto flex justify-between items-center py-4 px-12 relative">
        <!-- Logo -->
        <a href="{{ url('/') }}" class="flex items-center space-x-2">
            <img src="{{ asset('images/logo.png') }}" class="h-8" alt="Logo">
            <span class="text-xl font-bold">Eduproject</span>
        </a>

        <!-- Desktop Menu -->
        <ul class="hidden md:flex space-x-8 items-center relative">
            <li><x-user.mega-menu :menu="config('menu.features')" /></li>
            <li><x-user.mega-menu :menu="config('menu.why')" /></li>
            <li><x-user.mega-menu :menu="config('menu.resources')" /></li>
            <li><x-user.mega-menu :menu="config('menu.pricing')" /></li>
        </ul>

        <!-- Actions -->
        <div class="hidden md:flex space-x-4 items-center">
            <a href="{{ route('login') }}" class="text-gray-700 hover:text-purple-600 font-medium">Login</a>
            <a href="{{ route('demo.form') }}" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 font-medium transition-colors">Book a Demo</a>
        </div>

        <!-- Mobile Hamburger -->
        <div class="md:hidden">
            <button @click="mobileOpen = !mobileOpen" class="p-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Dropdown -->
    <div x-show="mobileOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         class="md:hidden bg-white border-t border-gray-100">
        <ul class="flex flex-col p-4">
            <li class="border-b border-gray-100 last:border-b-0">
                <x-user.mega-menu :menu="config('menu.features')" :mobile="true"/>
            </li>
            <li class="border-b border-gray-100 last:border-b-0">
                <x-user.mega-menu :menu="config('menu.why')" :mobile="true"/>
            </li>
            <li class="border-b border-gray-100 last:border-b-0">
                <x-user.mega-menu :menu="config('menu.resources')" :mobile="true"/>
            </li>
            <li class="border-b border-gray-100 last:border-b-0">
                <x-user.mega-menu :menu="config('menu.pricing')" :mobile="true"/>
            </li>
            <li class="mt-6 space-y-3">
                <a href="#" class="block text-gray-700 hover:text-purple-600 font-medium py-2">Login</a>
                <a href="#" class="block bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 text-center font-medium transition-colors">Book a Demo</a>
            </li>
        </ul>
    </div>
</nav>