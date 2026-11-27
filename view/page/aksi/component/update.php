<?php 
    // 1. Ambil & dekripsi ID aksi
    $aksi_id = justInteger($lock_data->useDecrypt($_GET['req'])); 
    
    // 2. Ambil data aksi berdasarkan ID
    $result  = $data_aksi->get_data_aksi_by_id($aksi_id);
    
    // 3. Ambil list opsi privilege untuk dropdown
    $data_option_privilege = $data_aksi->get_all_data_privilege('aksi');
?>

<div class="card">
    <div class="card-body">
        <form action="../transaksi/aksi/update" method="post">
            
            <!-- Token Keamanan Transaksi -->
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('aksi', 'update'); ?>">
            
            <!-- Hidden Primary Key ID Aksi -->
            <input type="hidden" name="id_aksi" value="<?= $aksi_id; ?>">
            
            <!-- 1. Foreign Key: privilegeID -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Hak Akses / Privilege
                </div>
                <select name="privilegeID" class="form-control" required>
                    <option value="" disabled>-- Pilih Privilege --</option>
                    <?php 
                        $list_privilege = $data_option_privilege['data'] ?? $data_option_privilege;
                        if (!empty($list_privilege) && is_array($list_privilege)):
                            foreach($list_privilege as $priv): 
                                $id_priv = $priv['privilegeID'] ?? $priv['id_privilege'];
                                $selected = ($result['data']['privilegeID'] == $id_priv) ? 'selected' : '';
                    ?>
                        <option value="<?= $id_priv; ?>" <?= $selected; ?>>
                            <?= htmlspecialchars($priv['nama_privilege'] ?? $priv['privilege'] ?? $priv['description'] ?? ''); ?>
                        </option>
                    <?php 
                            endforeach; 
                        endif;
                    ?>
                </select>
            </div>

            <!-- 2. Varchar(50): konten -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Konten
                </div>
                <input type="text" name="konten" class="form-control" maxlength="50" value="<?= htmlspecialchars($result['data']['konten'] ?? ''); ?>" required>
            </div>

            <!-- 3. Enum: lihat -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Akses Lihat
                </div>
                <select name="lihat" class="form-control" required>
                    <option value="Y" <?= (($result['data']['lihat'] ?? '') == 'Y') ? 'selected' : ''; ?>>Y (Akses Diizinkan)</option>
                    <option value="N" <?= (($result['data']['lihat'] ?? '') == 'N') ? 'selected' : ''; ?>>N (Akses Ditolak)</option>
                </select>
            </div>

            <!-- 4. Enum: tambah -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Akses Tambah
                </div>
                <select name="tambah" class="form-control" required>
                    <option value="Y" <?= (($result['data']['tambah'] ?? '') == 'Y') ? 'selected' : ''; ?>>Y (Akses Diizinkan)</option>
                    <option value="N" <?= (($result['data']['tambah'] ?? '') == 'N') ? 'selected' : ''; ?>>N (Akses Ditolak)</option>
                </select>
            </div>

            <!-- 5. Enum: edit -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Akses Edit
                </div>
                <select name="edit" class="form-control" required>
                    <option value="Y" <?= (($result['data']['edit'] ?? '') == 'Y') ? 'selected' : ''; ?>>Y (Akses Diizinkan)</option>
                    <option value="N" <?= (($result['data']['edit'] ?? '') == 'N') ? 'selected' : ''; ?>>N (Akses Ditolak)</option>
                </select>
            </div>

            <!-- 6. Enum: hapus -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Akses Hapus
                </div>
                <select name="hapus" class="form-control" required>
                    <option value="Y" <?= (($result['data']['hapus'] ?? '') == 'Y') ? 'selected' : ''; ?>>Y (Akses Diizinkan)</option>
                    <option value="N" <?= (($result['data']['hapus'] ?? '') == 'N') ? 'selected' : ''; ?>>N (Akses Ditolak)</option>
                </select>
            </div>

            <button class="btn btn-primary w-100" type="submit">SIMPAN PERUBAHAN</button>
        </form>
    </div>
</div>