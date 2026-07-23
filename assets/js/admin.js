function toggleAdminSidebar() {
    const wrapper = document.getElementById('wrapper');
    const overlay = document.getElementById('sidebar-overlay');
    if (wrapper) wrapper.classList.toggle('toggled');
    if (overlay) {
        if (wrapper && wrapper.classList.contains('toggled')) {
            overlay.classList.add('show');
        } else {
            overlay.classList.remove('show');
        }
    }
}

function confirmDelete(event, url, message = 'Data yang dihapus tidak dapat dikembalikan!') {
    if (event) event.preventDefault();
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ea580c',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fa-solid fa-trash me-1"></i> Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                confirmButton: 'btn btn-danger px-4 py-2 rounded-3 font-bold me-2',
                cancelButton: 'btn btn-secondary px-4 py-2 rounded-3 font-bold'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    } else if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        window.location.href = url;
    }
    return false;
}

function showEditPaslonModal() {
    const el = document.getElementById('paslonModal');
    if (el && typeof bootstrap !== 'undefined') {
        const editModal = new bootstrap.Modal(el);
        editModal.show();
    }
}
