<nav class="bg-gray-800 text-white shadow-md">
    <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">

        <a href="{{ url('/') }}" class="text-xl font-bold">
            Training Institute Management System
        </a>

        <div class="flex flex-wrap items-center gap-4 text-sm font-medium">

            @guest
                <a href="{{ route('register') }}"
                   class="hover:text-blue-300 transition">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="hover:text-blue-300 transition">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('students.index') }}"
                   class="hover:text-blue-300 transition">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="hover:text-blue-300 transition">
                    Courses
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded bg-red-600 px-4 py-2 text-white hover:bg-red-700 transition">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
