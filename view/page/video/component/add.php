<?php
    $data_option_kategori = $data_video->get_all_data_kategori('informasi');     
    $data_option_user = $data_video->get_all_data_user();
?>

<div class="card">
    <div class="card-body">
        <!-- WAJIB menambahkan enctype="multipart/form-data" karena ada input tipe file -->
        <form action="../transaksi/video/add" method="post" enctype="multipart/form-data">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('video', 'insert'); ?>">
            
            <!-- Input untuk kolom catID -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Kategori Video
                </div>
                <!-- Karena catID biasanya berelasi dengan tb_kategori, sangat disarankan menggunakan tag <select> -->
                <select name="catID" class="form-control text-capitalize" required>
                    <option value="" disabled selected>-- Pilih Kategori --</option>
                    <!-- Contoh statis. Pada implementasinya, ambil data opsi ini dari tabel kategori menggunakan looping PHP -->
                    
                    <?php foreach($data_option_kategori['data'] as $kategori): ?>
                        <option value="<?= $kategori['id_kategori'] ?>"><?= $kategori['description'] ?></option>
                    <?php endforeach; ?>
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
                        <option value="<?= $user['id_user'] ?>"><?= $user['username'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            
            <!-- Input untuk kolom nama_file -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Judul Video
                </div>
                <input type="text" name="judul" class="form-control" maxlength="50" required>
            </div>

            <!-- Input untuk kolom tanggal -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small>
                    Tanggal
                </div>
                <!-- Menggunakan tipe number agar mempermudah input tanggal-->
                <input type="date" name="tanggal" class="form-control" placeholder="Contoh: 2023-12-31" required>
            </div>

            <!-- Deskripsi -->
            <div class="form-group mb-3">
                <div class="form-label">Deskripsi <small>(Opsional)</small></div>
                <textarea name="deskripsi" class="form-control" rows="4" placeholder="Masukkan deskripsi album"></textarea>
            </div>

            <!-- YoutubeID -->
            <div class="form-group mb-3">
                <div class="form-label">YoutubeID <small>(Opsional)</small></div>
                <textarea name="youtubeID" class="form-control" rows="4" placeholder="Masukkan youtubeID"></textarea>
            </div>

            <!-- Publish -->
            <div class="form-group mb-3">
                <div class="form-label">Publish</div>
                <select name="publish" class="form-control">
                    <option value="Y">Y (Publikasikan)</option>
                    <option value="N" selected>N (Draft)</option>
                </select>
            </div>

            <!-- Viewed -->
            <div class="form-group mb-3">
                <div class="form-label">Viewed <small>(Opsional)</small></div>
                <textarea name="viewed" class="form-control" rows="4" placeholder="Masukkan jumlah tampilan album"></textarea>
            </div>

            <button class="btn btn-success w-100" type="submit">TAMBAH</button>
        </form>

    </div>
</div>
