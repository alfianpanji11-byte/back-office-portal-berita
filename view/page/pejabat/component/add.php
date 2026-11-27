<?php
    $data_option_kategori = $data_pejabat->get_all_data_kategori('pejabat');           
?>
<div class="card">
    <div class="card-body">
        <!-- WAJIB menambahkan enctype="multipart/form-data" untuk unggah foto (img) -->
        <form action="../transaksi/pejabat/add" method="post" enctype="multipart/form-data">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('pejabat', 'insert'); ?>">
            
            <!-- 1. Kategori (catID) -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> Kategori Pejabat 
                </div>
                <select name="catID" class="form-control text-capitalize" required>
                    <option value="" disabled selected>-- Pilih Kategori --</option>
                    <?php foreach($data_option_kategori['data'] as $kategori): ?>
                        <option value="<?= $kategori['id_kategori'] ?>"><?= $kategori['description'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- 3. Nama Pejabat (nama) -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> Nama Pejabat
                </div>
                <input type="text" name="nama" class="form-control" maxlength="50" placeholder="Masukkan nama lengkap beserta gelar" required>
            </div>

            <!-- 4. Alamat (alamat) -->
            <div class="form-group">
                <div class="form-label">Alamat</div>
                <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat kantor / tempat bertugas"></textarea>
            </div>

            <!-- 5. No. Telepon (telp) -->
            <div class="form-group">
                <div class="form-label">No. Telepon</div>
                <input type="text" name="telp" class="form-control" maxlength="50" placeholder="Contoh: 08123456789">
            </div>

            <!-- 6. Email (email) -->
            <div class="form-group">
                <div class="form-label">Email</div>
                <input type="email" name="email" class="form-control" maxlength="50" placeholder="Contoh: pejabat@kepulauanseribu.go.id">
            </div>

            <!-- 7. Profile / Ringkasan Biografi (profile) -->
            <div class="form-group">
                <div class="form-label">Profil / Riwayat Singkat</div>
                <textarea name="profile" class="form-control" rows="4" placeholder="Masukkan ringkasan biografi pejabat"></textarea>
            </div>

            <!-- 8. Foto / Gambar (img) -->
            <div class="form-group">
                <div class="form-label">Upload Foto Pejabat</div>
                <input type="file" name="img" class="form-control" accept="image/*" required>
            </div>

            <!-- 9. Status (status: Y/N) -->
            <div class="form-group">
                <div class="form-label">Status</div>
                <select name="status" class="form-control">
                    <option value="Y" selected>Aktif (Y)</option>
                    <option value="N">Tidak Aktif (N)</option>
                </select>
            </div>

            <button class="btn btn-success w-100" type="submit">TAMBAH PEJABAT</button>
        </form>

    </div>
</div>