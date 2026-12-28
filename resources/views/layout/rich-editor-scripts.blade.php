<!-- Quill 1.3.7 Core Library: Local Self-Hosted with Global CDN Fallback -->
<script src="{{ asset('assets/js/quill.min.js') }}"></script>
<script>
if (typeof Quill === 'undefined') {
    document.write('<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"><\/script>');
}
</script>

<!-- Professional Editor Engine & Universal Auto-Initializer -->
<script>
(function () {
    'use strict';

    // 1. High-Contrast SVG Icons for Custom Tools
    const icons = {
        undo: `<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="#0f172a" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7v6h6"></path><path d="M21 17a9 9 0 0 0-9-9 9 9 0 0 0-6 2.3L3 13"></path></svg>`,
        redo: `<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="#0f172a" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M21 7v6h-6"></path><path d="M3 17a9 9 0 0 1 9-9 9 9 0 0 1 6 2.3l3 2.7"></path></svg>`,
        divider: `<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="#0f172a" stroke-width="2.3" stroke-linecap="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="6" y1="6" x2="18" y2="6" stroke-dasharray="2 3"></line><line x1="6" y1="18" x2="18" y2="18" stroke-dasharray="2 3"></line></svg>`,
        table: `<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="#0f172a" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18"></path><path d="M3 15h18"></path><path d="M9 3v18"></path><path d="M15 3v18"></path></svg>`,
        html: `<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="#0f172a" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>`,
        fullscreen: `<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="#0f172a" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path></svg>`,
    };

    // 2. CSRF Token Helper
    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    const blogImageUploadUrl = @json(route('blogs.upload-image'));

    async function uploadBlogImage(file) {
        const formData = new FormData();
        formData.append('image', file);

        const response = await fetch(blogImageUploadUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrfToken(),
                Accept: 'application/json',
            },
            credentials: 'same-origin',
            body: formData,
        });

        const responseText = await response.text();
        let data;
        try {
            data = JSON.parse(responseText);
        } catch (error) {
            console.error('Blog image upload returned a non-JSON response:', {
                status: response.status,
                redirected: response.redirected,
                contentType: response.headers.get('content-type'),
            });

            if (response.redirected || response.status === 401) {
                throw new Error('Your admin session has expired. Sign in again and retry the image upload.');
            }
            if (response.status === 419) {
                throw new Error('Your admin session or security token expired. Refresh the page and retry.');
            }
            if (response.status === 413) {
                throw new Error('The image exceeds the server upload limit. Choose a smaller image or increase the server upload limit.');
            }

            throw new Error(`The image upload endpoint returned an unexpected response (HTTP ${response.status}). Check the server error log for details.`);
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || `Image upload failed (HTTP ${response.status}).`);
        }

        return data;
    }

    // 3. Toast Notification
    function showToast(message, type = 'success') {
        const existing = document.getElementById('rich-editor-toast');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.id = 'rich-editor-toast';
        toast.className = `fixed bottom-6 right-6 z-[9999999] flex items-center gap-3 px-4 py-3 rounded-2xl shadow-2xl text-sm font-bold transition-all duration-300 transform translate-y-2 opacity-0 ${
            type === 'error'
                ? 'bg-rose-600 text-white shadow-rose-500/30'
                : 'bg-slate-900 text-white shadow-slate-900/30 border border-slate-700'
        }`;

        const icon = type === 'error'
            ? `<svg class="w-5 h-5 flex-shrink-0 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`
            : `<svg class="w-5 h-5 flex-shrink-0 text-[#FD5528]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>`;

        toast.innerHTML = `${icon}<span>${message}</span>`;
        document.body.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-2', 'opacity-0');
        });

        setTimeout(() => {
            toast.classList.add('translate-y-2', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3200);
    }

    // 4. Modal Backdrop Helper
    function createModalBackdrop(contentHtml) {
        const backdrop = document.createElement('div');
        backdrop.className = 'rich-editor-modal-backdrop';
        backdrop.innerHTML = `<div class="rich-editor-modal-card p-6">${contentHtml}</div>`;
        document.body.appendChild(backdrop);

        const close = () => {
            backdrop.classList.add('opacity-0');
            setTimeout(() => backdrop.remove(), 150);
        };

        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) close();
        });

        const cancelBtn = backdrop.querySelector('[data-modal-cancel]');
        if (cancelBtn) cancelBtn.addEventListener('click', close);

        const escHandler = (e) => {
            if (e.key === 'Escape') {
                close();
                document.removeEventListener('keydown', escHandler);
            }
        };
        document.addEventListener('keydown', escHandler);

        return { backdrop, close };
    }

    // Modal: Insert Link
    function openLinkModal(quill, onVisualChange) {
        const range = quill.getSelection(true) || { index: quill.getLength(), length: 0 };
        let currentUrl = '';
        let currentText = '';

        if (range.length > 0) {
            currentText = quill.getText(range.index, range.length);
            const format = quill.getFormat(range);
            if (format.link) currentUrl = format.link;
        }

        const modalHtml = `
            <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-[#FD5528]/10 text-[#FD5528] flex items-center justify-center font-bold">🔗</div>
                    <h3 class="text-lg font-bold text-slate-900">Insert / Edit Link</h3>
                </div>
                <button type="button" data-modal-cancel class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>
            <div class="mt-4 space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Link URL</label>
                    <input type="url" id="modalLinkUrl" value="${currentUrl}" placeholder="https://example.com" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-[#FD5528] focus:ring-4 focus:ring-[#FD5528]/10 transition">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Display Text</label>
                    <input type="text" id="modalLinkText" value="${currentText}" placeholder="Click here or descriptive text" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-[#FD5528] focus:ring-4 focus:ring-[#FD5528]/10 transition">
                </div>
                <div class="flex items-center gap-3 pt-1">
                    <input type="checkbox" id="modalLinkTarget" checked class="h-4 w-4 rounded border-slate-300 text-[#FD5528] focus:ring-[#FD5528]">
                    <label for="modalLinkTarget" class="text-sm font-semibold text-slate-800 cursor-pointer">Open link in a new tab (target="_blank")</label>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-between gap-3 pt-4 border-t border-slate-200">
                ${currentUrl ? '<button type="button" id="modalLinkUnlink" class="px-4 py-2 text-sm font-bold text-rose-600 hover:bg-rose-50 rounded-xl transition">Remove link</button>' : '<div></div>'}
                <div class="flex items-center gap-2">
                    <button type="button" data-modal-cancel class="px-4 py-2 text-sm font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition">Cancel</button>
                    <button type="button" id="modalLinkSubmit" class="px-5 py-2 text-sm font-bold text-white bg-[#FD5528] hover:bg-[#e94c20] rounded-xl shadow-lg shadow-[#FD5528]/25 transition">Save Link</button>
                </div>
            </div>
        `;

        const { backdrop, close } = createModalBackdrop(modalHtml);
        const urlInput = backdrop.querySelector('#modalLinkUrl');
        const textInput = backdrop.querySelector('#modalLinkText');
        const targetInput = backdrop.querySelector('#modalLinkTarget');
        const submitBtn = backdrop.querySelector('#modalLinkSubmit');
        const unlinkBtn = backdrop.querySelector('#modalLinkUnlink');

        urlInput.focus();

        const handleSave = () => {
            const url = urlInput.value.trim();
            const text = textInput.value.trim();
            const openInNewTab = targetInput ? targetInput.checked : true;
            if (!url) {
                urlInput.focus();
                return;
            }

            quill.focus();
            if (range.length > 0) {
                quill.format('link', url, 'user');
            } else if (text) {
                quill.insertText(range.index, text, 'link', url, 'user');
                quill.setSelection(range.index + text.length, 0, 'silent');
            } else {
                quill.insertText(range.index, url, 'link', url, 'user');
                quill.setSelection(range.index + url.length, 0, 'silent');
            }

            setTimeout(() => {
                quill.root.querySelectorAll('a').forEach((anchor) => {
                    if (anchor.getAttribute('href') === url) {
                        if (openInNewTab) {
                            anchor.setAttribute('target', '_blank');
                            anchor.setAttribute('rel', 'noopener noreferrer');
                        } else {
                            anchor.removeAttribute('target');
                            anchor.removeAttribute('rel');
                        }
                    }
                });
                if (typeof onVisualChange === 'function') onVisualChange();
            }, 20);

            close();
            showToast('Link inserted successfully');
        };

        submitBtn.addEventListener('click', handleSave);
        urlInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') handleSave();
        });

        if (unlinkBtn) {
            unlinkBtn.addEventListener('click', () => {
                quill.focus();
                quill.format('link', false, 'user');
                if (typeof onVisualChange === 'function') onVisualChange();
                close();
                showToast('Link removed');
            });
        }
    }

    // Modal: Insert / Upload Image
    function openImageModal(quill, onVisualChange) {
        const range = quill.getSelection(true) || { index: quill.getLength() };

        const modalHtml = `
            <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-[#FD5528]/10 text-[#FD5528] flex items-center justify-center font-bold">🖼️</div>
                    <h3 class="text-lg font-bold text-slate-900">Insert Image</h3>
                </div>
                <button type="button" data-modal-cancel class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>

            <div class="mt-4 flex border-b border-slate-200">
                <button type="button" id="tabUploadBtn" class="flex-1 pb-2.5 text-sm font-bold text-[#FD5528] border-b-2 border-[#FD5528] transition">Upload from Computer</button>
                <button type="button" id="tabUrlBtn" class="flex-1 pb-2.5 text-sm font-semibold text-slate-500 hover:text-slate-900 transition">Image by URL</button>
            </div>

            <div id="tabUploadContent" class="mt-4 space-y-4">
                <div id="imageDropzone" class="border-2 border-dashed border-slate-300 hover:border-[#FD5528] rounded-2xl p-6 text-center cursor-pointer bg-slate-50 transition group">
                    <input type="file" id="modalImageFile" accept="image/*" class="hidden">
                    <div class="mx-auto w-12 h-12 rounded-full bg-white shadow-sm flex items-center justify-center text-slate-500 group-hover:text-[#FD5528] group-hover:scale-110 transition">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="mt-3 text-sm font-bold text-slate-800">Click to choose image or drag & drop here</p>
                    <p class="mt-1 text-xs text-slate-500">PNG, JPG, WebP, GIF, or SVG (up to 10MB)</p>
                    <div id="selectedImagePreview" class="hidden mt-4 relative rounded-xl overflow-hidden border border-slate-200 max-h-48 mx-auto">
                        <img src="" id="previewImg" class="w-full h-auto max-h-48 object-contain bg-slate-900/10">
                        <span id="previewName" class="absolute bottom-2 left-2 right-2 bg-slate-900/80 text-white text-[11px] font-semibold px-2 py-1 rounded truncate"></span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Alt Text (Recommended for SEO & Accessibility)</label>
                    <input type="text" id="modalUploadAlt" placeholder="Brief description of this image" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-[#FD5528] focus:ring-4 focus:ring-[#FD5528]/10 transition">
                </div>
            </div>

            <div id="tabUrlContent" class="hidden mt-4 space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Image URL</label>
                    <input type="url" id="modalImageUrl" placeholder="https://example.com/image.webp" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-[#FD5528] focus:ring-4 focus:ring-[#FD5528]/10 transition">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Alt Text</label>
                    <input type="text" id="modalUrlAlt" placeholder="Brief description of this image" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-[#FD5528] focus:ring-4 focus:ring-[#FD5528]/10 transition">
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <button type="button" data-modal-cancel class="px-4 py-2 text-sm font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition">Cancel</button>
                <button type="button" id="modalImageSubmit" class="px-5 py-2 text-sm font-bold text-white bg-[#FD5528] hover:bg-[#e94c20] rounded-xl shadow-lg shadow-[#FD5528]/25 transition flex items-center gap-2">
                    <span id="submitSpinner" class="hidden w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                    <span id="submitText">Upload & Insert</span>
                </button>
            </div>
        `;

        const { backdrop, close } = createModalBackdrop(modalHtml);

        const tabUploadBtn = backdrop.querySelector('#tabUploadBtn');
        const tabUrlBtn = backdrop.querySelector('#tabUrlBtn');
        const tabUploadContent = backdrop.querySelector('#tabUploadContent');
        const tabUrlContent = backdrop.querySelector('#tabUrlContent');
        const dropzone = backdrop.querySelector('#imageDropzone');
        const fileInput = backdrop.querySelector('#modalImageFile');
        const previewContainer = backdrop.querySelector('#selectedImagePreview');
        const previewImg = backdrop.querySelector('#previewImg');
        const previewName = backdrop.querySelector('#previewName');
        const uploadAlt = backdrop.querySelector('#modalUploadAlt');
        const imageUrlInput = backdrop.querySelector('#modalImageUrl');
        const urlAlt = backdrop.querySelector('#modalUrlAlt');
        const submitBtn = backdrop.querySelector('#modalImageSubmit');
        const submitSpinner = backdrop.querySelector('#submitSpinner');
        const submitText = backdrop.querySelector('#submitText');

        let activeTab = 'upload';
        let selectedFile = null;

        tabUploadBtn.addEventListener('click', () => {
            activeTab = 'upload';
            tabUploadBtn.classList.add('text-[#FD5528]', 'border-b-2', 'border-[#FD5528]');
            tabUploadBtn.classList.remove('text-slate-500');
            tabUrlBtn.classList.remove('text-[#FD5528]', 'border-b-2', 'border-[#FD5528]');
            tabUrlBtn.classList.add('text-slate-500');
            tabUploadContent.classList.remove('hidden');
            tabUrlContent.classList.add('hidden');
            submitText.textContent = 'Upload & Insert';
        });

        tabUrlBtn.addEventListener('click', () => {
            activeTab = 'url';
            tabUrlBtn.classList.add('text-[#FD5528]', 'border-b-2', 'border-[#FD5528]');
            tabUrlBtn.classList.remove('text-slate-500');
            tabUploadBtn.classList.remove('text-[#FD5528]', 'border-b-2', 'border-[#FD5528]');
            tabUploadBtn.classList.add('text-slate-500');
            tabUrlContent.classList.remove('hidden');
            tabUploadContent.classList.add('hidden');
            submitText.textContent = 'Insert Image';
            imageUrlInput.focus();
        });

        dropzone.addEventListener('click', () => fileInput.click());

        fileInput.addEventListener('change', (e) => {
            if (e.target.files && e.target.files[0]) {
                selectedFile = e.target.files[0];
                const reader = new FileReader();
                reader.onload = (ev) => {
                    previewImg.src = ev.target.result;
                    previewName.textContent = `${selectedFile.name} (${Math.round(selectedFile.size / 1024)} KB)`;
                    previewContainer.classList.remove('hidden');
                    if (!uploadAlt.value) {
                        uploadAlt.value = selectedFile.name.replace(/\.[^/.]+$/, '').replace(/[-_]/g, ' ');
                    }
                };
                reader.readAsDataURL(selectedFile);
            }
        });

        // Drag & drop support
        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('border-[#FD5528]', 'bg-orange-50/30');
        });

        dropzone.addEventListener('dragleave', () => {
            dropzone.classList.remove('border-[#FD5528]', 'bg-orange-50/30');
        });

        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('border-[#FD5528]', 'bg-orange-50/30');
            if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                fileInput.files = e.dataTransfer.files;
                const event = new Event('change');
                fileInput.dispatchEvent(event);
            }
        });

        submitBtn.addEventListener('click', async () => {
            if (activeTab === 'upload') {
                if (!selectedFile) {
                    showToast('Please select an image file first', 'error');
                    return;
                }

                submitSpinner.classList.remove('hidden');
                submitBtn.disabled = true;

                try {
                    const data = await uploadBlogImage(selectedFile);

                    insertImageIntoEditor(quill, range.index, data.url, uploadAlt.value.trim(), onVisualChange);
                    close();
                    showToast('Image uploaded & inserted');
                } catch (error) {
                    console.error('Upload error:', error);
                    showToast(error.message || 'Image upload failed. Try URL instead.', 'error');
                } finally {
                    submitSpinner.classList.add('hidden');
                    submitBtn.disabled = false;
                }
            } else {
                const url = imageUrlInput.value.trim();
                if (!url) {
                    imageUrlInput.focus();
                    return;
                }

                insertImageIntoEditor(quill, range.index, url, urlAlt.value.trim(), onVisualChange);
                close();
                showToast('Image inserted');
            }
        });
    }

    function insertImageIntoEditor(quill, index, url, altText, onVisualChange) {
        quill.focus();
        quill.insertEmbed(index, 'image', url, 'user');
        quill.setSelection(index + 1);

        setTimeout(() => {
            const images = quill.root.querySelectorAll('img');
            images.forEach((img) => {
                if (img.getAttribute('src') === url && altText) {
                    img.setAttribute('alt', altText);
                    img.setAttribute('title', altText);
                }
            });
            if (typeof onVisualChange === 'function') onVisualChange();
        }, 50);
    }

    // Modal: Embed Video (YouTube / Vimeo)
    function openVideoModal(quill) {
        const range = quill.getSelection(true) || { index: quill.getLength() };

        const modalHtml = `
            <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-[#FD5528]/10 text-[#FD5528] flex items-center justify-center font-bold">🎥</div>
                    <h3 class="text-lg font-bold text-slate-900">Embed Video</h3>
                </div>
                <button type="button" data-modal-cancel class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>
            <div class="mt-4 space-y-3">
                <p class="text-xs font-medium text-slate-500">Paste any YouTube or Vimeo video link. It will automatically convert to a responsive embed.</p>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Video Link / URL</label>
                    <input type="url" id="modalVideoUrl" placeholder="https://www.youtube.com/watch?v=... or https://vimeo.com/..." class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-[#FD5528] focus:ring-4 focus:ring-[#FD5528]/10 transition">
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <button type="button" data-modal-cancel class="px-4 py-2 text-sm font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition">Cancel</button>
                <button type="button" id="modalVideoSubmit" class="px-5 py-2 text-sm font-bold text-white bg-[#FD5528] hover:bg-[#e94c20] rounded-xl shadow-lg shadow-[#FD5528]/25 transition">Embed Video</button>
            </div>
        `;

        const { backdrop, close } = createModalBackdrop(modalHtml);
        const urlInput = backdrop.querySelector('#modalVideoUrl');
        const submitBtn = backdrop.querySelector('#modalVideoSubmit');

        urlInput.focus();

        const handleEmbed = () => {
            let url = urlInput.value.trim();
            if (!url) {
                urlInput.focus();
                return;
            }

            const ytMatch = url.match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/);
            if (ytMatch) url = `https://www.youtube.com/embed/${ytMatch[1]}`;

            const vimeoMatch = url.match(/vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/(?:[^\/]*)\/videos\/|album\/(?:\d+)\/video\/|video\/|)(\d+)/);
            if (vimeoMatch) url = `https://player.vimeo.com/video/${vimeoMatch[1]}`;

            quill.focus();
            quill.insertEmbed(range.index, 'video', url, 'user');
            quill.setSelection(range.index + 1);
            close();
            showToast('Video embedded successfully');
        };

        submitBtn.addEventListener('click', handleEmbed);
        urlInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') handleEmbed();
        });
    }

    // 5. Tooltip Map
    const tooltips = {
        'ql-bold': 'Bold (Ctrl+B)',
        'ql-italic': 'Italic (Ctrl+I)',
        'ql-underline': 'Underline (Ctrl+U)',
        'ql-strike': 'Strikethrough',
        'ql-code': 'Inline Code',
        'ql-code-block': 'Code Snippet (Displays as Text)',
        'ql-blockquote': 'Blockquote',
        'ql-link': 'Insert Link (Ctrl+K)',
        'ql-image': 'Insert / Upload Image',
        'ql-video': 'Embed Video',
        'ql-clean': 'Clear Formatting',
    };

    function attachTooltips(toolbarEl) {
        if (!toolbarEl) return;
        Object.keys(tooltips).forEach((selector) => {
            toolbarEl.querySelectorAll(`.${selector}`).forEach((btn) => {
                btn.setAttribute('title', tooltips[selector]);
            });
        });

        const headerPicker = toolbarEl.querySelector('.ql-header .ql-picker-label');
        if (headerPicker) headerPicker.setAttribute('title', 'Text Style / Heading Level');

        const fontPicker = toolbarEl.querySelector('.ql-font .ql-picker-label');
        if (fontPicker) fontPicker.setAttribute('title', 'Font Family');

        const sizePicker = toolbarEl.querySelector('.ql-size .ql-picker-label');
        if (sizePicker) sizePicker.setAttribute('title', 'Font Size');

        const colorPicker = toolbarEl.querySelector('.ql-color .ql-picker-label');
        if (colorPicker) colorPicker.setAttribute('title', 'Text Color');

        const bgPicker = toolbarEl.querySelector('.ql-background .ql-picker-label');
        if (bgPicker) bgPicker.setAttribute('title', 'Highlight Color');

        const alignPicker = toolbarEl.querySelector('.ql-align .ql-picker-label');
        if (alignPicker) alignPicker.setAttribute('title', 'Text Alignment');
    }

    // 6. Status Bar Creator & Updater
    function createStatusBar(shell) {
        const bar = document.createElement('div');
        bar.className = 'rich-editor-statusbar';
        bar.innerHTML = `
            <div class="flex items-center gap-3 text-xs">
                <span class="flex items-center gap-1.5 font-bold text-slate-900">
                    <svg class="w-3.5 h-3.5 text-[#FD5528]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span data-word-count>0 words</span>
                </span>
                <span class="text-slate-300">•</span>
                <span data-char-count class="text-slate-700 font-semibold">0 characters</span>
                <span class="text-slate-300">•</span>
                <span data-reading-time class="text-slate-700 font-semibold">~1 min read</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600 animate-pulse"></span>
                    Ready
                </span>
                <span data-mode-label class="text-[11px] text-slate-600 font-bold">Visual mode</span>
            </div>
        `;
        shell.appendChild(bar);
        return bar;
    }

    let preservedBlotRegistered = false;
    function registerPreservedHtmlBlot() {
        if (preservedBlotRegistered || typeof Quill === 'undefined') return;
        preservedBlotRegistered = true;

        const BlockEmbed = Quill.import('blots/block/embed');

        class PreservedHtmlBlot extends BlockEmbed {
            static create(rawHtml) {
                const node = super.create();
                const html = typeof rawHtml === 'string' ? rawHtml : '';
                node.setAttribute('contenteditable', 'false');
                node.setAttribute('data-raw-html', html);

                const bar = document.createElement('div');
                bar.className = 'ql-preserved-html-bar';
                bar.setAttribute('contenteditable', 'false');

                const label = document.createElement('span');
                label.textContent = /<\s*table\b/i.test(html) ? 'HTML Table Block' : 'Custom HTML Block';

                const actions = document.createElement('div');
                actions.className = 'ql-preserved-html-actions';

                const editBtn = document.createElement('button');
                editBtn.type = 'button';
                editBtn.className = 'ql-preserved-html-btn';
                editBtn.textContent = 'Edit HTML';

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'ql-preserved-html-btn is-danger';
                removeBtn.textContent = 'Remove';

                actions.appendChild(editBtn);
                actions.appendChild(removeBtn);
                bar.appendChild(label);
                bar.appendChild(actions);

                const body = document.createElement('div');
                body.className = 'ql-preserved-html-body';
                body.innerHTML = html;

                editBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    openBlockHtmlModal(node.getAttribute('data-raw-html') || '', (updatedHtml) => {
                        node.setAttribute('data-raw-html', updatedHtml);
                        body.innerHTML = updatedHtml;
                        label.textContent = /<\s*table\b/i.test(updatedHtml) ? 'HTML Table Block' : 'Custom HTML Block';
                        node.dispatchEvent(new CustomEvent('preserved-html-changed', { bubbles: true }));
                    });
                });

                removeBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    const root = node.closest('.ql-editor');
                    const blot = Quill.find(node);
                    if (blot && typeof blot.remove === 'function') {
                        blot.remove();
                    } else {
                        node.remove();
                    }
                    if (root) {
                        root.dispatchEvent(new CustomEvent('preserved-html-changed', { bubbles: true }));
                    }
                    showToast('HTML block removed');
                });

                node.appendChild(bar);
                node.appendChild(body);
                return node;
            }

            static value(node) {
                return node.getAttribute('data-raw-html') || '';
            }
        }

        PreservedHtmlBlot.blotName = 'preservedHtml';
        PreservedHtmlBlot.tagName = 'div';
        PreservedHtmlBlot.className = 'ql-preserved-html';
        Quill.register(PreservedHtmlBlot, true);
    }

    function openBlockHtmlModal(initialHtml, onSave) {
        const modalHtml = `
            <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-[#FD5528]/10 text-[#FD5528] flex items-center justify-center font-bold">&lt;/&gt;</div>
                    <h3 class="text-lg font-bold text-slate-900">Edit Table / HTML Block</h3>
                </div>
                <button type="button" data-modal-cancel class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
            </div>
            <div class="mt-4 space-y-3">
                <p class="text-xs font-medium text-slate-500">Edit the HTML for this table or custom block below. All other text remains editable in Visual mode.</p>
                <textarea id="modalBlockHtmlInput" rows="12" spellcheck="false" class="w-full rounded-xl border border-slate-300 bg-slate-950 px-4 py-3 font-mono text-xs leading-relaxed text-sky-300 outline-none focus:border-[#FD5528] focus:ring-4 focus:ring-[#FD5528]/10">${initialHtml.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')}</textarea>
            </div>
            <div class="mt-6 flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <button type="button" data-modal-cancel class="px-4 py-2 text-sm font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition">Cancel</button>
                <button type="button" id="modalBlockHtmlSubmit" class="px-5 py-2 text-sm font-bold text-white bg-[#FD5528] hover:bg-[#e94c20] rounded-xl shadow-lg shadow-[#FD5528]/25 transition">Update Block</button>
            </div>
        `;

        const { backdrop, close } = createModalBackdrop(modalHtml);
        const input = backdrop.querySelector('#modalBlockHtmlInput');
        const submitBtn = backdrop.querySelector('#modalBlockHtmlSubmit');
        input.focus();

        submitBtn.addEventListener('click', () => {
            onSave(input.value);
            close();
            showToast('HTML block updated');
        });
    }

    function prepareHtmlForQuill(html) {
        if (!html || (!/<\s*(?:table|div|section)\b/i.test(html))) {
            return html;
        }
        const doc = new DOMParser().parseFromString(html, 'text/html');
        const replaceWithPlaceholder = (el) => {
            const placeholder = doc.createElement('div');
            placeholder.className = 'ql-preserved-html';
            placeholder.setAttribute('data-raw-html', el.outerHTML);
            el.parentNode.replaceChild(placeholder, el);
        };

        Array.from(doc.body.children).forEach((child) => {
            const tag = child.tagName ? child.tagName.toLowerCase() : '';
            if (child.classList && child.classList.contains('ql-preserved-html')) return;
            if (tag === 'table') {
                replaceWithPlaceholder(child);
            } else if ((tag === 'div' || tag === 'section') && (child.querySelector('table') || child.hasAttribute('style') || child.classList.contains('blog-table-responsive'))) {
                replaceWithPlaceholder(child);
            }
        });

        doc.body.querySelectorAll('table').forEach((table) => {
            if (!table.closest('.ql-preserved-html')) {
                replaceWithPlaceholder(table);
            }
        });

        return doc.body.innerHTML;
    }

    function loadHtmlIntoQuill(quill, html) {
        const cleanContent = (html || '').replace(/^<\?xml[^>]*\?>\s*/i, '');
        if (!cleanContent.trim()) {
            quill.setText('', 'silent');
            return;
        }
        const prepared = prepareHtmlForQuill(cleanContent);
        if (quill.clipboard && typeof quill.clipboard.dangerouslyPasteHTML === 'function') {
            quill.clipboard.dangerouslyPasteHTML(prepared, 'silent');
        } else {
            quill.root.innerHTML = prepared;
        }
    }

    function serializeQuillHtml(quill) {
        const clone = quill.root.cloneNode(true);
        clone.querySelectorAll('.ql-preserved-html').forEach((node) => {
            const rawHtml = node.getAttribute('data-raw-html') || '';
            const temp = document.createElement('div');
            temp.innerHTML = rawHtml;
            const parent = node.parentNode;
            if (!parent) return;
            while (temp.firstChild) {
                parent.insertBefore(temp.firstChild, node);
            }
            parent.removeChild(node);
        });
        const html = clone.innerHTML;
        return html === '<p><br></p>' ? '' : html;
    }

    function updateStats(quill, bar, htmlEditor) {
        if (!bar) return;
        let text = '';
        if (htmlEditor && htmlEditor.classList.contains('active')) {
            const tmp = document.createElement('div');
            tmp.innerHTML = htmlEditor.value || '';
            text = (tmp.textContent || tmp.innerText || '').trim();
        } else {
            const tmp = document.createElement('div');
            tmp.innerHTML = serializeQuillHtml(quill);
            text = (tmp.textContent || tmp.innerText || '').trim();
        }
        const words = text ? (text.match(/\S+/g) || []).length : 0;
        const chars = text.length;
        const readingTime = Math.max(1, Math.ceil(words / 200));

        const wordEl = bar.querySelector('[data-word-count]');
        const charEl = bar.querySelector('[data-char-count]');
        const timeEl = bar.querySelector('[data-reading-time]');

        if (wordEl) wordEl.textContent = `${words.toLocaleString()} ${words === 1 ? 'word' : 'words'}`;
        if (charEl) charEl.textContent = `${chars.toLocaleString()} ${chars === 1 ? 'char' : 'characters'}`;
        if (timeEl) timeEl.textContent = `~${readingTime} min read`;
    }

    // 7. HTML Source Code Textarea
    function createHtmlEditor(shell) {
        const textarea = document.createElement('textarea');
        textarea.className = 'ql-html-editor';
        textarea.setAttribute('spellcheck', 'false');
        textarea.setAttribute('placeholder', '<!-- Edit raw HTML source code here -->');
        shell.appendChild(textarea);

        const previewButton = document.createElement('button');
        previewButton.type = 'button';
        previewButton.className = 'ql-html-preview-toggle';
        previewButton.textContent = 'Preview HTML';
        previewButton.hidden = true;
        shell.appendChild(previewButton);

        const previewFrame = document.createElement('iframe');
        previewFrame.className = 'ql-html-preview';
        previewFrame.title = 'Sanitized blog HTML preview';
        previewFrame.setAttribute('sandbox', '');
        previewFrame.hidden = true;

        const sanitizePreviewHtml = (rawHtml) => {
            if (!rawHtml) return '';
            const parser = new DOMParser();
            const doc = parser.parseFromString(String(rawHtml), 'text/html');
            doc.querySelectorAll('script, noscript, object, embed').forEach((el) => el.remove());
            doc.querySelectorAll('*').forEach((el) => {
                Array.from(el.attributes).forEach((attr) => {
                    const name = attr.name.toLowerCase();
                    const value = (attr.value || '').trim().toLowerCase();
                    if (name.startsWith('on') || name === 'srcdoc' || ((name === 'href' || name === 'src') && value.startsWith('javascript:'))) {
                        el.removeAttribute(attr.name);
                    }
                });
            });
            return doc.body ? doc.body.innerHTML : '';
        };

        const previewDocument = (html) => `<!doctype html><html><head><meta charset="utf-8">
            <meta http-equiv="Content-Security-Policy" content="default-src 'none'; script-src 'none'; connect-src 'none'; object-src 'none'; base-uri 'none'; form-action 'none'; img-src https: http: data:; media-src https:; frame-src https://www.youtube.com https://www.youtube-nocookie.com https://player.vimeo.com; style-src 'unsafe-inline' https:;">
            <meta name="viewport" content="width=device-width, initial-scale=1"><style>
            *{box-sizing:border-box}body{margin:0;padding:1rem;color:#334155;font:16px/1.7 system-ui,sans-serif;overflow-x:auto}
            img,video,iframe{max-width:100%;height:auto}table{max-width:100%;border-collapse:collapse}th,td{border:1px solid #cbd5e1;padding:.65rem .8rem;text-align:left;vertical-align:top}
            th{background:#f1f5f9;color:#0f172a}.html-preview-content{max-width:100%;overflow-x:auto}
            </style></head><body><main class="html-preview-content">${sanitizePreviewHtml(html)}</main></body></html>`;

        previewButton.addEventListener('click', () => {
            if (previewFrame.hidden) {
                if (!previewFrame.parentNode) {
                    shell.appendChild(previewFrame);
                }
                previewFrame.srcdoc = previewDocument(textarea.value);
                previewFrame.hidden = false;
                textarea.classList.add('previewing');
                previewButton.textContent = 'Edit HTML';
            } else {
                previewFrame.hidden = true;
                previewFrame.removeAttribute('srcdoc');
                previewFrame.remove();
                textarea.classList.remove('previewing');
                textarea.focus();
                previewButton.textContent = 'Preview HTML';
            }
        });

        textarea.addEventListener('input', () => {
            if (!previewFrame.hidden) {
                previewFrame.srcdoc = previewDocument(textarea.value);
            }
        });

        textarea.previewFrame = previewFrame;
        textarea.previewButton = previewButton;
        return textarea;
    }

    function toggleHtmlSource(quill, htmlEditor, hiddenInput, contentState, shell, toolbarBtn, modeLabel) {
        const isHtmlMode = htmlEditor.classList.contains('active');
        const container = shell.querySelector('.ql-container');

        if (!isHtmlMode) {
            const visualHtml = serializeQuillHtml(quill);
            const html = contentState.visualContentDirty ? visualHtml : (hiddenInput.value || visualHtml);
            htmlEditor.value = html;
            hiddenInput.value = html;
            htmlEditor.classList.remove('previewing');
            if (htmlEditor.previewFrame) htmlEditor.previewFrame.hidden = true;
            if (htmlEditor.previewButton) htmlEditor.previewButton.hidden = false;

            container.style.display = 'none';
            htmlEditor.classList.add('active');
            shell.classList.add('ql-source-mode');
            htmlEditor.focus();
            if (toolbarBtn) toolbarBtn.classList.add('ql-active');
            if (modeLabel) modeLabel.textContent = 'HTML Source mode';
            updateStats(quill, shell.querySelector('.rich-editor-statusbar'), htmlEditor);
            showToast('Switched to HTML Source mode');
        } else {
            const sourceHtml = htmlEditor.value;

            contentState.isLoadingFromSource = true;
            quill.enable(true);
            loadHtmlIntoQuill(quill, sourceHtml);
            contentState.isLoadingFromSource = false;
            contentState.visualContentDirty = true;

            hiddenInput.value = sourceHtml;
            htmlEditor.classList.remove('active');
            htmlEditor.classList.remove('previewing');
            shell.classList.remove('ql-source-mode');
            if (htmlEditor.previewFrame) htmlEditor.previewFrame.hidden = true;
            if (htmlEditor.previewButton) {
                htmlEditor.previewButton.hidden = true;
                htmlEditor.previewButton.textContent = 'Preview HTML';
            }
            container.style.display = '';
            quill.focus();
            if (toolbarBtn) toolbarBtn.classList.remove('ql-active');
            if (modeLabel) modeLabel.textContent = 'Visual mode';
            updateStats(quill, shell.querySelector('.rich-editor-statusbar'), htmlEditor);
            showToast('Switched to Visual Editor mode');
        }
    }

    // 8. Fullscreen Distraction-Free Mode
    function toggleFullscreen(shell, fullscreenBtn) {
        const isFullscreen = shell.classList.toggle('ql-fullscreen');
        if (isFullscreen) {
            document.body.style.overflow = 'hidden';
            if (fullscreenBtn) fullscreenBtn.classList.add('ql-active');
            showToast('Fullscreen mode (Press Esc to exit)');
        } else {
            document.body.style.overflow = '';
            if (fullscreenBtn) fullscreenBtn.classList.remove('ql-active');
        }
    }

    // 9. Paste Interceptor (Converts pasted screenshots to server uploads)
    function attachPasteHandler(quill, onVisualChange) {
        quill.root.addEventListener('paste', async (e) => {
            const clipboardData = e.clipboardData || window.clipboardData;
            if (!clipboardData || !clipboardData.items) return;

            for (let i = 0; i < clipboardData.items.length; i++) {
                const item = clipboardData.items[i];
                if (item.type.indexOf('image') !== -1) {
                    e.preventDefault();
                    const file = item.getAsFile();
                    if (!file) continue;

                    showToast('Uploading pasted screenshot...');
                    const range = quill.getSelection(true) || { index: quill.getLength() };

                    try {
                        const data = await uploadBlogImage(file);
                        insertImageIntoEditor(quill, range.index, data.url, 'Pasted screenshot', onVisualChange);
                        showToast('Screenshot uploaded & inserted');
                    } catch (err) {
                        console.error('Paste upload error:', err);
                        showToast(err.message || 'Could not upload pasted image to server', 'error');
                    }
                    return;
                }
            }
        });
    }

    // 10. Toolbar DOM Enhancer: Injects Undo/Redo, Divider, Table, HTML & Fullscreen
    function enhanceToolbarDOM(toolbarEl, quill, shell, htmlEditor, hiddenInput, statusBar, contentState, onVisualChange) {
        if (!toolbarEl) return;

        // 1. Prepend History [Undo | Redo] format group
        const historyGroup = document.createElement('span');
        historyGroup.className = 'ql-formats ql-custom-history';

        const undoBtn = document.createElement('button');
        undoBtn.type = 'button';
        undoBtn.className = 'ql-custom-undo';
        undoBtn.setAttribute('title', 'Undo (Ctrl+Z)');
        undoBtn.innerHTML = icons.undo;
        undoBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const history = quill.getModule('history');
            if (history) history.undo();
            else if (quill.history) quill.history.undo();
        });

        const redoBtn = document.createElement('button');
        redoBtn.type = 'button';
        redoBtn.className = 'ql-custom-redo';
        redoBtn.setAttribute('title', 'Redo (Ctrl+Y)');
        redoBtn.innerHTML = icons.redo;
        redoBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const history = quill.getModule('history');
            if (history) history.redo();
            else if (quill.history) quill.history.redo();
        });

        historyGroup.appendChild(undoBtn);
        historyGroup.appendChild(redoBtn);
        toolbarEl.insertBefore(historyGroup, toolbarEl.firstChild);

        // 2. Append Divider (<hr>) to blocks group
        const codeBlockBtn = toolbarEl.querySelector('.ql-code-block');
        if (codeBlockBtn && codeBlockBtn.parentNode) {
            const hrBtn = document.createElement('button');
            hrBtn.type = 'button';
            hrBtn.className = 'ql-custom-hr';
            hrBtn.setAttribute('title', 'Insert Section Divider (<hr>)');
            hrBtn.innerHTML = icons.divider;
            hrBtn.addEventListener('click', (e) => {
                e.preventDefault();
                const range = quill.getSelection(true) || { index: quill.getLength() };
                quill.clipboard.dangerouslyPasteHTML(range.index, '<hr><p><br></p>', 'user');
                quill.setSelection(range.index + 2);
                if (typeof onVisualChange === 'function') onVisualChange();
                showToast('Divider inserted');
            });
            codeBlockBtn.parentNode.appendChild(hrBtn);
        }

        // 3. Append Table to media group
        const videoBtn = toolbarEl.querySelector('.ql-video');
        if (videoBtn && videoBtn.parentNode) {
            const tableBtn = document.createElement('button');
            tableBtn.type = 'button';
            tableBtn.className = 'ql-custom-table';
            tableBtn.setAttribute('title', 'Insert Table (3x3)');
            tableBtn.innerHTML = icons.table;
            tableBtn.addEventListener('click', (e) => {
                e.preventDefault();
                const tableHtml = `\n<table style="width:100%; border-collapse:collapse; margin:16px 0;">\n`
                    + `    <thead>\n`
                    + `        <tr>\n`
                    + `            <th scope="col" style="border:1px solid #cbd5e1; padding:10px 12px; background:#f8fafc; font-weight:700; text-align:left;">Column 1</th>\n`
                    + `            <th scope="col" style="border:1px solid #cbd5e1; padding:10px 12px; background:#f8fafc; font-weight:700; text-align:left;">Column 2</th>\n`
                    + `            <th scope="col" style="border:1px solid #cbd5e1; padding:10px 12px; background:#f8fafc; font-weight:700; text-align:left;">Column 3</th>\n`
                    + `        </tr>\n`
                    + `    </thead>\n`
                    + `    <tbody>\n`
                    + `        <tr>\n`
                    + `            <td style="border:1px solid #cbd5e1; padding:10px 12px;">Data 1</td>\n`
                    + `            <td style="border:1px solid #cbd5e1; padding:10px 12px;">Data 2</td>\n`
                    + `            <td style="border:1px solid #cbd5e1; padding:10px 12px;">Data 3</td>\n`
                    + `        </tr>\n`
                    + `        <tr>\n`
                    + `            <td style="border:1px solid #cbd5e1; padding:10px 12px;">Data 4</td>\n`
                    + `            <td style="border:1px solid #cbd5e1; padding:10px 12px;">Data 5</td>\n`
                    + `            <td style="border:1px solid #cbd5e1; padding:10px 12px;">Data 6</td>\n`
                    + `        </tr>\n`
                    + `    </tbody>\n`
                    + `</table>\n`;

                if (htmlEditor.classList.contains('active')) {
                    const start = htmlEditor.selectionStart ?? htmlEditor.value.length;
                    const end = htmlEditor.selectionEnd ?? htmlEditor.value.length;
                    htmlEditor.value = htmlEditor.value.slice(0, start) + tableHtml + htmlEditor.value.slice(end);
                    htmlEditor.selectionStart = htmlEditor.selectionEnd = start + tableHtml.length;
                    hiddenInput.value = htmlEditor.value;
                    htmlEditor.dispatchEvent(new Event('input'));
                    showToast('Table (3x3) inserted in HTML Source mode');
                } else {
                    const range = quill.getSelection(true) || { index: quill.getLength() };
                    quill.insertEmbed(range.index, 'preservedHtml', tableHtml.trim(), 'user');
                    quill.insertText(range.index + 1, '\n', 'user');
                    quill.setSelection(range.index + 2, 0, 'silent');
                    if (typeof onVisualChange === 'function') onVisualChange();
                    showToast('Table (3x3) inserted — click Edit HTML on the table card anytime');
                }
            });
            videoBtn.parentNode.appendChild(tableBtn);
        }

        // 4. Append HTML Source (< / >) and Fullscreen at end of toolbar
        const powerGroup = document.createElement('span');
        powerGroup.className = 'ql-formats ql-custom-power';

        const htmlBtn = document.createElement('button');
        htmlBtn.type = 'button';
        htmlBtn.className = 'ql-custom-html';
        htmlBtn.setAttribute('title', 'Edit Raw HTML Source (Tables & Custom HTML)');
        htmlBtn.style.width = 'auto';
        htmlBtn.style.padding = '0 8px';
        htmlBtn.style.display = 'inline-flex';
        htmlBtn.style.alignItems = 'center';
        htmlBtn.style.gap = '4px';
        htmlBtn.style.fontSize = '11px';
        htmlBtn.style.fontWeight = '700';
        htmlBtn.innerHTML = `${icons.html}<span>HTML</span>`;
        htmlBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const modeLabel = statusBar.querySelector('[data-mode-label]');
            toggleHtmlSource(quill, htmlEditor, hiddenInput, contentState, shell, htmlBtn, modeLabel);
        });

        const fullscreenBtn = document.createElement('button');
        fullscreenBtn.type = 'button';
        fullscreenBtn.className = 'ql-custom-fullscreen';
        fullscreenBtn.setAttribute('title', 'Fullscreen Writing Mode (Esc)');
        fullscreenBtn.innerHTML = icons.fullscreen;
        fullscreenBtn.addEventListener('click', (e) => {
            e.preventDefault();
            toggleFullscreen(shell, fullscreenBtn);
        });

        powerGroup.appendChild(htmlBtn);
        powerGroup.appendChild(fullscreenBtn);
        toolbarEl.appendChild(powerGroup);

        // 5. Connect Link, Image, Video buttons to custom modals
        const linkBtn = toolbarEl.querySelector('.ql-link');
        if (linkBtn) {
            linkBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                openLinkModal(quill, onVisualChange);
            }, true);
        }

        const imageBtn = toolbarEl.querySelector('.ql-image');
        if (imageBtn) {
            imageBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                openImageModal(quill, onVisualChange);
            }, true);
        }

        const videoBtnToolbar = toolbarEl.querySelector('.ql-video');
        if (videoBtnToolbar) {
            videoBtnToolbar.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                openVideoModal(quill);
            }, true);
        }
    }

    // 11. Main Robust Initializer (Universal Selector & Fallback)
    window.initSingleEditor = function (editorContainer, hiddenInput, placeholder = 'Write content here...') {
        if (!editorContainer || !hiddenInput || typeof Quill === 'undefined' || editorContainer.dataset.quillReady === '1') {
            return;
        }

        editorContainer.dataset.quillReady = '1';

        // Find or create .rich-editor-shell
        let shell = editorContainer.closest('.rich-editor-shell');
        if (!shell) {
            shell = document.createElement('div');
            shell.className = 'rich-editor-shell min-h-[420px] w-full rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col overflow-visible';
            editorContainer.parentNode.insertBefore(shell, editorContainer);
            shell.appendChild(editorContainer);
        }

        registerPreservedHtmlBlot();

        // Standard, rock-solid toolbar formats (compatible with ALL Quill versions)
        const standardToolbar = [
            [{ header: [1, 2, 3, 4, 5, 6, false] }],
            [{ font: [] }],
            [{ size: ['small', false, 'large', 'huge'] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ color: [] }, { background: [] }],
            [{ script: 'sub' }, { script: 'super' }],
            ['code'],
            [{ align: [] }],
            [{ list: 'ordered' }, { list: 'bullet' }],
            [{ indent: '-1' }, { indent: '+1' }],
            ['blockquote', 'code-block'],
            ['link', 'image', 'video'],
            ['clean'],
        ];

        // Initialize Quill safely
        const quill = new Quill(editorContainer, {
            theme: 'snow',
            placeholder,
            modules: {
                toolbar: standardToolbar,
            },
        });

        const Delta = Quill.import('delta');
        quill.clipboard.addMatcher('div.ql-preserved-html', (node) => {
            return new Delta().insert({ preservedHtml: node.getAttribute('data-raw-html') || '' });
        });

        // HTML Source Textarea
        const htmlEditor = createHtmlEditor(shell);

        // Status Bar
        const statusBar = createStatusBar(shell);

        // Enhance toolbar DOM with Undo/Redo, Divider, Table, HTML & Fullscreen
        const toolbarEl = shell.querySelector('.ql-toolbar');
        const initialContent = hiddenInput.value || '';
        const contentState = { visualContentDirty: false, isLoadingFromSource: false };

        // Live Synchronization
        let isInitializing = true;
        const syncContent = () => {
            const isHtmlMode = htmlEditor.classList.contains('active');
            if (isHtmlMode) {
                hiddenInput.value = htmlEditor.value;
            } else if (contentState.visualContentDirty) {
                hiddenInput.value = serializeQuillHtml(quill);
            }
            updateStats(quill, statusBar, htmlEditor);
        };

        const markVisualDirtyAndSync = () => {
            if (!isInitializing && !contentState.isLoadingFromSource && !htmlEditor.classList.contains('active')) {
                contentState.visualContentDirty = true;
                syncContent();
            }
        };

        enhanceToolbarDOM(toolbarEl, quill, shell, htmlEditor, hiddenInput, statusBar, contentState, markVisualDirtyAndSync);
        attachTooltips(toolbarEl);

        editorContainer.__quill = quill;

        // Clicking anywhere in the editor container immediately focuses Quill
        editorContainer.addEventListener('click', (e) => {
            if (e.target === editorContainer || e.target.classList.contains('ql-container')) {
                quill.focus();
            }
        });

        // Pre-populate content cleanly (tables & custom blocks stay preserved & visible in Visual Mode)
        if (initialContent) {
            loadHtmlIntoQuill(quill, initialContent);
        }
        isInitializing = false;

        quill.on('text-change', (_delta, _oldDelta, _source) => {
            if (!isInitializing && !contentState.isLoadingFromSource && !htmlEditor.classList.contains('active')) {
                contentState.visualContentDirty = true;
            }
            syncContent();
        });
        quill.root.addEventListener('preserved-html-changed', markVisualDirtyAndSync);
        quill.on('selection-change', () => updateStats(quill, statusBar, htmlEditor));
        htmlEditor.addEventListener('input', () => {
            hiddenInput.value = htmlEditor.value;
            syncContent();
        });

        const form = editorContainer.closest('form');
        if (form) {
            form.addEventListener('submit', () => {
                syncContent();
            });
        }

        // Attach screenshot paste handler
        attachPasteHandler(quill, markVisualDirtyAndSync);

        // Escape key exit from fullscreen
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && shell.classList.contains('ql-fullscreen')) {
                toggleFullscreen(shell, shell.querySelector('.ql-custom-fullscreen'));
            }
        });

        // Initial stats update
        syncContent();
    };

    window.initProfessionalQuillEditors = function (formSelector, editorSelector, hiddenSelector, placeholder = 'Write content here...') {
        // Form-scoped search
        if (formSelector) {
            document.querySelectorAll(formSelector).forEach((form) => {
                const editorContainer = form.querySelector(editorSelector);
                const hiddenInput = form.querySelector(hiddenSelector);
                if (editorContainer && hiddenInput) {
                    window.initSingleEditor(editorContainer, hiddenInput, placeholder);
                }
            });
        }

        // Universal fallback direct search: find by editorSelector anywhere
        document.querySelectorAll(editorSelector).forEach((editorContainer) => {
            if (editorContainer.dataset.quillReady === '1') return;
            const form = editorContainer.closest('form');
            let hiddenInput = (form ? form.querySelector(hiddenSelector) : null)
                || (editorContainer.parentElement ? editorContainer.parentElement.querySelector(hiddenSelector) : null)
                || (editorContainer.parentElement ? editorContainer.parentElement.querySelector('input[type="hidden"]') : null);
            if (editorContainer && hiddenInput) {
                window.initSingleEditor(editorContainer, hiddenInput, placeholder);
            }
        });
    };

    // 12. Fail-Safe Universal Auto-Runner
    function runAutoInit() {
        if (typeof Quill === 'undefined') return;

        // Auto initialize blog editors
        window.initProfessionalQuillEditors(
            '[data-blog-form]',
            '[data-blog-editor]',
            '[data-blog-content]',
            'Write your blog content here...'
        );

        // Auto initialize section rich editors
        window.initProfessionalQuillEditors(
            '[data-rich-form]',
            '[data-rich-editor]',
            '[data-rich-content]',
            'Write rich text here...'
        );

        // Universal wildcard fallback: Any standalone [data-blog-editor] or [data-rich-editor]
        document.querySelectorAll('[data-blog-editor]').forEach((el) => {
            if (el.dataset.quillReady === '1') return;
            const form = el.closest('form');
            const hidden = form ? form.querySelector('[data-blog-content], input[name="content"]') : null;
            if (hidden) window.initSingleEditor(el, hidden, 'Write your blog content here...');
        });

        document.querySelectorAll('[data-rich-editor]').forEach((el) => {
            if (el.dataset.quillReady === '1') return;
            const form = el.closest('form');
            const hidden = form ? form.querySelector('[data-rich-content], input[name="description"]') : null;
            if (hidden) window.initSingleEditor(el, hidden, 'Write rich text here...');
        });
    }

    // Run immediately if DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runAutoInit);
    } else {
        runAutoInit();
    }

    // High-reliability interval poller to guarantee initialization
    let attempts = 0;
    const pollInterval = setInterval(() => {
        if (typeof Quill !== 'undefined') {
            runAutoInit();
            const unready = document.querySelectorAll('[data-blog-editor]:not([data-quill-ready="1"]), [data-rich-editor]:not([data-quill-ready="1"])');
            if (unready.length === 0 || ++attempts > 40) {
                clearInterval(pollInterval);
            }
        } else if (++attempts > 80) {
            clearInterval(pollInterval);
        }
    }, 50);

    // Also run on window load to catch late assets
    window.addEventListener('load', runAutoInit);
})();
</script>
