<?php 
    $kategori_id = justInteger($lock_data->useDecrypt($_GET['req'])); 
    $result      = $data_kategori->get_data_kategori_by_id($kategori_id);
    // print_r($result);
?>

<div class="card">
    <div class="card-body">
        <form action="../transaksi/kategori/update" method="post">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('kategori', 'update'); ?>">
            <input type="hidden" name="id_kategori" value="<?= $kategori_id; ?>">
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Tipe
                </div>
                <input type="text" class="form-control" name="type" value="<?= $result['data']['type']; ?>">
            </div>
            <div class="form-group">
                <div class="form-label">Konten <small> (Optional) </small> </div>
                <input type="text" class="form-control" name="content" value="<?= $result['data']['content']; ?>">
            </div>
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small>
                    Deskripsi
                </div>
                <input type="text" class="form-control" name="description" value="<?= $result['data']['description']; ?>">
            </div>
            <button class="btn btn-success w-100" type="submit">TAMBAH</button>
        </form>
    </div>
</div>