<x-app-layout>
    @php
        $initials = collect(explode(' ', $listing->company))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
    @endphp
    <section class="text-gray-600 body-font overflow-hidden bg-gray-50 min-h-screen">
        <div class="container px-5 py-10 mx-auto">
            <div class="mb-6">
                <a href="{{ route('listings.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">&laquo; Back to all roles</a>
            </div>
            <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                <div class="mb-8 pb-6 border-b border-gray-100 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 title-font">
                            {{ $listing->title }}
                        </h1>
                        <p class="text-gray-600 mt-1 font-medium">{{ $listing->company }} &mdash; {{ $listing->location }}</p>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            @foreach($listing->tags as $tag)
                                <span class="inline-block tracking-wide text-indigo-700 bg-indigo-50 text-xs font-semibold py-1 px-2.5 rounded-full border border-indigo-200 uppercase">{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="w-16 h-16 rounded-2xl bg-indigo-600 text-white font-bold text-xl flex items-center justify-center shadow">
                        {{ $initials }}
                    </div>
                </div>
                <div class="flex flex-wrap md:flex-nowrap gap-8">
                    <div class="content w-full md:w-3/4 leading-relaxed text-gray-700 space-y-4">
                        {!! $listing->content !!}
                    </div>
                    <div class="w-full md:w-1/4">
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-5">
                            <h3 class="font-bold text-gray-900 mb-3">Role Summary</h3>
                            <p class="leading-relaxed text-sm text-gray-700 mb-4">
                                <strong>Company:</strong> {{ $listing->company }}<br>
                                <strong>Location:</strong> {{ $listing->location }}<br>
                                <strong>Posted:</strong> {{ $listing->created_at->diffForHumans() }}
                            </p>
                            <a href="{{ route('listings.apply', $listing->slug) }}" class="block text-center tracking-wide bg-indigo-600 text-white text-sm font-semibold py-2.5 px-4 rounded-lg hover:bg-indigo-700 uppercase shadow-sm">Apply Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
