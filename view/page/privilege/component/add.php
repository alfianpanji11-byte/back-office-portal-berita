<div class="card">
    <div class="card-body">
        <form action="../transaksi/privilege/add" method="post">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('privilege', 'insert'); ?>">
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Nama 
                </div>
                <input type="varchar(50)" name="nama" class="form-control">
            </div>

            <button class="btn btn-success w-100" type="submit">TAMBAH</button>
        </form>
    </div>
</div>