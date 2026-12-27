<x-app-layout>
    <x-hero></x-hero>
    <section class="container px-5 py-8 mx-auto">
        <div class="mb-7">
            <div class="flex flex-wrap gap-2 items-center">
                <a href="{{ route('listings.index') }}"
                   class="inline-block tracking-wide text-xs font-semibold py-1.5 px-3 rounded-full border {{ !request()->get('tag') ? 'bg-indigo-600 border-indigo-600 text-white' : 'bg-white border-gray-300 text-gray-700 hover:border-indigo-500' }}">
                    ALL ROLES
                </a>
                @foreach($tags as $tag)
                    <a href="{{ route('listings.index', ['tag' => $tag->slug]) }}"
                        class="inline-block tracking-wide text-xs font-semibold py-1.5 px-3 rounded-full border uppercase {{ $tag->slug === request()->get('tag') ? 'bg-indigo-600 border-indigo-600 text-white' : 'bg-white border-indigo-200 text-indigo-700 hover:bg-indigo-50' }}"
                    >{{ $tag->name }}</a>
                @endforeach
            </div>
        </div>
        <div class="mb-5 flex items-center justify-between px-2">
            <h2 class="text-2xl font-bold text-gray-900 title-font">Open Engineering Positions ({{ $listings->count() }})</h2>
            <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Updated Daily</span>
        </div>
        <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
            @foreach($listings as $listing)
                @php
                    $initials = collect(explode(' ', $listing->company))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                    $badgeBg = $listing->is_highlighted ? 'bg-indigo-600 text-white' : 'bg-gray-800 text-white';
                @endphp
                <a
                    href="{{ route('listings.show', $listing->slug) }}"
                    class="py-5 px-5 flex flex-wrap md:flex-nowrap items-center border-b border-gray-100 last:border-b-0 transition {{ $listing->is_highlighted ? 'bg-indigo-50 hover:bg-indigo-100' : 'bg-white hover:bg-gray-50' }}"
                >
                    <div class="md:w-14 md:mb-0 mb-3 mr-4 flex-shrink-0 flex items-center justify-center">
                        <div class="w-12 h-12 rounded-xl {{ $badgeBg }} font-bold text-sm flex items-center justify-center shadow-sm">
                            {{ $initials }}
                        </div>
                    </div>
                    <div class="md:w-5/12 mr-6 flex flex-col items-start justify-center">
                        <div class="flex items-center gap-2 mb-0.5">
                            <h3 class="text-lg font-bold text-gray-900 title-font">{{ $listing->title }}</h3>
                            @if($listing->is_highlighted)
                                <span class="text-xs font-semibold px-2 py-0.5 rounded bg-yellow-200 text-yellow-900">Featured</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-700 font-medium">
                            {{ $listing->company }} &mdash; <span class="text-gray-500 font-normal">{{ $listing->location }}</span>
                        </p>
                    </div>
                    <div class="md:flex-grow mr-4 flex flex-wrap items-center gap-1.5 my-2 md:my-0">
                        @foreach($listing->tags as $tag)
                           <span class="inline-block tracking-wide text-xs font-semibold py-0.5 px-2 rounded border border-indigo-200 uppercase {{ $tag->slug === request()->get('tag') ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-indigo-700' }}">
                               {{ $tag->name }}
                           </span>
                        @endforeach
                    </div>
                    <span class="text-xs font-medium text-gray-500 whitespace-nowrap ml-auto">
                        {{ $listing->created_at->diffForHumans() }}
                    </span>
                </a>
            @endforeach
        </div>
    </section>
</x-app-layout>
