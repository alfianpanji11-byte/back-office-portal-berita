// component table page privilege - action delete data privilege
$(document).on('click', '.act-delete', function (e) {

    e.preventDefault();

    const $button = $(this);
    const id = $button.data('id');

    Swal.fire({
        title: 'Hapus data?',
        text: 'Data yang dihapus tidak dapat dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then(function (result) {

        if (!result.isConfirmed) {
            return;
        }

        $button.prop('disabled', true);

        /*
         * Token pada row yang sedang diklik
         */
        const $token = $('.token[data_id="' + id + '"]');

        if (!$token.length) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Token tidak ditemukan.'
            });

            $button.prop('disabled', false);
            return;
        }

        /*
         * Ambil halaman yang sama.
         *
         * PHP akan menjalankan:
         *
         * createTokenTransaction(...)
         *
         * kembali.
         */
        $('<div>').load(window.location.href + ' .token[data_id="' + id + '"]', function (response, status) {

            if (status !== 'success') {

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Gagal memperbarui token.'
                });

                $button.prop('disabled', false);
                return;
            }

            /*
             * Token baru hasil render PHP
             */
            const $newToken = $(this).find('.token[data_id="' + id + '"]');

            if (!$newToken.length) {

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Token baru tidak ditemukan.'
                });

                $button.prop('disabled', false);
                return;
            }

            const token_req = $newToken.val();

            /*
             * Update token pada halaman aktif
             */
            $token.val(token_req);

            /*
             * Sekarang token benar-benar sudah baru.
             * Baru kirim request delete.
             */
            $.ajax({
                url: 'transaksi/album/delete',
                type: 'POST',
                dataType: 'json',

                data: {
                    token: token_req,
                    id_album: id
                }
            })

            .done(function (data) {

                if (data.code === 200) {

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(function () {
                        location.reload();
                    });

                } else {

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: data.message || 'Data gagal dihapus.'
                    });

                    $button.prop('disabled', false);
                }

            })

            .fail(function (xhr) {

                console.error(xhr.responseText);

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Request gagal diproses oleh server.'
                });

                $button.prop('disabled', false);
            });

        });

    });

});

// component preview page privilege - action insert data aksi
$(document).on('submit', '#form-add-foto', function (e) {
    e.preventDefault();

    const $form = $(this);
    const $button = $form.find('.btn-submit-foto');
    /*
     * 1. Kunci tombol submit SEGERA mungkin agar tidak bisa diklik berkali-kali
     */
    $button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memproses...');

    /*
     * 2. GUNAKAN FormData AGAR FILE GAMBAR BISA TERKIRIM VIA AJAX
     */
    const formData = new FormData(this);

    /*
     * 3. Kirim data langsung via AJAX dengan konfigurasi FormData
     */
    $.ajax({
        url: '../transaksi/foto/insert',
        type: 'POST',
        dataType: 'json',
        data: formData,
        contentType: false, // Wajib bernilai false saat mengirim file dengan FormData
        processData: false  // Wajib bernilai false saat mengirim file dengan FormData
    })

    .done(function (data) {
        console.log(data);
        if (data.code === 200 || data.status === 'success') {

            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: data.message || 'Data berhasil ditambahkan.',
                timer: 1500,
                showConfirmButton: false
            }).then(function () {
                
                // Reset input form
                $form[0].reset();

                /*
                 * 4. Refresh Tabel sekaligus Ambil Token Baru untuk transaksi berikutnya
                 */
                $('#table-foto').load(window.location.href + ' #table-foto > *');
                
                // Ambil token transaksi baru dari server untuk penambahan data berikutnya
                $('<div>').load(window.location.href + ' .token-add', function () {
                    const newTokenVal = $(this).find('.token-add').val();
                    if (newTokenVal) {
                        $form.find('.token-add').val(newTokenVal);
                    }
                    // Kembalikan tombol ke kondisi aktif
                    $button.prop('disabled', false).text('TAMBAH');
                });

            });

        } else {
            console.log(data);
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: data.message || 'Data gagal disimpan.'
            });

            // Apabila gagal di server (misal token invalid/expired), ambil token baru
            refreshTokenAdd($form, $button);
        }

    })
    .fail(function (xhr) {

        console.error(xhr.responseText);

        let errorText = 'Request gagal diproses oleh server.';
        try {
            let res = JSON.parse(xhr.responseText);
            if (res && res.message) {
                errorText = res.message;
            }
        } catch (e) {}

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: errorText
        });

        // Apabila request error/fail, refresh token agar user bisa mencoba lagi
        refreshTokenAdd($form, $button);
    });
});

// component preview page privilege - action delete data aksi
$(document).on('click', '.btn-delete-foto', function (e) {
    e.preventDefault();

    const $button = $(this);
    const id = $button.data('id');
    const $tokenInput = $button.closest('td').find('.token-delete-foto');

    Swal.fire({
        title: 'Hapus data?',
        text: 'Data yang dihapus tidak dapat dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then(function (result) {
        if (!result.isConfirmed) return;

        $button.prop('disabled', true);

        // Muat ulang bagian tabel/input dari halaman saat ini
        $('<div>').load(window.location.href, function (response, status) {
            if (status !== 'success') {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memperbarui token.' });
                $button.prop('disabled', false);
                return;
            }

            // Cari input token baru yang cocok berdasarkan data-id
            const tokenFresh = $(this).find('.token-delete-foto').filter(function () {
                return $(this).attr('data-id') == id || $(this).attr('data_id') == id;
            }).val();

            if (!tokenFresh) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Token baru tidak ditemukan.' });
                $button.prop('disabled', false);
                return;
            }

            // Update nilai token pada halaman aktif
            $tokenInput.val(tokenFresh);

            // Kirim request delete
            $.ajax({
                url: '../transaksi/foto/delete',
                type: 'POST',
                dataType: 'json',
                data: {
                    token: tokenFresh,
                    id_foto: id
                }
            })
            .done(function (data) {
                if (data.code === 200) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(function () {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: data.message || 'Data gagal dihapus.'
                    });
                    $button.prop('disabled', false);
                }
            })
            .fail(function (xhr) {
                console.error(xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Request gagal diproses oleh server.'
                });
                $button.prop('disabled', false);
            });
        });
    });
});

/**
 * Helper Function untuk memperbarui token jika request gagal/selesai
 */
function refreshTokenAdd($form, $button) {
    $('<div>').load(window.location.href + ' .token-add', function () {
        const newTokenVal = $(this).find('.token-add').val();
        if (newTokenVal) {
            $form.find('.token-add').val(newTokenVal);
        }
        $button.prop('disabled', false).text('TAMBAH');
    });
}