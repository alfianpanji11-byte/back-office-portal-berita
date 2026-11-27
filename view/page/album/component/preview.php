<?php 
    $album_id    = justInteger($lock_data->useDecrypt($_GET['req'])); 
    $result      = $data_album->get_data_album_by_id($album_id);
    $data_foto   = $data_album->get_data_foto_by_album($album_id);
?>

<div class="card">
    <div class="card-body">
        <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('album', 'update'); ?>">
        <input type="hidden" name="id_album" value="<?= $album_id; ?>">
        <div class="form-group">
            <div class="form-label">Album</div>
            <input type="text" class="form-control" name="judul" value="<?= $result['data']['judul']; ?>" disabled>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-body">
        <!-- Form Tambah foto -->
        <form id="form-add-foto" action="../transaksi/foto/add" method="post" enctype="multipart/form-data">
            <!-- Token CSRF khusus Form Add -->
            <input type="hidden" name="token" class="token-add" value="<?= $lock_data->createTokenTransaction('foto', 'insert'); ?>">
            <input type="hidden" name="fotoID" value="<?= $album_id; ?>">

            <!-- 1. Upload Foto (img) -->
            <div class="form-group">
                <div class="form-label">Upload Foto</div>
                <input type="file" name="img" class="form-control" accept="image/*" required>
            </div> 


            <!-- 2. Input Caption -->
            <div class="form-group">
                <div class="form-label">Caption</div>
                <input type="varchar" name="caption" class="form-control" maxlength="100" required>
            </div>

            <div class="row">
                <div class="col-lg-2 col-md-2 col-sm-12">
                    <button class="btn btn-success w-100 mt-3 btn-submit-foto" type="submit">TAMBAH</button>
                </div>
            </div>
        </form>        

        <div class="form-group mt-3 p-3">
            <div class="form-label text-center font-weight-bold text-uppercase">Daftar Foto</div>
            <table class="table table-bordered table-striped mt-3" id="table-foto">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Caption</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($data_foto['data'])): ?>
                    <tr>
                        <td class="text-capitalize text-center" colspan="3">Tidak ada data</td>
                    </tr>
                    <?php else: $no = 1; ?>
                        <?php foreach($data_foto['data'] as $result_foto): ?>
                            <tr class="text-capitalize">
                                <td><?= $no++ ?></td>
                                <td><?= $result_foto['img']; ?></td>
                                <td><?= isset($result_foto['caption']) ? $result_foto['caption'] : '-'; ?></td>
                                <td>
                                    <input type="hidden" class="token-delete-foto" data-id="<?= $lock_data->useEncrypt($result_foto['id_foto']); ?>" value="<?= $lock_data->createTokenTransaction('foto', 'delete'); ?>">
                                    <button type="button" class="btn btn-danger btn-sm btn-delete-foto" data-id="<?= $lock_data->useEncrypt($result_foto['id_foto']); ?>">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>        
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>    
    </div>
</div>