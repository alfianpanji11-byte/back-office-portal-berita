<?php
    $data_option_pulau = $data_panorama->get_all_data_pulau();
?>
<div class="card">
    <div class="card-body">
        <form action="../transaksi/panorama/add" method="post" enctype="multipart/form-data">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('panorama', 'insert'); ?>">
            
            <!-- Select Kategori -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small>Kategori Panorama 
                </div>
                <select name="pulauID" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Kategori --</option>
                    <?php if(!empty($data_option_pulau['data'])): ?>
                        <?php foreach($data_option_pulau['data'] as $pulau): ?>
                            <option value="<?= $pulau['id_pulau'] ?>"><?= $pulau['caption'] ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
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