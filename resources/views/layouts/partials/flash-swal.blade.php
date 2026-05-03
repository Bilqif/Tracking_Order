<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
    function titleForSuccess(msg) {
        var m = (String(msg || '')).toLowerCase();
        if (m.indexOf('login berhasil') !== -1) return 'Login berhasil';
        if (m.indexOf('logout') !== -1) return 'Logout berhasil';
        if (m.indexOf('dihapus') !== -1) return 'Berhasil menghapus';
        if (m.indexOf('diperbarui') !== -1 || m.indexOf('status berhasil') !== -1) return 'Berhasil mengubah data';
        if (m.indexOf('ditambah') !== -1 || m.indexOf('ditambahkan') !== -1) return 'Berhasil menambah data';
        return 'Berhasil';
    }

    var success = @json(session('success'));
    var err = @json(session('error'));
    if (success) {
        Swal.fire({
            icon: 'success',
            title: titleForSuccess(success),
            text: success,
            timer: 2200,
            showConfirmButton: false
        });
    }
    if (err) {
        Swal.fire({ icon: 'error', title: 'Gagal', text: err });
    }
    @if (isset($errors) && $errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Input tidak valid',
            text: @json($errors->first())
        });
    @endif

    document.body.addEventListener('click', function (e) {
        var a = e.target.closest('a.js-swal-delete');
        if (!a) return;
        e.preventDefault();
        var url = a.getAttribute('href');
        if (!url) return;
        Swal.fire({
            title: 'Hapus data?',
            text: a.getAttribute('data-swal-text') || 'Data yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#8898aa',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then(function (res) {
            if (res.isConfirmed) window.location.href = url;
        });
    });
})();
</script>
