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

        <!-- Event Grouping Configuration -->
        <div class="rounded-2xl border border-orange-200/70 bg-orange-50/40 p-5 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="create_event" id="create_event" value="1" {{ old('create_event', $selectedEventId ? '1' : '') ? 'checked' : '' }} class="h-4 w-4 rounded text-[#FD5528] focus:ring-[#FD5528]">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-800">Group Photos Under One Event Album</span>
                </label>
                <span class="text-[11px] text-slate-500">e.g. Diwali Celebration 2026</span>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label for="office_event_id" class="block text-xs font-semibold text-slate-700">Attach to Existing Event (Optional)</label>
                    <select name="office_event_id" id="office_event_id" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 shadow-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
                        <option value="">-- Create New Event (using Title below) --</option>
                        @foreach($events ?? [] as $ev)
                            <option value="{{ $ev->id }}" {{ (string) old('office_event_id', $selectedEventId) === (string) $ev->id ? 'selected' : '' }}>
                                {{ $ev->title }} ({{ $ev->category }}{{ $ev->event_date ? ' • ' . $ev->event_date->format('M d, Y') : '' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="event_date" class="block text-xs font-semibold text-slate-700">Event Date (Optional)</label>
                    <input type="date" name="event_date" id="event_date" value="{{ old('event_date') }}" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 shadow-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
                </div>
            </div>
        </div>

        <div>
            <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Event / Photo Title</label>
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
        <div id="clientErrorBox" class="hidden rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-700"></div>

        <div id="dropzone" class="relative rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50/60 p-6 sm:p-8 text-center transition-all hover:border-[#FD5528] hover:bg-orange-50/30">
            <svg class="mx-auto h-12 w-12 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <div class="mt-4 flex flex-col sm:flex-row items-center justify-center gap-2 text-sm text-slate-600">
                <label for="image_file" class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-white border border-slate-300 px-4 py-2 text-xs font-semibold text-[#FD5528] shadow-sm hover:bg-orange-50 hover:border-[#FD5528] transition focus-within:ring-2 focus-within:ring-[#FD5528]">
                    <span>Browse Images</span>
                    <input id="image_file" name="images[]" type="file" multiple accept="image/jpeg,image/png,image/webp,image/avif,image/gif,.jpg,.jpeg,.png,.webp" class="sr-only">
                </label>
                <span>or drag &amp; drop multiple photos here</span>
            </div>
            <p class="text-xs text-slate-500 mt-2">JPG, JPEG, PNG, WEBP up to 15MB each (add more batches anytime before uploading)</p>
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
            <div id="queueSummaryBanner" class="hidden rounded-xl p-3 text-xs font-medium"></div>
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

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('office-images.index') }}" class="w-full sm:w-auto text-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">Cancel</a>
            <button type="submit" id="submitBtn" class="w-full sm:w-auto rounded-xl bg-[#FD5528] px-6 py-2.5 text-xs font-semibold text-white shadow-lg shadow-[#FD5528]/25 hover:bg-[#e94c20] transition active:scale-95">Upload All</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('image_file');
    const dropzone = document.getElementById('dropzone');
    const clientErrorBox = document.getElementById('clientErrorBox');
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
    const queueSummaryBanner = document.getElementById('queueSummaryBanner');

    const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/avif', 'image/gif'];
    const ALLOWED_EXTS = /\.(jpe?g|png|webp|avif|gif)$/i;
    const MAX_FILE_SIZE = 15 * 1024 * 1024; // 15MB
    const MAX_BATCH_FILES = 30;

    let fileQueue = [];
    let objectUrls = [];
    let isUploading = false;

    function showClientErrors(messages) {
        if (!messages.length) {
            clientErrorBox.classList.add('hidden');
            clientErrorBox.innerHTML = '';
            return;
        }
        clientErrorBox.innerHTML = '';
        const list = document.createElement('ul');
        list.className = 'list-disc pl-4 space-y-1';
        messages.forEach(msg => {
            const li = document.createElement('li');
            li.textContent = msg;
            list.appendChild(li);
        });
        clientErrorBox.appendChild(list);
        clientErrorBox.classList.remove('hidden');
    }

    function revokeAllObjectUrls() {
        objectUrls.forEach(url => URL.revokeObjectURL(url));
        objectUrls = [];
    }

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
            fileInput.value = ''; // Allow re-selecting a previously removed file
        }
    });

    function handleFiles(files) {
        const errors = [];
        for (let i = 0; i < files.length; i++) {
            const f = files[i];
            const validType = ALLOWED_TYPES.includes(f.type) || ALLOWED_EXTS.test(f.name);
            if (!validType) {
                errors.push(`${f.name}: Unsupported format. Use JPG, JPEG, PNG, or WEBP.`);
                continue;
            }
            if (f.size > MAX_FILE_SIZE) {
                errors.push(`${f.name}: Exceeds 15MB maximum file size.`);
                continue;
            }
            if (fileQueue.some(item => item.name === f.name && item.size === f.size)) {
                continue; // Skip duplicate selection
            }
            if (fileQueue.length >= MAX_BATCH_FILES) {
                errors.push(`Maximum ${MAX_BATCH_FILES} images allowed per batch.`);
                break;
            }
            fileQueue.push(f);
        }
        showClientErrors(errors);
        renderPreviews();
    }

    function updateSubmitButtonLabel() {
        if (isUploading) return;
        submitBtn.textContent = fileQueue.length > 0 ? `Upload All (${fileQueue.length})` : 'Upload All';
    }

    function renderPreviews() {
        revokeAllObjectUrls();

        if (fileQueue.length === 0) {
            previewContainer.classList.add('hidden');
            previewGrid.innerHTML = '';
            selectedCount.textContent = '0';
            updateSubmitButtonLabel();
            return;
        }

        previewContainer.classList.remove('hidden');
        previewGrid.innerHTML = '';
        selectedCount.textContent = fileQueue.length;
        updateSubmitButtonLabel();

        fileQueue.forEach((file, index) => {
            const card = document.createElement('div');
            card.className = 'relative group rounded-xl border border-slate-200 bg-white p-2 shadow-sm text-xs flex flex-col justify-between';

            const url = URL.createObjectURL(file);
            objectUrls.push(url);

            const img = document.createElement('img');
            img.className = 'h-24 w-full object-cover rounded-lg bg-slate-100';
            img.src = url;
            img.alt = file.name;

            const meta = document.createElement('div');
            meta.className = 'mt-2 space-y-0.5 truncate';

            const nameEl = document.createElement('p');
            nameEl.className = 'font-bold truncate text-slate-800';
            nameEl.title = file.name;
            nameEl.textContent = file.name;

            const sizeEl = document.createElement('p');
            sizeEl.className = 'text-[10px] text-slate-400';
            sizeEl.textContent = file.size < 1024 * 1024
                ? `${Math.max(1, Math.round(file.size / 1024))} KB`
                : `${(file.size / 1024 / 1024).toFixed(2)} MB`;

            meta.appendChild(nameEl);
            meta.appendChild(sizeEl);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.setAttribute('aria-label', `Remove ${file.name}`);
            removeBtn.className = 'absolute top-1.5 right-1.5 rounded-full bg-rose-500 text-white h-7 w-7 sm:h-5 sm:w-5 flex items-center justify-center opacity-90 sm:opacity-80 hover:opacity-100 shadow transition';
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
        showClientErrors([]);
        renderPreviews();
    });

    // Resilient AJAX Sequential Upload (never exceeds server post_max_size or execution timeouts)
    uploadForm.addEventListener('submit', async function (e) {
        if (isUploading) {
            e.preventDefault();
            return false;
        }

        // If manual path is provided and no files selected, proceed with standard submit
        const manualPath = document.getElementById('manual_path').value.trim();
        if (fileQueue.length === 0) {
            if (manualPath) {
                return true; // standard form submit
            }
            e.preventDefault();
            showClientErrors(['Please select at least one photo or enter a valid asset path.']);
            return false;
        }

        e.preventDefault();
        showClientErrors([]);

        isUploading = true;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Uploading...';
        submitBtn.classList.add('opacity-70', 'cursor-not-allowed');

        queueContainer.classList.remove('hidden');
        queueSummaryBanner.classList.add('hidden');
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
        const failedQueue = [];
        const batchSnapshot = [...fileQueue];
        const createEventChecked = document.getElementById('create_event')?.checked ?? false;
        const eventDateVal = document.getElementById('event_date')?.value || '';
        let activeEventId = document.getElementById('office_event_id')?.value || '';

        // Render queue rows safely
        batchSnapshot.forEach((file, idx) => {
            const row = document.createElement('div');
            row.id = `queue-row-${idx}`;
            row.className = 'flex items-center justify-between gap-2 p-2 rounded-lg bg-white border border-slate-200';

            const left = document.createElement('div');
            left.className = 'flex items-center gap-2 truncate flex-1';

            const dot = document.createElement('span');
            dot.className = 'h-2 w-2 shrink-0 rounded-full bg-slate-300 status-dot';

            const nameSpan = document.createElement('span');
            nameSpan.className = 'font-medium text-slate-700 truncate';
            nameSpan.textContent = file.name;

            const sizeSpan = document.createElement('span');
            sizeSpan.className = 'text-slate-400 shrink-0';
            sizeSpan.textContent = `(${(file.size / 1024 / 1024).toFixed(2)} MB)`;

            left.appendChild(dot);
            left.appendChild(nameSpan);
            left.appendChild(sizeSpan);

            const badge = document.createElement('span');
            badge.className = 'status-badge text-[11px] font-semibold text-slate-400 shrink-0';
            badge.textContent = '⏳ Queued';

            row.appendChild(left);
            row.appendChild(badge);
            queueItemsList.appendChild(row);
        });

        // Upload files sequentially
        for (let i = 0; i < batchSnapshot.length; i++) {
            const file = batchSnapshot[i];
            const row = document.getElementById(`queue-row-${i}`);
            const dot = row.querySelector('.status-dot');
            const badge = row.querySelector('.status-badge');

            dot.className = 'h-2 w-2 shrink-0 rounded-full bg-amber-500 animate-pulse status-dot';
            badge.className = 'status-badge text-[11px] font-semibold text-amber-600 shrink-0';
            badge.textContent = '🔄 Uploading...';

            const formData = new FormData();
            formData.append('_token', csrfToken);
            formData.append('category', category);
            formData.append('order', (order + i).toString());
            formData.append('caption', caption);
            formData.append('is_featured', isFeatured);
            formData.append('is_published', isPublished);

            if (activeEventId) {
                formData.append('office_event_id', activeEventId);
            } else if (createEventChecked || eventDateVal) {
                formData.append('create_event', '1');
                if (eventDateVal) {
                    formData.append('event_date', eventDateVal);
                }
                if (titleBase) {
                    formData.append('event_title', titleBase);
                }
            }

            if (titleBase) {
                formData.append('title', batchSnapshot.length > 1 ? `${titleBase} #${i + 1}` : titleBase);
            }
            if (altText) {
                formData.append('alt_text', batchSnapshot.length > 1 ? `${altText} - ${file.name}` : altText);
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

                const isJson = (response.headers.get('content-type') || '').includes('application/json');
                const data = isJson ? await response.json() : {};

                if (response.ok && data.success) {
                    successCount++;
                    if (!activeEventId && data.event_id) {
                        activeEventId = String(data.event_id);
                    }
                    dot.className = 'h-2 w-2 shrink-0 rounded-full bg-emerald-500 status-dot';
                    badge.className = 'status-badge text-[11px] font-bold text-emerald-600 shrink-0';
                    badge.textContent = '✅ Saved';
                } else {
                    failedQueue.push(file);
                    dot.className = 'h-2 w-2 shrink-0 rounded-full bg-rose-500 status-dot';
                    badge.className = 'status-badge text-[11px] font-bold text-rose-600 shrink-0';
                    badge.textContent = '❌ ' + (data.error || (data.errors ? Object.values(data.errors).flat().join(', ') : `HTTP ${response.status}`));
                }
            } catch (err) {
                failedQueue.push(file);
                dot.className = 'h-2 w-2 shrink-0 rounded-full bg-rose-500 status-dot';
                badge.className = 'status-badge text-[11px] font-bold text-rose-600 shrink-0';
                badge.textContent = '❌ Network Error';
            }

            const processed = i + 1;
            queueProgressCount.textContent = processed;
            const pct = Math.round((processed / batchSnapshot.length) * 100);
            queuePercentText.textContent = `${pct}%`;
            queueOverallBar.style.width = `${pct}%`;
        }

        isUploading = false;
        fileQueue = failedQueue;
        renderPreviews();

        if (failedQueue.length === 0 && successCount > 0) {
            queueSummaryBanner.className = 'rounded-xl p-3 text-xs font-medium bg-emerald-50 text-emerald-800 border border-emerald-200';
            queueSummaryBanner.textContent = `✅ Successfully uploaded ${successCount} image(s). Redirecting to gallery...`;
            queueSummaryBanner.classList.remove('hidden');
            submitBtn.textContent = 'Upload Complete';
            setTimeout(() => {
                window.location.href = "{{ route('office-images.index') }}";
            }, 1000);
        } else {
            queueSummaryBanner.className = 'rounded-xl p-3 text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200 flex flex-wrap items-center justify-between gap-2';
            queueSummaryBanner.innerHTML = `<span>⚠️ ${successCount} uploaded, ${failedQueue.length} failed. Only failed files remain queued for retry.</span><a href="{{ route('office-images.index') }}" class="font-bold underline text-[#FD5528]">View Gallery &rarr;</a>`;
            queueSummaryBanner.classList.remove('hidden');
            submitBtn.disabled = false;
            submitBtn.textContent = `Retry Failed (${failedQueue.length})`;
            submitBtn.classList.remove('opacity-70', 'cursor-not-allowed');
        }
    });
});
</script>
@endsection

