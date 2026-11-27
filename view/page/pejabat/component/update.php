<?php 
    $pejabat_id = justInteger($lock_data->useDecrypt($_GET['req'])); 
    $result      = $data_pejabat->get_data_pejabat_by_id($pejabat_id);
    // print_r($result);
?>

<div class="card">
    <div class="card-body">
        <form action="../transaksi/pejabat/update" method="post">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('pejabat', 'update'); ?>">
            <input type="hidden" name="id_pejabat" value="<?= $pejabat_id; ?>">
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Jabatan
                </div>
              <select name="catID" class="form-control text-capitalize" required>
                    <option value="" disabled selected>-- Pilih Kategori --</option>
                    <?php foreach($data_pejabat->get_all_data_kategori('pejabat')['data'] as $kategori): ?>
                        <option value="<?= $kategori['id_kategori'] ?>" <?= ($result['data']['catID'] == $kategori['id_kategori']) ? 'selected' : ''; ?>>
                            <?= $kategori['description'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
           <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> Nama Pejabat
                </div>
                <input type="text" name="nama" class="form-control" maxlength="50" placeholder="Masukkan nama lengkap beserta gelar" value="<?= $result['data']['nama']; ?>" required>
            </div>

            <div class="form-group">
                <div class="form-label">Alamat</div>
               <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat kantor / tempat bertugas"><?= $result['data']['alamat']; ?></textarea>
            </div>
            <div class="form-group">
                <div class="form-label">No. Telepon</div>
                <input type="text" name="telp" class="form-control" maxlength="50" placeholder="Contoh: 08123456789" value="<?= $result['data']['telp']; ?>">
            </div>
            
            <div class="form-group">
                <div class="form-label">Email</div>
                <input type="email" name="email" class="form-control" maxlength="50" placeholder="Contoh: pejabat@kepulauanseribu.go.id" value="<?= $result['data']['email']; ?>">
            </div>

            <div class="form-group">
                <div class="form-label">Profil / Riwayat Singkat</div>
                <textarea name="profile" class="form-control" rows="4" placeholder="Masukkan ringkasan biografi pejabat"><?= $result['data']['profile']; ?></textarea>
            </div>

            <div class="form-group">
                <div class="form-label">Upload Foto Pejabat</div>
                <input type="file" name="img" class="form-control" accept="image/*" required>
            </div>

             <div class="form-group">
                <div class="form-label">Status</div>
                <select name="status" class="form-control">
                    <option value="Y" selected>Aktif (Y)</option>
                    <option value="N">Tidak Aktif (N)</option>
                </select>
            </div>

            <button class="btn btn-success w-100" type="submit">UPDATE</button>
        </form>
    </div>
</div>