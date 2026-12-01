@extends('layout.main')

@section('content')
<div class="relative mx-auto mt-32 max-w-7xl space-y-6 overflow-hidden">
    <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-56 bg-gradient-to-b from-[#FD5528]/10 via-transparent to-transparent blur-3xl"></div>

    <div class="flex flex-col gap-4 rounded-[2.25rem] border border-slate-200/70 bg-white/75 p-6 shadow-2xl shadow-slate-200/40 backdrop-blur-xl lg:flex-row lg:items-center lg:justify-between">
        <div class="space-y-2">
            <span class="inline-flex items-center rounded-full bg-[#FD5528]/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-[#FD5528]">Authorship & E-E-A-T</span>
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900">Blog Authors</h2>
                <p class="mt-1 max-w-2xl text-sm text-slate-500">Manage named author profiles, biographies, designations, and social links for blog posts.</p>
            </div>
        </div>

        <a href="{{ route('blogs.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
            &larr; Back to Blogs
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700 shadow-sm">
            <ul class="list-disc pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($unassignedBlogsCount > 0)
        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 shadow-sm">
            <strong>{{ $unassignedBlogsCount }}</strong> blog post(s) currently have no assigned author. Open <a href="{{ route('blogs.index') }}" class="font-semibold underline">Blog posts</a> and edit each post to assign its author.
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Create Author Form --}}
        <div class="rounded-[2rem] border border-slate-200/70 bg-white p-6 shadow-xl shadow-slate-200/40 lg:col-span-1">
            <h3 class="text-lg font-semibold text-slate-900">Add New Author</h3>
            <p class="mt-1 text-xs text-slate-500">Create a verified author profile to credit articles.</p>

            <form action="{{ route('authors.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700">Full Name *</label>
                    <input type="text" name="name" required value="{{ old('name') }}" placeholder="e.g. Ravindra Verma" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 outline-none focus:border-[#FD5528]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Slug (optional)</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" placeholder="auto-generated-from-name" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 outline-none focus:border-[#FD5528]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Designation / Role</label>
                    <input type="text" name="designation" value="{{ old('designation') }}" placeholder="e.g. Senior Laravel Developer" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 outline-none focus:border-[#FD5528]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Short Biography</label>
                    <textarea name="bio" rows="4" placeholder="Experience, specialties, and background..." class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 outline-none focus:border-[#FD5528]">{{ old('bio') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Photo Upload</label>
                    <input type="file" name="photo_file" accept="image/*" class="mt-1 w-full text-sm text-slate-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Or Existing Asset Path / URL</label>
                    <input type="text" name="photo" value="{{ old('photo') }}" placeholder="assets/images/..." class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 outline-none focus:border-[#FD5528]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">LinkedIn URL</label>
                    <input type="url" name="linkedin_url" value="{{ old('linkedin_url') }}" placeholder="https://www.linkedin.com/in/..." class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 outline-none focus:border-[#FD5528]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Twitter / X URL</label>
                    <input type="url" name="twitter_url" value="{{ old('twitter_url') }}" placeholder="https://x.com/..." class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 outline-none focus:border-[#FD5528]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Website URL</label>
                    <input type="url" name="website_url" value="{{ old('website_url') }}" placeholder="https://..." class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 outline-none focus:border-[#FD5528]">
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-[#FD5528]">
                    Active author profile
                </label>

                <button type="submit" class="w-full rounded-2xl bg-[#FD5528] px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-[#FD5528]/25 transition hover:bg-[#e94c20]">
                    Create Author
                </button>
            </form>
        </div>

        {{-- Existing Authors List & Inline Edit --}}
        <div class="space-y-4 lg:col-span-2">
            @forelse($authors as $author)
                <div class="rounded-[2rem] border border-slate-200/70 bg-white p-6 shadow-xl shadow-slate-200/40">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex items-center gap-4">
                            @if($author->photo_url)
                                <img src="{{ $author->photo_url }}" alt="{{ $author->name }}" class="h-14 w-14 rounded-2xl object-cover ring-1 ring-slate-200">
                            @else
                                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-sm font-bold text-slate-500">
                                    {{ strtoupper(substr($author->name, 0, 2)) }}
                                </div>
                            @endif
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="text-lg font-bold text-slate-900">{{ $author->name }}</h4>
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">{{ $author->blogs_count }} posts</span>
                                    @if(!$author->is_active)
                                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-700">Inactive</span>
                                    @endif
                                </div>
                                <p class="text-sm text-[#FD5528]">{{ $author->designation ?: 'No designation set' }}</p>
                                <p class="text-xs text-slate-400">
                                    <a href="{{ route('frontend.author', $author->slug) }}" target="_blank" class="hover:underline">/author/{{ $author->slug }}</a>
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('authors.destroy', $author) }}" method="POST" onsubmit="return confirm('Delete this author? Posts will remain published as unassigned.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-xl bg-rose-500/10 px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-500/20">
                                Delete
                            </button>
                        </form>
                    </div>

                    <details class="mt-4 rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                        <summary class="cursor-pointer text-sm font-semibold text-slate-700">Edit Author Profile</summary>
                        <form action="{{ route('authors.update', $author) }}" method="POST" enctype="multipart/form-data" class="mt-4 grid gap-3 sm:grid-cols-2">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="block text-xs font-medium text-slate-600">Full Name *</label>
                                <input type="text" name="name" required value="{{ $author->name }}" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600">Slug</label>
                                <input type="text" name="slug" value="{{ $author->slug }}" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-slate-600">Designation</label>
                                <input type="text" name="designation" value="{{ $author->designation }}" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-slate-600">Bio</label>
                                <textarea name="bio" rows="3" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">{{ $author->bio }}</textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600">Replace Photo</label>
                                <input type="file" name="photo_file" accept="image/*" class="mt-1 w-full text-xs text-slate-600">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600">Photo Path / URL</label>
                                <input type="text" name="photo" value="{{ $author->photo }}" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600">LinkedIn URL</label>
                                <input type="url" name="linkedin_url" value="{{ $author->linkedin_url }}" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600">Twitter / X URL</label>
                                <input type="url" name="twitter_url" value="{{ $author->twitter_url }}" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600">Website URL</label>
                                <input type="url" name="website_url" value="{{ $author->website_url }}" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                            </div>
                            <div class="flex items-center">
                                <label class="flex items-center gap-2 text-sm text-slate-700">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" value="1" @checked($author->is_active) class="rounded border-slate-300 text-[#FD5528]">
                                    Active
                                </label>
                            </div>
                            <div class="sm:col-span-2">
                                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-800">
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </details>
                </div>
            @empty
                <div class="rounded-[2rem] border border-slate-200/70 bg-white p-10 text-center text-slate-500">
                    No authors created yet.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
