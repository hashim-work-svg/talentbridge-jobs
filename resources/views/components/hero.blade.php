<section class="text-gray-600 body-font border-b border-gray-200 bg-gray-50">
    <div class="container mx-auto flex flex-col px-5 pt-10 pb-8 justify-center items-center">
        <div class="w-full md:w-3/4 flex flex-col items-center text-center">
            <span class="inline-block text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 mb-3">
                Curated Engineering, Backend &amp; Data Science Roles
            </span>
            <h1 class="title-font sm:text-4xl text-3xl mb-3 font-bold text-gray-900 tracking-tight">
                Find your next high-impact engineering role
            </h1>
            <p class="mb-6 leading-relaxed text-gray-600 max-w-2xl">
                Verified full-time and remote opportunities across Laravel, distributed systems, Redis/NGINX architecture, and applied Data Science — with transparent stacks and direct employer links.
            </p>
            <form class="flex w-full justify-center items-center" action="{{ route('listings.index') }}" method="get">
                <div class="relative mr-3 w-full lg:w-1/2 text-left">
                    <input type="text" id="s" name="s" value="{{ request()->get('s') }}" placeholder="Search Laravel, Python, Redis, Remote..." class="w-full bg-white rounded-lg focus:ring-2 focus:ring-indigo-200 border border-gray-300 focus:border-indigo-500 text-base outline-none text-gray-800 py-2 px-4 leading-7 shadow-sm">
                </div>
                <button class="inline-flex text-white bg-indigo-600 border-0 py-2.5 px-6 focus:outline-none hover:bg-indigo-700 rounded-lg text-base font-semibold shadow-sm">Search</button>
            </form>
            <p class="text-xs mt-2.5 text-gray-500 w-full">Popular searches: Laravel, Distributed Systems, Data Science, Remote, NGINX</p>
        </div>
    </div>
</section>
