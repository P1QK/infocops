document.addEventListener('DOMContentLoaded', () => {
    // 0. Hamburger Navigation Drawer
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const navDrawer = document.getElementById('navDrawer');
    const navBackdrop = document.getElementById('navBackdrop');
    const navDrawerClose = document.getElementById('navDrawerClose');

    function setDrawerOpen(isOpen) {
        if (!hamburgerBtn || !navDrawer || !navBackdrop) return;
        hamburgerBtn.classList.toggle('is-open', isOpen);
        hamburgerBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        navDrawer.classList.toggle('open', isOpen);
        navDrawer.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
        navBackdrop.classList.toggle('open', isOpen);
        document.body.style.overflow = isOpen ? 'hidden' : '';
    }

    if (hamburgerBtn && navDrawer && navBackdrop) {
        hamburgerBtn.addEventListener('click', () => {
            const willOpen = !navDrawer.classList.contains('open');
            setDrawerOpen(willOpen);
        });
        navBackdrop.addEventListener('click', () => setDrawerOpen(false));
        if (navDrawerClose) {
            navDrawerClose.addEventListener('click', () => setDrawerOpen(false));
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && navDrawer.classList.contains('open')) {
                setDrawerOpen(false);
            }
        });
    }

    // 1. Inline PDF Preview Modal
    const modal = document.getElementById('pdfPreviewModal');
    const modalTitle = document.getElementById('pdfModalTitle');
    const modalFrame = document.getElementById('pdfModalFrame');
    const modalOpenTab = document.getElementById('pdfModalOpenTab');
    const modalDownload = document.getElementById('pdfModalDownload');
    const modalClose = document.getElementById('pdfModalClose');

    function openPdfModal(viewUrl, title, downloadUrl) {
        if (!modal || !modalFrame) return;
        modalTitle.textContent = title || 'ดูเอกสาร PDF';
        modalFrame.src = viewUrl;
        if (modalOpenTab) modalOpenTab.href = viewUrl;
        if (modalDownload) modalDownload.href = downloadUrl || viewUrl;
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closePdfModal() {
        if (!modal || !modalFrame) return;
        modal.classList.remove('open');
        modalFrame.src = 'about:blank';
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-pdf-preview]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            openPdfModal(
                btn.getAttribute('data-pdf-preview'),
                btn.getAttribute('data-pdf-title'),
                btn.getAttribute('data-pdf-download')
            );
        });
    });

    if (modalClose) {
        modalClose.addEventListener('click', closePdfModal);
    }

    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closePdfModal();
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal && modal.classList.contains('open')) {
            closePdfModal();
        }
    });

    // 2. Live Mosteller BSA Calculator on Patient Profile Forms
    const weightInput = document.getElementById('weight_kg');
    const heightInput = document.getElementById('height_cm');
    const bsaDisplay = document.getElementById('liveBsaValue');

    function updateBsa() {
        if (!weightInput || !heightInput || !bsaDisplay) return;
        const w = parseFloat(weightInput.value);
        const h = parseFloat(heightInput.value);
        if (w > 0 && h > 0) {
            const bsa = Math.sqrt((h * w) / 3600);
            bsaDisplay.textContent = bsa.toFixed(2) + ' m²';
        } else {
            bsaDisplay.textContent = '— m²';
        }
    }

    if (weightInput && heightInput && bsaDisplay) {
        weightInput.addEventListener('input', updateBsa);
        heightInput.addEventListener('input', updateBsa);
        updateBsa();
    }

    // 3. Delete confirmations
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const message = form.getAttribute('data-confirm') || 'ยืนยันการลบข้อมูลนี้?';
            if (!window.confirm(message)) {
                e.preventDefault();
            }
        });
    });
});
