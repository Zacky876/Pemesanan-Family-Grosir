/* =========================================================
   JS folder checkout (views/user/checkout/)
   - index.blade.php   : panel metode, perbesar QRIS, modal konfirmasi
   - success.blade.php : tampilkan QRIS, pratinjau & kirim bukti bayar
   Tiap bagian hanya jalan jika elemennya ada di halaman.
   ========================================================= */

/* ---------------------------------------------------------
   HALAMAN INDEX (konfirmasi checkout)
   --------------------------------------------------------- */
function initCheckoutForm() {
    const form = document.getElementById('checkoutForm');
    if (!form) return;

    const radios = form.querySelectorAll('input[name="payment_method"]');
    const panels = {
        qris: document.getElementById('panel-qris'),
        cash: document.getElementById('panel-cash'),
    };

    const syncPanels = () => {
        const chosen = form.querySelector('input[name="payment_method"]:checked');
        Object.entries(panels).forEach(([key, panel]) => {
            if (panel) panel.classList.toggle('is-active', !!chosen && chosen.value === key);
        });
    };

    radios.forEach((radio) => radio.addEventListener('change', syncPanels));
    syncPanels();

    const qrisBox = document.getElementById('qrisLightbox');
    if (qrisBox) {
        ['qrisOpen', 'qrisOpenBtn'].forEach((id) => {
            const el = document.getElementById(id);
            if (el) el.addEventListener('click', () => qrisBox.classList.add('is-open'));
        });
        qrisBox.addEventListener('click', () => qrisBox.classList.remove('is-open'));
    }

    const modal = document.getElementById('confirmModal');
    const okBtn = document.getElementById('confirmOk');
    const cancelBtn = document.getElementById('confirmCancel');
    const methodText = document.getElementById('confirmMethod');
    const submitBtn = document.getElementById('checkoutSubmit');
    if (!modal || !okBtn || !cancelBtn) return;

    let lastFocus = null;

    const openModal = () => {
        const chosen = form.querySelector('input[name="payment_method"]:checked');
        if (methodText && chosen) {
            methodText.textContent = chosen.value === 'qris' ? 'QRIS' : 'Tunai di kasir';
        }
        lastFocus = document.activeElement;
        modal.classList.add('is-open');
        okBtn.focus();
    };

    const closeModal = () => {
        modal.classList.remove('is-open');
        if (lastFocus) lastFocus.focus();
    };

    form.addEventListener('submit', (event) => {
        if (form.dataset.confirmed === '1') return;
        event.preventDefault();
        openModal();
    });

    okBtn.addEventListener('click', () => {
        form.dataset.confirmed = '1';
        okBtn.disabled = true;
        cancelBtn.disabled = true;
        okBtn.textContent = 'Memproses...';
        if (submitBtn) submitBtn.disabled = true;
        form.submit();
    });

    cancelBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        if (modal.classList.contains('is-open')) closeModal();
        if (qrisBox) qrisBox.classList.remove('is-open');
    });
}

/* ---------------------------------------------------------
   HALAMAN SUCCESS (konfirmasi pembayaran)
   --------------------------------------------------------- */
function initPaymentConfirm() {
    /* ----- Modal QRIS ----- */
    const qrisModal = document.getElementById('scQrisModal');
    const showBtn = document.getElementById('scQrisShow');
    const closeBtn = document.getElementById('scQrisClose');

    if (qrisModal && showBtn) {
        const open = () => qrisModal.classList.add('is-open');
        const close = () => qrisModal.classList.remove('is-open');

        showBtn.addEventListener('click', open);
        if (closeBtn) closeBtn.addEventListener('click', close);
        qrisModal.addEventListener('click', (event) => {
            if (event.target === qrisModal) close();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') close();
        });
    }

    /* ----- Form bukti pembayaran ----- */
    const form = document.getElementById('proofForm');
    const input = document.getElementById('payment_proof');
    if (!form || !input) return;

    const fileName = document.getElementById('proofFileName');
    const preview = document.getElementById('proofPreview');
    const error = document.getElementById('proofError');
    const submit = document.getElementById('proofSubmit');
    const MAX_SIZE = 2 * 1024 * 1024; // 2 MB, sama dengan validasi server

    const reset = () => {
        input.value = '';
        fileName.textContent = 'Pilih file bukti pembayaran';
        preview.classList.remove('is-visible');
        preview.removeAttribute('src');
    };

    input.addEventListener('change', () => {
        const file = input.files[0];
        error.textContent = '';
        if (!file) return reset();

        if (file.size > MAX_SIZE) {
            reset();
            error.textContent = 'Ukuran file maksimal 2 MB.';
            return;
        }

        fileName.textContent = file.name;
        preview.src = URL.createObjectURL(file);
        preview.classList.add('is-visible');
    });

    form.addEventListener('submit', () => {
        submit.disabled = true;
        submit.textContent = 'Mengirim...';
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initCheckoutForm();
    initPaymentConfirm();
});