<nav x-data="{ open: false }" class="bg-blue-600 border-b border-blue-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Title -->
            <div>
                <h1 class="text-xl font-bold text-white">
                    Dashboard
                </h1>
            </div>

            <!-- Right Side -->
            <div class="hidden sm:flex sm:items-center">

                <!-- User Dropdown -->
                <div class="relative" x-data="{ dropdown: false }">
                    <button @click="dropdown = !dropdown"
                        class="flex items-center text-white font-medium focus:outline-none">
                        {{ Auth::user()->name }}
                        <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="dropdown"
                        @click.away="dropdown = false"
                        x-transition
                        class="absolute right-0 mt-2 w-32 bg-white rounded-md shadow-lg py-2 z-50">

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="block px-4 py-2 text-gray-700 hover:bg-gray-100 w-full text-left">
                                Logout
                            </button>
                        </form>

                    </div>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = !open"
                    class="text-white hover:text-gray-200 focus:outline-none focus:text-gray-200">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="sm:hidden bg-blue-700">
        <div class="pt-2 pb-3 space-y-1 px-4">

            <!-- Dashboard (mobile only text) -->
            <span class="block text-white font-semibold">Dashboard</span>

            <!-- Logout (mobile) -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="block w-full text-left text-white py-2 hover:bg-blue-800 rounded">
                    Logout
                </button>
            </form>

        </div>
    </div>
</nav>
