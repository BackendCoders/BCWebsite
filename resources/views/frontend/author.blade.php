@extends('component.main')
@section('content')
@php
    $authorUrl = route('frontend.author', ['slug' => $author->slug]);
    $sameAs = array_values(array_filter([
        $author->linkedin_url,
        $author->twitter_url,
        $author->website_url,
    ]));

    $personSchema = array_filter([
        '@type' => 'Person',
        '@id' => $authorUrl . '#person',
        'name' => $author->name,
        'jobTitle' => $author->designation ?: null,
        'description' => $author->bio ?: null,
        'url' => $authorUrl,
        'image' => $author->photo_url ?: null,
        'sameAs' => ! empty($sameAs) ? $sameAs : null,
        'worksFor' => [
            '@type' => 'Organization',
            '@id' => 'https://backendcodersindia.com/#organization',
            'name' => 'Backend Coders India',
            'url' => 'https://backendcodersindia.com',
        ],
    ], static fn ($value) => $value !== null && $value !== '');

    $profileSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfilePage',
        'url' => $authorUrl,
        'name' => $author->name . ' — Author Profile',
        'mainEntity' => $personSchema,
    ];
@endphp

@push('head')
<script type="application/ld+json">{!! json_encode($profileSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
@endpush

<section class="relative overflow-hidden bg-[#fff9f7] pb-20 pt-28 sm:pt-36">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="mb-6 text-xs font-medium text-slate-500">
            <a href="{{ url('/') }}" class="hover:text-[#FD5528]">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('frontend.blog') }}" class="hover:text-[#FD5528]">Blog</a>
            <span class="mx-2">/</span>
            <span class="text-slate-700">{{ $author->name }}</span>
        </nav>

        {{-- Author Header Card --}}
        <div class="rounded-[2rem] border border-orange-100 bg-white p-6 shadow-xl shadow-orange-100/40 sm:p-10">
            <div class="flex flex-col gap-6 md:flex-row md:items-center md:gap-8">
                <div class="shrink-0">
                    @if($author->photo_url)
                        <img src="{{ $author->photo_url }}" alt="{{ $author->name }}" class="h-28 w-28 rounded-3xl object-cover ring-4 ring-orange-50 sm:h-32 sm:w-32">
                    @else
                        <div class="flex h-28 w-28 items-center justify-center rounded-3xl bg-gradient-to-br from-[#FD5528] to-orange-400 text-3xl font-bold text-white ring-4 ring-orange-50 sm:h-32 sm:w-32">
                            {{ strtoupper(substr($author->name, 0, 2)) }}
                        </div>
                    @endif
                </div>

                <div class="flex-1 space-y-3">
                    <span class="inline-flex items-center rounded-full bg-[#FD5528]/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-[#FD5528]">
                        Author Profile
                    </span>
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        {{ $author->name }}
                    </h1>
                    @if($author->designation)
                        <p class="text-base font-semibold text-slate-700">{{ $author->designation }}</p>
                    @endif
                    @if($author->bio)
                        <p class="max-w-3xl text-sm leading-relaxed text-slate-600 sm:text-base">{{ $author->bio }}</p>
                    @endif

                    @if(!empty($sameAs))
                        <div class="flex flex-wrap gap-3 pt-2">
                            @if($author->linkedin_url)
                                <a href="{{ $author->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:border-[#FD5528] hover:text-[#FD5528]">
                                    LinkedIn
                                </a>
                            @endif
                            @if($author->twitter_url)
                                <a href="{{ $author->twitter_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:border-[#FD5528] hover:text-[#FD5528]">
                                    Twitter / X
                                </a>
                            @endif
                            @if($author->website_url)
                                <a href="{{ $author->website_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:border-[#FD5528] hover:text-[#FD5528]">
                                    Website
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Articles by Author --}}
        <div class="mt-12">
            <div class="mb-6 flex items-center justify-between">
                <h2 class="text-2xl font-bold text-slate-900">
                    Articles by {{ $author->name }}
                </h2>
                <span class="rounded-full bg-white px-3.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-slate-200">
                    {{ $blogs->total() }} {{ Str::plural('article', $blogs->total()) }}
                </span>
            </div>

            @if($blogs->isEmpty())
                <div class="rounded-3xl border border-slate-200 bg-white p-10 text-center text-slate-500">
                    No published articles by this author yet.
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($blogs as $post)
                        <article class="group flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                            <a href="{{ route('frontend.blog-detail', $post->slug) }}" class="block aspect-[16/10] overflow-hidden bg-slate-100">
                                <img src="{{ $post->getImageUrl() }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            </a>
                            <div class="flex flex-1 flex-col p-6">
                                <div class="mb-3 flex items-center justify-between gap-2 text-xs text-slate-500">
                                    <span class="rounded-full bg-[#FD5528]/10 px-2.5 py-1 font-semibold text-[#FD5528]">
                                        {{ $post->category?->name ?? 'Insights' }}
                                    </span>
                                    <span>{{ optional($post->published_at ?? $post->created_at)->format('M d, Y') }}</span>
                                </div>
                                <h3 class="text-lg font-bold leading-snug text-slate-900 group-hover:text-[#FD5528]">
                                    <a href="{{ route('frontend.blog-detail', $post->slug) }}">{{ $post->title }}</a>
                                </h3>
                                @if($post->excerpt)
                                    <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ $post->excerpt }}</p>
                                @endif
                                <div class="mt-auto pt-4">
                                    <a href="{{ route('frontend.blog-detail', $post->slug) }}" class="inline-flex items-center text-sm font-semibold text-[#FD5528] hover:underline">
                                        Read Article &rarr;
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($blogs->hasPages())
                    <div class="mt-8">
                        {{ $blogs->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</section>
@endsection
