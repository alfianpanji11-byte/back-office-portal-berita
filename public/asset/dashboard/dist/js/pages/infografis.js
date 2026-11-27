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
                url: 'transaksi/infografis/delete',
                type: 'POST',
                dataType: 'json',

                data: {
                    token: token_req,
                    id_infografis: id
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