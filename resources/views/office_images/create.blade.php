@extends('layout.main')

@section('content')
<div class="space-y-6 mt-32 relative overflow-hidden max-w-4xl mx-auto">
    <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-56 bg-gradient-to-b from-[#FD5528]/10 via-transparent to-transparent blur-3xl"></div>

    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('office-images.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">&larr; Back to Office Gallery</a>
            <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Upload Office Photos</h2>
            <p class="text-xs text-slate-500">Add genuine workplace, workstation, team, and facility photographs to the public showcase.</p>
        </div>
    </div>

    @if(session('error'))
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-700 text-sm">
            {{ session('error') }}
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

    <form id="officeUploadForm" action="{{ route('office-images.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 rounded-[2rem] border border-slate-200/70 bg-white/90 p-8 shadow-xl backdrop-blur-xl">
        @csrf

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label for="category" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Category *</label>
                <select name="category" id="category" required class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="order" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Display Order</label>
                <input type="number" name="order" id="order" value="{{ old('order', 0) }}" class="mt-2 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-[#FD5528] focus:ring-[#FD5528]" placeholder="0">
            </div>
        </div>

        <div>
            <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Photo Title</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}" class="mt-2 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-[#FD5528] focus:ring-[#FD5528]" placeholder="e.g. Engineering Workstation & Dual Display Setup">
            <p class="text-[11px] text-slate-400 mt-1">Leave blank to automatically name each photo from its original filename, or enter a title prefix for batch uploads.</p>
        </div>

        <div>
            <label for="caption" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Detailed Caption / Story</label>
            <textarea name="caption" id="caption" rows="3" class="mt-2 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-[#FD5528] focus:ring-[#FD5528]" placeholder="Describe the workspace, activity, or team collaboration happening in this photo...">{{ old('caption') }}</textarea>
        </div>

        <div>
            <label for="alt_text" class="block text-xs font-bold uppercase tracking-wider text-slate-700">SEO Alt Text</label>
            <input type="text" name="alt_text" id="alt_text" value="{{ old('alt_text') }}" class="mt-2 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-sm focus:border-[#FD5528] focus:ring-[#FD5528]" placeholder="Descriptive alt text for Google Image search and accessibility">
        </div>

        <!-- Interactive Drag & Drop + Multi-File Upload Section -->
        <div id="dropzone" class="relative rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50/60 p-6 text-center transition-all hover:border-[#FD5528] hover:bg-orange-50/30">
            <svg class="mx-auto h-12 w-12 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <div class="mt-3 flex justify-center text-sm text-slate-600">
                <label for="image_file" class="relative cursor-pointer rounded-md font-semibold text-[#FD5528] hover:underline focus-within:outline-none">
                    <span>Choose photos to upload</span>
                    <input id="image_file" name="images[]" type="file" multiple accept="image/jpeg,image/png,image/webp,image/avif,image/gif" class="sr-only">
                </label>
                <p class="pl-1">or drag & drop files here</p>
            </div>
            <p class="text-xs text-slate-500 mt-1">WebP, PNG, JPG, AVIF up to 15MB each (select 1, 5, 15, or more photos)</p>
        </div>

        <!-- Selected Photos Preview Grid -->
        <div id="previewContainer" class="hidden space-y-3">
            <div class="flex items-center justify-between">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">
                    Selected Photos (<span id="selectedCount">0</span>)
                </h4>
                <button type="button" id="clearAllFilesBtn" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Clear All</button>
            </div>
            <div id="previewGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 max-h-80 overflow-y-auto p-2 rounded-xl bg-slate-50 border border-slate-200">
                <!-- Preview items inserted dynamically via JS -->
            </div>
        </div>

        <!-- Live Upload Progress Queue -->
        <div id="uploadQueueContainer" class="hidden space-y-3 rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-800" id="queueStatusTitle">
                    Uploading Photos (<span id="queueProgressCount">0</span> / <span id="queueTotalCount">0</span>)
                </span>
                <span id="queuePercentText" class="text-xs font-semibold text-[#FD5528]">0%</span>
            </div>
            <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                <div id="queueOverallBar" class="bg-[#FD5528] h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
            </div>
            <div id="queueItemsList" class="space-y-2 max-h-60 overflow-y-auto text-xs">
                <!-- Individual item progress rows -->
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <label for="manual_path" class="block text-xs font-semibold text-slate-700">Or use an existing asset path (optional)</label>
            <input type="text" name="manual_path" id="manual_path" value="{{ old('manual_path') }}" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-900" placeholder="assets/images/office.jpg">
        </div>

        <div class="flex items-center gap-6 pt-2">
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="h-4 w-4 rounded text-[#FD5528] focus:ring-[#FD5528]">
                <span class="text-xs font-medium text-slate-700">Pin as Featured Photo</span>
            </label>

            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', '1') ? 'checked' : '' }} class="h-4 w-4 rounded text-[#FD5528] focus:ring-[#FD5528]">
                <span class="text-xs font-medium text-slate-700">Publish immediately</span>
            </label>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('office-images.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">Cancel</a>
            <button type="submit" id="submitBtn" class="rounded-xl bg-[#FD5528] px-6 py-2.5 text-xs font-semibold text-white shadow-lg shadow-[#FD5528]/25 hover:bg-[#e94c20] transition active:scale-95">Save & Upload</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('image_file');
    const dropzone = document.getElementById('dropzone');
    const previewContainer = document.getElementById('previewContainer');
    const previewGrid = document.getElementById('previewGrid');
    const selectedCount = document.getElementById('selectedCount');
    const clearAllFilesBtn = document.getElementById('clearAllFilesBtn');
    const uploadForm = document.getElementById('officeUploadForm');
    const submitBtn = document.getElementById('submitBtn');
    const queueContainer = document.getElementById('uploadQueueContainer');
    const queueProgressCount = document.getElementById('queueProgressCount');
    const queueTotalCount = document.getElementById('queueTotalCount');
    const queuePercentText = document.getElementById('queuePercentText');
    const queueOverallBar = document.getElementById('queueOverallBar');
    const queueItemsList = document.getElementById('queueItemsList');

    let fileQueue = [];

    // Drag and drop events
    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('border-[#FD5528]', 'bg-orange-50/50');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('border-[#FD5528]', 'bg-orange-50/50');
        });
    });

    dropzone.addEventListener('drop', (e) => {
        if (e.dataTransfer.files && e.dataTransfer.files.length) {
            handleFiles(e.dataTransfer.files);
        }
    });

    fileInput.addEventListener('change', (e) => {
        if (e.target.files && e.target.files.length) {
            handleFiles(e.target.files);
        }
    });

    function handleFiles(files) {
        for (let i = 0; i < files.length; i++) {
            const f = files[i];
            // Avoid duplicates
            if (!fileQueue.some(item => item.name === f.name && item.size === f.size)) {
                fileQueue.push(f);
            }
        }
        renderPreviews();
    }

    function renderPreviews() {
        if (fileQueue.length === 0) {
            previewContainer.classList.add('hidden');
            previewGrid.innerHTML = '';
            selectedCount.textContent = '0';
            return;
        }

        previewContainer.classList.remove('hidden');
        previewGrid.innerHTML = '';
        selectedCount.textContent = fileQueue.length;

        fileQueue.forEach((file, index) => {
            const card = document.createElement('div');
            card.className = 'relative group rounded-xl border border-slate-200 bg-white p-2 shadow-sm text-xs flex flex-col justify-between';

            const img = document.createElement('img');
            img.className = 'h-24 w-full object-cover rounded-lg bg-slate-100';
            img.src = URL.createObjectURL(file);

            const meta = document.createElement('div');
            meta.className = 'mt-2 space-y-0.5 truncate';
            meta.innerHTML = `
                <p class="font-bold truncate text-slate-800" title="${file.name}">${file.name}</p>
                <p class="text-[10px] text-slate-400">${(file.size / 1024 / 1024).toFixed(2)} MB</p>
            `;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'absolute top-1 right-1 rounded-full bg-rose-500 text-white h-5 w-5 flex items-center justify-center opacity-80 hover:opacity-100 shadow';
            removeBtn.innerHTML = '&times;';
            removeBtn.onclick = () => {
                fileQueue.splice(index, 1);
                renderPreviews();
            };

            card.appendChild(img);
            card.appendChild(meta);
            card.appendChild(removeBtn);
            previewGrid.appendChild(card);
        });
    }

    clearAllFilesBtn.addEventListener('click', () => {
        fileQueue = [];
        fileInput.value = '';
        renderPreviews();
    });

    // Resilient AJAX Sequential Upload (never exceeds server post_max_size or execution timeouts)
    uploadForm.addEventListener('submit', async function (e) {
        // If manual path is provided and no files selected, proceed with standard submit
        const manualPath = document.getElementById('manual_path').value.trim();
        if (fileQueue.length === 0) {
            if (manualPath) {
                return true; // standard form submit
            }
            e.preventDefault();
            alert('Please select at least one photo or enter a valid asset path.');
            return false;
        }

        e.preventDefault();

        // Lock form buttons
        submitBtn.disabled = true;
        submitBtn.textContent = 'Uploading...';
        submitBtn.classList.add('opacity-70', 'cursor-not-allowed');

        queueContainer.classList.remove('hidden');
        queueItemsList.innerHTML = '';
        queueTotalCount.textContent = fileQueue.length;
        queueProgressCount.textContent = '0';
        queuePercentText.textContent = '0%';
        queueOverallBar.style.width = '0%';

        const csrfToken = document.querySelector('input[name="_token"]').value;
        const category = document.getElementById('category').value;
        let order = parseInt(document.getElementById('order').value) || 0;
        const titleBase = document.getElementById('title').value.trim();
        const caption = document.getElementById('caption').value.trim();
        const altText = document.getElementById('alt_text').value.trim();
        const isFeatured = document.querySelector('input[name="is_featured"]').checked ? '1' : '0';
        const isPublished = document.querySelector('input[name="is_published"]').checked ? '1' : '0';

        let successCount = 0;
        let failCount = 0;

        // Render queue rows
        fileQueue.forEach((file, idx) => {
            const row = document.createElement('div');
            row.id = `queue-row-${idx}`;
            row.className = 'flex items-center justify-between p-2 rounded-lg bg-white border border-slate-200';
            row.innerHTML = `
                <div class="flex items-center gap-2 truncate flex-1">
                    <span class="h-2 w-2 rounded-full bg-slate-300 status-dot"></span>
                    <span class="font-medium text-slate-700 truncate">${file.name}</span>
                    <span class="text-slate-400">(${(file.size / 1024 / 1024).toFixed(2)} MB)</span>
                </div>
                <span class="status-badge text-[11px] font-semibold text-slate-400">⏳ Queued</span>
            `;
            queueItemsList.appendChild(row);
        });

        // Upload files sequentially
        for (let i = 0; i < fileQueue.length; i++) {
            const file = fileQueue[i];
            const row = document.getElementById(`queue-row-${i}`);
            const dot = row.querySelector('.status-dot');
            const badge = row.querySelector('.status-badge');

            dot.className = 'h-2 w-2 rounded-full bg-amber-500 animate-pulse status-dot';
            badge.className = 'status-badge text-[11px] font-semibold text-amber-600';
            badge.textContent = '🔄 Uploading...';

            const formData = new FormData();
            formData.append('_token', csrfToken);
            formData.append('category', category);
            formData.append('order', (order + i).toString());
            formData.append('caption', caption);
            formData.append('is_featured', isFeatured);
            formData.append('is_published', isPublished);

            if (titleBase) {
                formData.append('title', fileQueue.length > 1 ? `${titleBase} #${i + 1}` : titleBase);
            }
            if (altText) {
                formData.append('alt_text', fileQueue.length > 1 ? `${altText} - ${file.name}` : altText);
            }

            formData.append('images[]', file);

            try {
                const response = await fetch("{{ route('office-images.store') }}", {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    successCount++;
                    dot.className = 'h-2 w-2 rounded-full bg-emerald-500 status-dot';
                    badge.className = 'status-badge text-[11px] font-bold text-emerald-600';
                    badge.textContent = '✅ Saved';
                } else {
                    failCount++;
                    dot.className = 'h-2 w-2 rounded-full bg-rose-500 status-dot';
                    badge.className = 'status-badge text-[11px] font-bold text-rose-600';
                    badge.textContent = '❌ ' + (data.error || (data.errors ? Object.values(data.errors).flat().join(', ') : 'Upload failed'));
                }
            } catch (err) {
                failCount++;
                dot.className = 'h-2 w-2 rounded-full bg-rose-500 status-dot';
                badge.className = 'status-badge text-[11px] font-bold text-rose-600';
                badge.textContent = '❌ Network Error';
            }

            // Update overall progress
            const processed = i + 1;
            queueProgressCount.textContent = processed;
            const pct = Math.round((processed / fileQueue.length) * 100);
            queuePercentText.textContent = `${pct}%`;
            queueOverallBar.style.width = `${pct}%`;
        }

        // Finished all
        submitBtn.textContent = 'Upload Complete';
        if (successCount > 0) {
            setTimeout(() => {
                window.location.href = "{{ route('office-images.index') }}";
            }, 1200);
        } else {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Retry Upload';
            submitBtn.classList.remove('opacity-70', 'cursor-not-allowed');
        }
    });
});
</script>
@endsection

