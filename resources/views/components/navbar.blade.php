<nav class="bg-gray-900 text-white shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4
                flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <a href="{{ url('/') }}"
           class="text-xl font-bold tracking-tight hover:text-blue-300 transition">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2">

            @auth

                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition
                   {{ request()->routeIs('students.*')
                       ? 'bg-blue-600 text-white'
                       : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition
                   {{ request()->routeIs('courses.*')
                       ? 'bg-blue-600 text-white'
                       : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                    Courses
                </a>

                <span class="px-3 py-2 text-sm font-semibold text-gray-300 break-all">
                    {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                    @csrf

                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white
                                   px-3 py-2 rounded-md text-sm font-medium
                                   cursor-pointer transition">
                        Logout
                    </button>
                </form>

            @endauth

            @guest

                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition
                   {{ request()->routeIs('login')
                       ? 'bg-blue-600 text-white'
                       : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition
                   {{ request()->routeIs('register')
                       ? 'bg-blue-600 text-white'
                       : 'text-gray-200 hover:bg-gray-700 hover:text-white' }}">
                    Register
                </a>

            @endguest

        </div>
    </div>
</nav>