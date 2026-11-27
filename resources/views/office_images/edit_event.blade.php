@extends('layout.main')

@section('content')
<div class="space-y-8 mt-32 relative overflow-hidden max-w-6xl mx-auto pb-16">
    <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-56 bg-gradient-to-b from-[#FD5528]/10 via-transparent to-transparent blur-3xl"></div>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('office-images.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">&larr; Back to Office Gallery</a>
            <h2 class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">{{ $officeEvent->title }}</h2>
            <p class="text-xs text-slate-500 mt-1">
                {{ $officeEvent->category }}
                @if($officeEvent->event_date)
                    &bull; {{ $officeEvent->event_date->format('M d, Y') }}
                @endif
                &bull; {{ $officeEvent->images->count() }} Photo(s)
            </p>
        </div>

        <form action="{{ route('office-images.events.destroy', $officeEvent) }}" method="POST" onsubmit="return confirm('Delete this entire event and ALL {{ $officeEvent->images->count() }} image(s) inside it? This action cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition">
                Delete Entire Event
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700 text-sm shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-700 text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 1. Event Details Form -->
    <form action="{{ route('office-images.events.update', $officeEvent) }}" method="POST" class="space-y-5 rounded-[2rem] border border-slate-200/70 bg-white/90 p-6 sm:p-8 shadow-xl backdrop-blur-xl">
        @csrf
        @method('PUT')
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-800">Event Information</h3>

        <div class="grid gap-5 md:grid-cols-3">
            <div class="md:col-span-2">
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Event Title *</label>
                <input type="text" name="title" id="title" required value="{{ old('title', $officeEvent->title) }}" class="mt-2 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
            </div>

            <div>
                <label for="event_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Event Date</label>
                <input type="date" name="event_date" id="event_date" value="{{ old('event_date', optional($officeEvent->event_date)->format('Y-m-d')) }}" class="mt-2 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
            </div>
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="category" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Category *</label>
                <select name="category" id="category" required class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category', $officeEvent->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="order" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Display Order</label>
                <input type="number" name="order" id="order" value="{{ old('order', $officeEvent->order) }}" class="mt-2 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
            </div>
        </div>

        <div>
            <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Event Description</label>
            <textarea name="description" id="description" rows="2" class="mt-2 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-[#FD5528] focus:ring-[#FD5528]">{{ old('description', $officeEvent->description) }}</textarea>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
            <div class="flex items-center gap-6">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $officeEvent->is_featured) ? 'checked' : '' }} class="h-4 w-4 rounded text-[#FD5528] focus:ring-[#FD5528]">
                    <span class="text-xs font-medium text-slate-700">Featured Event</span>
                </label>

                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $officeEvent->is_published) ? 'checked' : '' }} class="h-4 w-4 rounded text-[#FD5528] focus:ring-[#FD5528]">
                    <span class="text-xs font-medium text-slate-700">Published</span>
                </label>
            </div>

            <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2.5 text-xs font-semibold text-white shadow hover:bg-slate-800 transition">
                Save Event Details
            </button>
        </div>
    </form>

    <!-- 2. Add More Images to This Event -->
    <form action="{{ route('office-images.events.add-images', $officeEvent) }}" method="POST" enctype="multipart/form-data" class="space-y-4 rounded-[2rem] border border-slate-200/70 bg-white/90 p-6 sm:p-8 shadow-lg">
        @csrf
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-800">Add More Photos to "{{ $officeEvent->title }}"</h3>
                <p class="text-xs text-slate-500">Select multiple JPG, JPEG, PNG, or WEBP files to append to this event.</p>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <input type="file" name="images[]" multiple required accept="image/jpeg,image/png,image/webp,image/avif,image/gif" class="block w-full text-xs text-slate-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#FD5528]/10 file:text-[#FD5528] hover:file:bg-[#FD5528]/20 border border-dashed border-slate-300 rounded-xl p-2 bg-slate-50">
            <button type="submit" class="shrink-0 rounded-xl bg-[#FD5528] px-6 py-3 text-xs font-semibold text-white shadow-lg shadow-[#FD5528]/25 hover:bg-[#e94c20] transition">
                + Upload to Event
            </button>
        </div>
    </form>

    <!-- 3. Event Images Grid -->
    <div class="space-y-4">
        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-800">
            Event Photos ({{ $officeEvent->images->count() }})
        </h3>

        <div class="grid gap-5 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @forelse($officeEvent->images as $img)
                <div class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col justify-between">
                    <div class="relative h-44 bg-slate-100 overflow-hidden">
                        <img src="{{ $img->image_url }}" alt="{{ $img->alt_text }}" onerror="this.onerror=null; this.src='{{ asset('assets/images/office.jpg') }}';" class="h-full w-full object-cover" loading="lazy">
                        <span class="absolute top-2 right-2 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $img->is_published ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white' }}">
                            {{ $img->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </div>

                    <div class="p-3.5 space-y-2">
                        <h4 class="text-xs font-bold text-slate-900 truncate">{{ $img->title ?: 'Untitled Photo' }}</h4>
                        <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                            <a href="{{ route('office-images.edit', $img) }}" class="text-xs font-semibold text-slate-700 hover:text-[#FD5528]">Edit</a>
                            <form action="{{ route('office-images.destroy', $img) }}" method="POST" onsubmit="return confirm('Remove this photo from the event? Other event photos will remain intact.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete Photo</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 p-8 text-center text-xs text-slate-500">
                    No photos in this event yet. Use the upload bar above to add photos.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
