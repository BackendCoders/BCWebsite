@extends('layout.main')

@section('content')
@php
    $publishedCount = $blogs->where('is_published', true)->count();
    $draftCount = $blogs->where('is_published', false)->count();
    $featuredCount = $blogs->where('is_featured', true)->count();
@endphp

<div class="relative mx-auto mt-32 max-w-7xl space-y-6 overflow-hidden">
    <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-56 bg-gradient-to-b from-[#FD5528]/10 via-transparent to-transparent blur-3xl"></div>
    <div class="pointer-events-none absolute -left-24 top-20 -z-10 h-64 w-64 rounded-full bg-orange-400/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-24 top-28 -z-10 h-56 w-56 rounded-full bg-[#FD5528]/10 blur-3xl"></div>

    <div class="flex flex-col gap-4 rounded-[2.25rem] border border-slate-200/70 bg-white/75 p-6 shadow-2xl shadow-slate-200/40 backdrop-blur-xl lg:flex-row lg:items-center lg:justify-between">
        <div class="space-y-2">
            <span class="inline-flex items-center rounded-full bg-[#FD5528]/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-[#FD5528]">Content Hub</span>
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900">Blog posts</h2>
                <p class="mt-1 max-w-2xl text-sm text-slate-500">Manage articles, SEO fields, FAQ sections, and public previews from one place.</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @if(\Illuminate\Support\Facades\Route::has('authors.index') && \App\Models\Blog::authorsTableReady())
                <a href="{{ route('authors.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    Manage Authors
                </a>
            @endif
            <a href="{{ route('blogs.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-[#FD5528] px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-[#FD5528]/25 transition hover:bg-[#e94c20] hover:shadow-xl hover:shadow-[#FD5528]/30 active:scale-[0.98]">
                + Add Blog
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700 shadow-sm shadow-emerald-100/60">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-[1.75rem] border border-slate-200/70 bg-white p-5 shadow-lg shadow-slate-200/40">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Total</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $blogs->count() }}</p>
            <p class="mt-1 text-sm text-slate-500">All blog entries</p>
        </div>
        <div class="rounded-[1.75rem] border border-slate-200/70 bg-white p-5 shadow-lg shadow-slate-200/40">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Published</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $publishedCount }}</p>
            <p class="mt-1 text-sm text-slate-500">Visible on the public site</p>
        </div>
        <div class="rounded-[1.75rem] border border-slate-200/70 bg-white p-5 shadow-lg shadow-slate-200/40">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Featured</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $featuredCount }}</p>
            <p class="mt-1 text-sm text-slate-500">Highlighted in cards and hero sections</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-[2rem] border border-slate-200/70 bg-white/90 shadow-xl shadow-slate-200/40 backdrop-blur-xl">
        <div class="flex flex-col gap-3 border-b border-slate-200/70 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-slate-900">All blog posts</h3>
                <p class="text-sm text-slate-500">Review titles, publish state, featured state, and quick actions.</p>
            </div>

            <div class="w-full sm:w-auto">
                <input type="text" placeholder="Search blog posts..." class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#FD5528] focus:ring-4 focus:ring-[#FD5528]/10 sm:w-80">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200/70 text-left">
                <thead class="bg-gradient-to-r from-orange-50 to-white text-xs uppercase tracking-[0.2em] text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Blog</th>
                        <th class="px-6 py-4 font-semibold">SEO</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold">Date</th>
                        <th class="px-6 py-4 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70">
                    @forelse($blogs as $blog)
                        <tr class="transition hover:bg-orange-50/40">
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-4">
                                    @if($blog->image)
                                        <img alt="" src="{{ $blog->getImageUrl() }}" alt="{{ $blog->title }}" class="h-14 w-20 rounded-2xl object-cover ring-1 ring-slate-200 shadow-sm">
                                    @else
                                        <div class="flex h-14 w-20 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 text-xs font-semibold text-slate-400">No image</div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-900">{{ $blog->title }}</p>
                                        <p class="mt-1 text-sm text-slate-500 line-clamp-2">
                                            {{ $blog->excerpt ? \Illuminate\Support\Str::limit($blog->excerpt, 90) : 'No excerpt yet.' }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="space-y-2">
                                    <span class="inline-flex rounded-full bg-[#FD5528]/10 px-3 py-1 text-xs font-semibold text-[#FD5528] ring-1 ring-[#FD5528]/10">
                                        {{ $blog->category?->name ?? 'Uncategorized' }}
                                    </span>
                                    <div>
                                        @if($blog->resolved_author)
                                            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                                By {{ $blog->resolved_author->name }}
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-amber-500/15 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-amber-500/20">
                                                Needs Author
                                            </span>
                                        @endif
                                    </div>
                                    @if($blog->is_featured)
                                        <div>
                                            <span class="inline-flex rounded-full bg-fuchsia-500/10 px-3 py-1 text-xs font-semibold text-fuchsia-600 ring-1 ring-fuchsia-500/10">Featured</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                @if($blog->is_published)
                                    <span class="rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-600 ring-1 ring-emerald-500/10">Published</span>
                                @else
                                    <span class="rounded-full bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-600 ring-1 ring-amber-500/10">Draft</span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-slate-500">
                                {{ optional($blog->published_at ?? $blog->created_at)->format('d M, Y') ?? '—' }}
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="inline-flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('blogs.show', $blog) }}" class="rounded-xl bg-emerald-500/10 px-3 py-2 text-sm font-semibold text-emerald-600 transition hover:bg-emerald-500/20 hover:text-emerald-700">
                                        View
                                    </a>
                                    <a href="{{ route('blogs.edit', $blog) }}" class="rounded-xl bg-sky-500/10 px-3 py-2 text-sm font-semibold text-sky-600 transition hover:bg-sky-500/20 hover:text-sky-700">
                                        Edit
                                    </a>
                                    <form action="{{ route('blogs.destroy', $blog) }}" method="POST" onsubmit="return confirm('Delete this blog post?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl bg-rose-500/10 px-3 py-2 text-sm font-semibold text-rose-600 transition hover:bg-rose-500/20 hover:text-rose-700">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#FD5528]/10 text-lg font-bold text-[#FD5528]">+</div>
                                <p class="text-base font-semibold text-slate-700">No blog posts found.</p>
                                <p class="mt-1 text-sm text-slate-500">Create your first post to start filling the blog feed.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
