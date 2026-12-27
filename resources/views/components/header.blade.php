<header class="text-gray-600 body-font border-b border-gray-200 bg-white">
    <div class="container mx-auto flex flex-wrap p-5 flex-col md:flex-row items-center">
        <a href="{{ route('listings.index') }}" class="flex title-font font-bold items-center text-gray-900 mb-4 md:mb-0">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-10 h-10 text-white p-2 bg-indigo-600 rounded-lg shadow-sm" viewBox="0 0 24 24">
                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
            </svg>
            <span class="ml-3 text-xl tracking-tight">Talent<span class="text-indigo-600">Bridge</span></span>
            <span class="ml-2 text-xs font-semibold uppercase tracking-wider px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">Jobs</span>
        </a>
        <nav class="md:ml-auto flex flex-wrap items-center text-sm font-medium justify-center">
            <a href="{{ route('listings.index') }}" class="mr-6 text-gray-700 hover:text-indigo-600">Browse Roles</a>
            <a href="{{ route('listings.index', ['tag' => 'remote']) }}" class="mr-6 text-gray-700 hover:text-indigo-600">Remote</a>
            <a href="{{ route('login') }}" class="mr-6 text-gray-700 hover:text-indigo-600">Employer Portal</a>
        </nav>
        <a href="{{ route('listings.create') }}" class="inline-flex items-center bg-indigo-600 text-white border-0 py-2 px-4 focus:outline-none hover:bg-indigo-700 rounded-lg text-sm font-semibold mt-4 md:mt-0 shadow-sm">
            Post a Role
            <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-1.5" viewBox="0 0 24 24">
                <path d="M5 12h14M12 5l7 7-7 7"></path>
            </svg>
        </a>
    </div>
</header>
