<?php
    // Ambil data opsi privilege
    $data_option_privilege = $data_aksi->get_all_data_privilege('aksi');          
?>
<div class="card">
    <div class="card-body">
        <form action="../transaksi/aksi/add" method="post">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('aksi', 'insert'); ?>">
            
            <!-- Input untuk kolom privilegeID -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small>Kategori Publikasi 
                </div>
                <select name="privilegeID" class="form-control text-capitalize" required>
                    <option value="" disabled selected>-- Pilih privilege --</option>
                    <!-- Contoh statis. Pada implementasinya, ambil data opsi ini dari tabel kategori menggunakan looping PHP -->
                    
                    <?php foreach($data_option_privilege['data'] as $privilege): ?>
                        <option value="<?= $privilege['id_privilege'] ?>"><?= $privilege['nama'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- 2. Varchar(50): konten -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Konten
                </div>
                <input type="text" name="konten" class="form-control" maxlength="50" placeholder="Masukkan konten/menu" required>
            </div>

            <!-- 3. Enum: lihat -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Akses Lihat
                </div>
                <select name="lihat" class="form-control" required>
                    <option value="Y">Y (Akses Diizinkan)</option>
                    <option value="N" selected>N (Akses Ditolak)</option>
                </select>
            </div>

            <!-- 4. Enum: tambah -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Akses Tambah
                </div>
                <select name="tambah" class="form-control" required>
                    <option value="Y">Y (Akses Diizinkan)</option>
                    <option value="N" selected>N (Akses Ditolak)</option>
                </select>
            </div>

            <!-- 5. Enum: edit -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Akses Edit
                </div>
                <select name="edit" class="form-control" required>
                    <option value="Y">Y (Akses Diizinkan)</option>
                    <option value="N" selected>N (Akses Ditolak)</option>
                </select>
            </div>

            <!-- 6. Enum: hapus -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Akses Hapus
                </div>
                <select name="hapus" class="form-control" required>
                    <option value="Y">Y (Akses Diizinkan)</option>
                    <option value="N" selected>N (Akses Ditolak)</option>
                </select>
            </div>

            <button class="btn btn-success w-100" type="submit">TAMBAH</button>
        </form>
    </div>
</div>