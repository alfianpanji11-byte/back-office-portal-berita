<?php 
    $panorama_id          = justInteger($lock_data->useDecrypt($_GET['req'])); 
    $data_option_pulau    = $data_panorama->get_all_data_pulau();
    $result               = $data_panorama->get_data_panorama_by_id($panorama_id);
?>
<div class="card">
    <div class="card-body">
        <!-- Tambahkan enctype="multipart/form-data" -->
        <form action="../transaksi/panorama/update" method="post" enctype="multipart/form-data">
            
            <!-- Ubah fitur token menjadi 'pulau' -->
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('panorama', 'update'); ?>">
            <input type="hidden" name="id_panorama" value="<?= $panorama_id; ?>">
            
          <!-- Select Kategori -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small>Kategori panorama 
                </div>
                <select name="catID" class="form-control" required>
                    <?php if(!empty($data_option_pulau['data'])): ?>
                        <?php foreach($data_option_pulau['data'] as $pulau): ?>
                            <option value="<?= $pulau['id_pulau'] ?>" <?= (($result['data']['pulauID'] ?? '') == $pulau['id_pulau']) ? 'selected' : ''; ?>>
                                <?= $pulau['caption'] ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Link -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> Link 
                </div>
               <textarea name="link" class="form-control" required><?= htmlspecialchars($result['data']['link'] ?? ''); ?></textarea>
            </div>

            <!-- Upload Gambar (Tanpa required agar opsional saat update) -->
            <div class="form-group">
                <div class="form-label">Upload Gambar Baru (Opsional)</div>
                <input type="file" name="img" class="form-control" accept="image/*">
                <?php if(!empty($result['data']['img'])): ?>
                    <small class="text-muted">Gambar saat ini: <?= $result['data']['img']; ?></small>
                <?php endif; ?>
            </div>

             <div class="form-group">
                <div class="form-label">Status</div>
                <select name="status" class="form-control">
                    <option value="Y" <?= (($result['data']['status'] ?? '') == 'Y') ? 'selected' : ''; ?>>Aktif (Y)</option>
                    <option value="N" <?= (($result['data']['status'] ?? '') == 'N') ? 'selected' : ''; ?>>Tidak Aktif (N)</option>
                </select>
            </div>

            <button class="btn btn-success w-100" type="submit">UPDATE</button>
        </form>
    </div>
</div>