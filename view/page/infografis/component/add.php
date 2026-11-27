<?php
    $data_option_kategori = $data_infografis->get_all_data_kategori('publikasi');
?>
<div class="card">
    <div class="card-body">
        <form action="../transaksi/infografis/add" method="post" enctype="multipart/form-data">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('infografis', 'insert'); ?>">
            
            <!-- Select Kategori -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small>Kategori Infografis 
                </div>
                <select name="catID" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Kategori --</option>
                    <?php if(!empty($data_option_kategori['data'])): ?>
                        <?php foreach($data_option_kategori['data'] as $kategori): ?>
                            <option value="<?= $kategori['id_kategori'] ?>"><?= $kategori['description'] ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Nama -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> Nama
                </div>
                <input type="varchar" name="nama" class="form-control" required>
            </div>
            

            <!-- Link -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> Link 
                </div>
               <textarea type="text" name="link" class="form-control" required></textarea>
            </div>
            
            <!-- Foto / Gambar (img) -->
            <div class="form-group">
                <div class="form-label">Upload Gambar</div>
                <input type="file" name="img" class="form-control" accept="image/*" required>
            </div>

            <!-- Status (status: Y/N) -->
            <div class="form-group">
                <div class="form-label">Status</div>
                <select name="status" class="form-control">
                    <option value="Y" selected>Aktif (Y)</option>
                    <option value="N">Tidak Aktif (N)</option>
                </select>
            </div>

            <button class="btn btn-success w-100" type="submit">TAMBAH</button>
        </form>
    </div>
</div>