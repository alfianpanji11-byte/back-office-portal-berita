<?php 
    // 1. Mengambil ID album dari URL dan data album berdasarkan ID
    $video_id             = justInteger($lock_data->useDecrypt($_GET['req'])); 
    $result               = $data_video->get_data_video_by_id($video_id);
    
    // 2. Mengambil opsi kategori khusus tipe Album
    $data_option_kategori = $data_video->get_all_data_kategori();
    $data_option_user     = $data_video->get_all_data_user();
?>

<div class="card">
    <div class="card-body">
        <form action="../transaksi/video/update" method="post">
            
            <!-- Token Keamanan Transaksi -->
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('video', 'update'); ?>">
            
            <!-- Primary Key ID Album -->
            <input type="hidden" name="id_video" value="<?= $video_id; ?>">
            
            <!-- Kategori Album (catID) -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Kategori Video
                </div>
                <select name="catID" class="form-control text-capitalize" required>
                    <option value="" disabled>-- Pilih Kategori --</option>
                    <?php if (!empty($data_option_kategori['data'])): ?>
                        <?php foreach($data_option_kategori['data'] as $kategori): ?>
                            <?php 
                                $label = ($kategori['description'] != '-') ? $kategori['description'] : 
                                        (($kategori['content'] != '-') ? $kategori['content'] : $kategori['type']);
                            ?>
                            <option value="<?= $kategori['id_kategori']; ?>" <?= ($result['data']['catID'] == $kategori['id_kategori']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($label); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    adminID
                </div>
                <!-- Karena adminID biasanya berelasi dengan tb_user, sangat disarankan menggunakan tag <select> -->
                <select name="adminID" class="form-control text-capitalize" required>
                    <option value="" disabled selected>-- Pilih Admin --</option>
                    <!-- Contoh statis. Pada implementasinya, ambil data opsi ini dari tabel admin menggunakan looping PHP -->
                    
                    <?php foreach($data_option_user['data'] as $user): ?>
                        <option value="<?= $user['username'] ?>"><?= $user['username'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Judul Album -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Judul Video
                </div>
                <input type="text" class="form-control" name="judul" value="<?= htmlspecialchars($result['data']['judul'] ?? ''); ?>" required>
            </div>

            <!-- Tanggal Kegiatan -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Tanggal
                </div>
                <input type="date" class="form-control" name="tanggal" value="<?= $result['data']['tanggal'] ?? ''; ?>" required>
            </div>

            <!-- Deskripsi Album -->
            <div class="form-group mb-3">
                <div class="form-label">Deskripsi <small>(Opsional)</small></div>
                <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($result['data']['deskripsi'] ?? ''); ?></textarea>
            </div>

            <!-- Status Publish -->
            <div class="form-group mb-3">
                <div class="form-label">Publish</div>
                <select name="publish" class="form-control">
                    <option value="Y" <?= (($result['data']['publish'] ?? '') == 'Y') ? 'selected' : ''; ?>>Y (Publikasikan)</option>
                    <option value="N" <?= (($result['data']['publish'] ?? '') == 'N') ? 'selected' : ''; ?>>N (Draft)</option>
                </select>
            </div>

            <!-- Viewed -->
            <div class="form-group mb-3">
                <div class="form-label">Viewed</div>
                <input name="Viewed" class="form-control">
            </div>

            <button class="btn btn-primary w-100" type="submit">SIMPAN PERUBAHAN</button>
        </form>
    </div>
</div>