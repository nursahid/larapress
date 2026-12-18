import '@fortawesome/fontawesome-free/css/all.min.css';
import Swal from 'sweetalert2';

window.Swal = Swal;

// Auto-display Laravel flash notifications via SweetAlert2
document.addEventListener('DOMContentLoaded', () => {
    const flash = window.__LP_FLASH__ || {};
    if (flash.success) {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: flash.success,
            timer: 2600,
            showConfirmButton: false,
            toast: true,
            position: 'top-end',
        });
    } else if (flash.error) {
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: flash.error,
            confirmButtonColor: '#ef4444',
        });
    } else if (flash.warning) {
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: flash.warning,
            confirmButtonColor: '#f59e0b',
        });
    }
});

// SweetAlert2 form confirmation (replaces native confirm())
window.lpConfirmSubmit = function (event, title = 'Apakah Anda Yakin?', text = 'Tindakan ini tidak dapat dibatalkan!') {
    event.preventDefault();
    const form = event.target;
    Swal.fire({
        title,
        text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Lanjutkan!',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
    return false;
};

// Copy text to clipboard with SweetAlert2 toast
window.lpCopyText = function (text, message = 'Disalin ke clipboard!') {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => {
            Swal.fire({
                icon: 'success',
                title: message,
                timer: 1500,
                showConfirmButton: false,
                toast: true,
                position: 'top-end',
            });
        });
    }
};

// Copy code block helper for [code] shortcode
window.lpCopyCode = function (btn) {
    const pre = btn.closest('div').nextElementSibling;
    if (!pre) return;
    window.lpCopyText(pre.innerText, 'Kode berhasil disalin!');
};

// Lightbox preview for File Manager images
window.lpLightbox = function (url, title) {
    Swal.fire({
        title: title || 'Pratinjau Media',
        imageUrl: url,
        imageAlt: title || 'Media',
        showCloseButton: true,
        showConfirmButton: false,
        width: '48rem',
    });
};

// Toggle File Manager Grid / List view
window.lpToggleFileView = function (mode) {
    const grid = document.getElementById('lp-files-grid');
    const list = document.getElementById('lp-files-list');
    if (!grid || !list) return;
    if (mode === 'list') {
        grid.classList.add('hidden');
        list.classList.remove('hidden');
    } else {
        list.classList.add('hidden');
        grid.classList.remove('hidden');
    }
};

// Blog editor snippet insertion
window.lpInsertSnippet = function (snippet) {
    const area = document.getElementById('lp-blog-content');
    if (!area) return;
    const start = area.selectionStart || 0;
    const end = area.selectionEnd || 0;
    area.value = area.value.substring(0, start) + snippet + area.value.substring(end);
    area.focus();
};

// File Manager Picker Modal for Blog Editor & Cover
let lpPickerTarget = 'editor';
window.lpOpenFilePicker = async function (target = 'editor') {
    lpPickerTarget = target;
    const modal = document.getElementById('lp-picker-modal');
    const grid = document.getElementById('lp-picker-grid');
    if (!modal || !grid) return;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    grid.innerHTML = '<p class="col-span-full text-center text-xs text-slate-400 py-8">Memuat media...</p>';

    try {
        const resp = await fetch(modal.dataset.pickerUrl + '?type=image', {
            headers: { Accept: 'application/json' },
        });
        const json = await resp.json();
        const items = json.data || [];
        if (!items.length) {
            grid.innerHTML = '<p class="col-span-full text-center text-xs text-slate-400 py-8">Belum ada gambar di File Manager.</p>';
            return;
        }
        grid.innerHTML = '';
        items.forEach((item) => {
            const card = document.createElement('button');
            card.type = 'button';
            card.className = 'text-left rounded-xl border border-slate-200 overflow-hidden hover:border-blue-500 transition bg-white';
            card.innerHTML = `<img src="${item.url}" alt="${item.alt_text}" class="h-28 w-full object-cover"><div class="p-2 text-[11px] font-semibold text-slate-700 truncate">${item.title}</div>`;
            card.addEventListener('click', () => {
                if (lpPickerTarget === 'cover') {
                    const input = document.getElementById('lp-blog-image');
                    if (input) input.value = item.relative_path;
                } else {
                    window.lpInsertSnippet(`\n<figure><img src="${item.url}" alt="${item.alt_text}" class="rounded-xl" /><figcaption>${item.title}</figcaption></figure>\n`);
                }
                window.lpCloseFilePicker();
            });
            grid.appendChild(card);
        });
    } catch {
        grid.innerHTML = '<p class="col-span-full text-center text-xs text-rose-500 py-8">Gagal memuat File Manager.</p>';
    }
};

