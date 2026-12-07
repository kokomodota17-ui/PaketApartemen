import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Chart = Chart;
window.Swal = Swal;

/** Toast notification (SweetAlert2) */
window.toast = (icon, title) => {
    Swal.fire({
        toast: true, position: 'top-end', icon, title,
        showConfirmButton: false, timer: 3500, timerProgressBar: true,
    });
};

document.addEventListener('DOMContentLoaded', () => {
    // Konfirmasi (hapus / logout) untuk form dengan atribut data-confirm
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (form.dataset.confirmed === '1') return;
            e.preventDefault();
            Swal.fire({
                title: form.dataset.confirmTitle || 'Apakah Anda yakin?',
                text: form.dataset.confirm,
                icon: form.dataset.confirmIcon || 'warning',
                showCancelButton: true,
                confirmButtonColor: form.dataset.confirmColor || '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: form.dataset.confirmBtn || 'Ya, hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((r) => {
                if (r.isConfirmed) { form.dataset.confirmed = '1'; form.submit(); }
            });
        });
    });

    // Loading state pada tombol submit
    document.querySelectorAll('form[data-loading]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type=submit]');
            if (!btn || form.dataset.confirm) return;
            // ditunda agar nilai form tetap terkirim
            setTimeout(() => {
                btn.disabled = true;
                btn.innerHTML = '<svg class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/></svg> Memproses...';
            }, 0);
        });
    });
});

Alpine.start();
