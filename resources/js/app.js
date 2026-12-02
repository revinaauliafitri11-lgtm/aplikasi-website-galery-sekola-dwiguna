function initMobileMenu() {
    const toggle = document.querySelector('[data-mobile-menu-toggle]');
    const panel = document.querySelector('[data-mobile-menu-panel]');

    if (!toggle || !panel) {
        return;
    }

    toggle.addEventListener('click', () => {
        panel.classList.toggle('hidden');
    });

    panel.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => panel.classList.add('hidden'));
    });
}

function initLightbox() {
    const triggers = Array.from(document.querySelectorAll('[data-lightbox-item]'));

    if (triggers.length === 0) {
        return;
    }

    const items = triggers.map((trigger) => ({
        src: trigger.dataset.full || trigger.getAttribute('href'),
        title: trigger.dataset.title || '',
        caption: trigger.dataset.caption || '',
        detail: trigger.dataset.detail || trigger.getAttribute('href'),
    }));

    const overlay = document.createElement('div');
    overlay.className = 'fixed inset-0 z-[100] hidden items-center justify-center bg-ink/95 p-4';
    overlay.innerHTML = `
        <button type="button" data-lightbox-close class="absolute right-5 top-5 grid size-10 place-items-center border border-white/30 text-white transition hover:bg-white/10" aria-label="Tutup">&times;</button>
        <button type="button" data-lightbox-prev class="absolute left-3 z-10 grid size-11 place-items-center border border-white/30 text-2xl text-white transition hover:bg-white/10 sm:left-8" aria-label="Foto sebelumnya">&#8249;</button>
        <figure class="flex max-h-full w-full max-w-5xl flex-col items-center gap-4">
            <img data-lightbox-image class="max-h-[78vh] w-auto max-w-full object-contain" alt="">
            <figcaption class="text-center text-white">
                <p data-lightbox-title class="text-base font-semibold"></p>
                <p data-lightbox-caption class="mt-1 text-sm text-white/70"></p>
                <p data-lightbox-counter class="mt-2 text-xs text-white/60"></p>
                <a data-lightbox-detail href="#" class="mt-4 inline-flex border border-white/40 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/10">
                    Lihat foto &amp; komentar
                </a>
            </figcaption>
        </figure>
        <button type="button" data-lightbox-next class="absolute right-3 z-10 grid size-11 place-items-center border border-white/30 text-2xl text-white transition hover:bg-white/10 sm:right-8" aria-label="Foto berikutnya">&#8250;</button>
    `;
    document.body.appendChild(overlay);

    const image = overlay.querySelector('[data-lightbox-image]');
    const title = overlay.querySelector('[data-lightbox-title]');
    const caption = overlay.querySelector('[data-lightbox-caption]');
    const counter = overlay.querySelector('[data-lightbox-counter]');
    const detail = overlay.querySelector('[data-lightbox-detail]');
    let currentIndex = 0;

    function render() {
        const item = items[currentIndex];
        image.src = item.src;
        image.alt = item.title;
        title.textContent = item.title;
        caption.textContent = item.caption;
        counter.textContent = `${currentIndex + 1} / ${items.length}`;
        detail.href = item.detail || '#';
    }

    function open(index) {
        currentIndex = index;
        render();
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function close() {
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
        document.body.style.overflow = '';
    }

    function move(step) {
        currentIndex = (currentIndex + step + items.length) % items.length;
        render();
    }

    triggers.forEach((trigger, index) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            open(index);
        });
    });

    overlay.querySelector('[data-lightbox-close]').addEventListener('click', close);
    overlay.querySelector('[data-lightbox-prev]').addEventListener('click', () => move(-1));
    overlay.querySelector('[data-lightbox-next]').addEventListener('click', () => move(1));
    overlay.addEventListener('click', (event) => {
        if (event.target === overlay || event.target.closest('figure')) {
            if (event.target === overlay) {
                close();
            }
        }
    });

    document.addEventListener('keydown', (event) => {
        if (overlay.classList.contains('hidden')) {
            return;
        }

        if (event.key === 'Escape') {
            close();
        } else if (event.key === 'ArrowLeft') {
            move(-1);
        } else if (event.key === 'ArrowRight') {
            move(1);
        }
    });
}

function initSlugSync() {
    const nameInput = document.querySelector('#name');
    const slugInput = document.querySelector('#slug');

    if (!nameInput || !slugInput || slugInput.value !== '') {
        return;
    }

    let manuallyEdited = false;

    slugInput.addEventListener('input', () => {
        manuallyEdited = true;
    });

    nameInput.addEventListener('input', () => {
        if (manuallyEdited) {
            return;
        }

        slugInput.value = nameInput.value
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    });
}

function initCoverPreview() {
    const input = document.querySelector('#cover');
    const preview = document.querySelector('[data-cover-preview]');

    if (!input || !preview) {
        return;
    }

    input.addEventListener('change', () => {
        const file = input.files[0];

        if (file && file.type.startsWith('image/')) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        }
    });
}

function initUploadPreview() {
    const input = document.querySelector('#photos');
    const list = document.querySelector('[data-upload-list]');
    const emptyState = document.querySelector('[data-upload-empty]');

    if (!input || !list) {
        return;
    }

    input.addEventListener('change', () => {
        list.innerHTML = '';
        const files = Array.from(input.files).filter((file) => file.type.startsWith('image/'));

        emptyState?.classList.toggle('hidden', files.length > 0);

        files.forEach((file, index) => {
            const url = URL.createObjectURL(file);
            const suggestedTitle = file.name.replace(/\.[^.]+$/, '').replace(/[-_]+/g, ' ');
            const row = document.createElement('div');
            row.className = 'grid gap-4 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-[140px_1fr]';
            row.innerHTML = `
                <img src="${url}" alt="Pratinjau ${index + 1}" class="h-28 w-full rounded-xl object-cover sm:h-full">
                <div class="grid gap-3">
                    <div>
                        <label class="field-label">Judul foto ${index + 1}</label>
                        <input type="text" name="titles[]" value="${suggestedTitle.replace(/"/g, '&quot;')}" class="field-input" maxlength="255">
                    </div>
                    <div>
                        <label class="field-label">Keterangan (opsional)</label>
                        <input type="text" name="captions[]" class="field-input" maxlength="1000">
                    </div>
                </div>
            `;
            list.appendChild(row);
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initLightbox();
    initSlugSync();
    initCoverPreview();
    initUploadPreview();
});
