<?php 
    // 1. Mengambil ID berita dari URL dan data berita berdasarkan ID
    $berita_id            = justInteger($lock_data->useDecrypt($_GET['req'])); 
    $result               = $data_berita->get_data_berita_by_id($berita_id);
    
    // 2. Mengambil opsi kategori khusus tipe Berita
    $data_option_kategori = $data_berita->get_all_data_kategori('artikel');
    $data_option_user     = $data_berita->get_all_data_user();
?>

<div class="card">
    <div class="card-body">
        <form action="../transaksi/berita/update" method="post" enctype="multipart/form-data">
            
            <!-- Token Keamanan Transaksi -->
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('berita', 'update'); ?>">
            
            <!-- Primary Key ID Berita -->
            <input type="hidden" name="id_berita" value="<?= $berita_id; ?>">
            
            <!-- Kategori Berita (catID) -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Kategori Berita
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
                    Penulis
                </div>
                <!-- Karena penulisID biasanya berelasi dengan tb_user, sangat disarankan menggunakan tag <select> -->
                <select name="penulisID" class="form-control text-capitalize" required>
                    <option value="" disabled>-- Pilih Penulis --</option>
                    <?php foreach($data_option_user['data'] as $user): ?>
                        <!-- Ubah $user['username'] menjadi ID user, contoh: $user['id_user'] atau $user['id'] -->
                        <option value="<?= $user['id_user']; ?>" <?= (($result['data']['penulisID'] ?? '') == $user['id_user']) ? 'selected' : ''; ?>>
                            <?= $user['username']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Redaktur
                </div>
                <!-- Karena redakturID biasanya berelasi dengan tb_user, sangat disarankan menggunakan tag <select> -->
               <select name="redakturID" class="form-control text-capitalize" required>
                    <option value="" disabled>-- Pilih Redaktur --</option>
                    <?php foreach($data_option_user['data'] as $user): ?>
                        <!-- Ubah $user['username'] menjadi ID user, contoh: $user['id_user'] atau $user['id'] -->
                        <option value="<?= $user['id_user']; ?>" <?= (($result['data']['redakturID'] ?? '') == $user['id_user']) ? 'selected' : ''; ?>>
                            <?= $user['username']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>

            <!-- Judul -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Judul Berita
                </div>
                <input type="text" class="form-control" name="judul" value="<?= htmlspecialchars($result['data']['judul'] ?? ''); ?>" required>
            </div>

            <!-- isi -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Isi Berita
                </div>
                <textarea name="isi" class="form-control" rows="4" required><?= htmlspecialchars($result['data']['isi'] ?? ''); ?></textarea>
            </div>

            <!-- Tanggal -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Tanggal
                </div>
                <input type="date" class="form-control" name="tanggal" value="<?= $result['data']['tanggal'] ?? ''; ?>" required>
            </div>


            <!-- Tanggal Post -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Tanggal Post
                </div>
                <input type="date" class="form-control" name="tanggal_post" value="<?= $result['data']['tanggal_post'] ?? ''; ?>" required>
            </div>


            <!-- jam -->
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Jam
                </div>
                <input type="time" class="form-control" name="jam" value="<?= $result['data']['jam'] ?? ''; ?>" required>
            </div>


            <!-- Foto / Gambar (img) -->
            <div class="form-group">
                <div class="form-label">Upload Foto Berita</div>
                <input type="file" name="img" class="form-control" accept="image/*">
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
                <input name="viewed" class="form-control" value="<?= htmlspecialchars($result['data']['viewed'] ?? ''); ?>">
            </div>

            <button class="btn btn-primary w-100" type="submit">SIMPAN PERUBAHAN</button>
        </form>
    </div>
</div>