<div class="card">
    <div class="card-body">
        <form action="../transaksi/kategori/add" method="post">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('kategori', 'insert'); ?>">
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Tipe 
                </div>
                <input type="text" name="type" class="form-control">
            </div>
            <div class="form-group">
                <div class="form-label">Konten <small> (Optional) </small> </div>
                <input type="text" name="content" class="form-control">
            </div>
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small>
                    Deskripsi
                </div>
                <input type="text" name="description" class="form-control" require>
            </div>
            <button class="btn btn-success w-100" type="submit">TAMBAH</button>
        </form>


    </div>
</div>