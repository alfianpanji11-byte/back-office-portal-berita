<?php
    $data_option_kategori = $data_berita->get_all_data_kategori('artikel');     
    $data_option_user = $data_berita->get_all_data_user();      
?>
<div class="card">
    <div class="card-body">
        <!-- WAJIB menambahkan enctype="multipart/form-data" untuk unggah foto (img) -->
        <form action="../transaksi/berita/add" method="post" enctype="multipart/form-data">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('berita', 'insert'); ?>">
            
           <!-- Input untuk kolom catID -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Kategori Berita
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

            <!--  penulisID -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> Penulis
                </div>
                <select name="penulisID" class="form-control text-capitalize" required>
                    <option value="" disabled selected>-- Pilih Penulis --</option>
                    <?php foreach($data_option_user['data'] as $user): ?>
                        <option value="<?= $user['id_user'] ?>"><?= $user['username'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!--redakturID -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> Redaktur
                </div>
                <select name="redakturID" class="form-control text-capitalize" required>
                    <option value="" disabled selected>-- Pilih Redaktur --</option>
                    <?php foreach($data_option_user['data'] as $user): ?>
                        <option value="<?= $user['id_user'] ?>"><?= $user['username'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Judul -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> Judul Berita
                </div>
                <input type="text" name="judul" class="form-control" maxlength="100" placeholder="Masukkan judul berita" required>
            </div>

            <!-- isi -->
            <div class="form-group">
                <div class="form-label">Isi Berita</div>
                <textarea name="isi" class="form-control" rows="5" placeholder="Masukkan isi berita"></textarea>
            </div>

            <!-- Tanggal -->
            <div class="form-group">
                <div class="form-label">Tanggal</div>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <!-- tanggal_post -->
            <div class="form-group">
                <div class="form-label">Tanggal Post</div>
                <input type="date" name="tanggal_post" class="form-control" required>
            </div>

            <!-- jam -->
            <div class="form-group">
                <div class="form-label">Jam</div>
                <input type="time" name="jam" class="form-control" required>
            </div>

            <!-- Foto / Gambar (img) -->
            <div class="form-group">
                <div class="form-label">Upload Foto Berita</div>
                <input type="file" name="img" class="form-control" accept="image/*" required>
            </div>

            <!-- publish -->
            <div class="form-group">
                <div class="form-label">Publish</div>
                <select name="publish" class="form-control">
                    <option value="Y" selected>Publish (Y)</option>
                    <option value="N">Draft (N)</option>
                </select>
            </div>

            <button class="btn btn-success w-100" type="submit">TAMBAH BERITA</button>
        </form>

    </div>
</div>