window.lpCloseFilePicker = function () {
    const modal = document.getElementById('lp-picker-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

// Menu FontAwesome IconPickerDropdown selection
window.lpSelectIcon = function (iconClass) {
    const input = document.getElementById('lp-icon-input');
    const preview = document.getElementById('lp-icon-preview');
    const label = document.getElementById('lp-icon-label');
    const dropdown = document.getElementById('lp-icon-dropdown');
    if (input) input.value = iconClass;
    if (preview) preview.className = iconClass + ' text-blue-600';
    if (label) label.textContent = iconClass;
    if (dropdown) dropdown.classList.add('hidden');
};

// Comment reply helpers
window.lpReplyTo = function (commentId, authorName) {
    const parentInput = document.getElementById('lp-reply-parent');
    const banner = document.getElementById('lp-reply-banner');
    const nameEl = document.getElementById('lp-reply-name');
    if (parentInput) parentInput.value = commentId;
    if (nameEl) nameEl.textContent = authorName;
    if (banner) {
        banner.classList.remove('hidden');
        banner.classList.add('flex');
    }
    const form = parentInput?.closest('form');
    if (form) form.scrollIntoView({ behavior: 'smooth', block: 'center' });
};

window.lpCancelReply = function () {
    const parentInput = document.getElementById('lp-reply-parent');
    const banner = document.getElementById('lp-reply-banner');
    if (parentInput) parentInput.value = '0';
    if (banner) {
        banner.classList.add('hidden');
        banner.classList.remove('flex');
    }
};

// AI Writer Gemini Plugin Modal (SweetAlert2)
window.lpOpenAiWriter = async function (endpoint) {
    const { value: topic } = await Swal.fire({
        title: 'AI Blog Writer (Gemini)',
        input: 'text',
        inputLabel: 'Masukkan topik artikel yang ingin dibuat drafnya:',
        inputPlaceholder: 'Contoh: Cara Optimasi Query Eloquent di Laravel 13',
        showCancelButton: true,
        confirmButtonText: 'Generate Draf',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#7c3aed',
    });
    if (!topic) return;

    Swal.fire({
        title: 'Menyusun Draf Artikel...',
        text: 'Menghubungi Google Gemini AI',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading(),
    });

    try {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const resp = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({ topic }),
        });
        const json = await resp.json();
        if (!resp.ok || !json.ok) {
            throw new Error(json.message || 'Gagal menghasilkan draf AI.');
        }
        const d = json.data || {};
        if (d.title && document.getElementById('lp-blog-title')) document.getElementById('lp-blog-title').value = d.title;
        if (d.content && document.getElementById('lp-blog-content')) document.getElementById('lp-blog-content').value = d.content;
        if (d.preview_content && document.getElementById('lp-blog-preview')) document.getElementById('lp-blog-preview').value = d.preview_content;
        if (d.description && document.getElementById('lp-blog-description')) document.getElementById('lp-blog-description').value = d.description;
        if (d.keywords && document.getElementById('lp-blog-keywords')) document.getElementById('lp-blog-keywords').value = d.keywords;

        Swal.fire({ icon: 'success', title: 'Draf AI Siap!', text: 'Silakan tinjau dan sunting sebelum publikasi.', timer: 2500, showConfirmButton: false });
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'AI Writer Gagal', text: err.message || 'Terjadi kesalahan.' });
    }
};
