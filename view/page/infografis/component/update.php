<?php 
    $infografis_id        = justInteger($lock_data->useDecrypt($_GET['req'])); 
    $data_option_kategori = $data_infografis->get_all_data_kategori('publikasi');
    $result               = $data_infografis->get_data_infografis_by_id($infografis_id);
?>
<div class="card">
    <div class="card-body">
        <!-- Tambahkan enctype="multipart/form-data" -->
        <form action="../transaksi/infografis/update" method="post" enctype="multipart/form-data">
            
            <!-- Ubah fitur token menjadi 'infografis' -->
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('infografis', 'update'); ?>">
            <input type="hidden" name="id_infografis" value="<?= $infografis_id; ?>">
            
          <!-- Select Kategori -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small>Kategori Infografis 
                </div>
                <select name="catID" class="form-control" required>
                    <?php if(!empty($data_option_kategori['data'])): ?>
                        <?php foreach($data_option_kategori['data'] as $kategori): ?>
                            <option value="<?= $kategori['id_kategori'] ?>" <?= (($result['data']['catID'] ?? '') == $kategori['id_kategori']) ? 'selected' : ''; ?>>
                                <?= $kategori['description'] ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            
           <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> Nama
                </div>
                <input type="text" name="nama" class="form-control" maxlength="50" placeholder="Masukkan nama" value="<?= htmlspecialchars($result['data']['nama'] ?? ''); ?>" required>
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