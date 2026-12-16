<nav class="bg-gray-900 text-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-white hover:text-gray-200">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2">
            @guest
                <a href="{{ url('/register') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium {{ request()->is('register') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Register
                </a>
                <a href="{{ url('/login') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium {{ request()->is('login') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Students
                </a>

                <form method="POST" action="{{ url('/logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-white cursor-pointer">
                        Log Out
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
