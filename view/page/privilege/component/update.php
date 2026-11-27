<?php 
    $kategori_id = justInteger($lock_data->useDecrypt($_GET['req'])); 
    $result      = $data_privilege->get_data_privilege_by_id($kategori_id);
    // print_r($result);
?>

<div class="card">
    <div class="card-body">
        <form action="../transaksi/privilege/update" method="post">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('privilege', 'update'); ?>">
            <input type="hidden" name="id_privilege" value="<?= $kategori_id; ?>">
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Nama
                </div>
                <input type="varchar(50)" class="form-control" name="nama" value="<?= $result['data']['nama']; ?>">
            </div>
            <button class="btn btn-success w-100" type="submit">TAMBAH</button>
        </form>
    </div>
</div>