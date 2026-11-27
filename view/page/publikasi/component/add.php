<?php
    $data_option_kategori = $data_publikasi->get_all_data_kategori('publikasi');           
?>
<div class="card">
    <div class="card-body">
        <!-- WAJIB menambahkan enctype="multipart/form-data" karena ada input tipe file -->
        <form action="../transaksi/publikasi/add" method="post" enctype="multipart/form-data">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('publikasi', 'insert'); ?>">
            
            <!-- Input untuk kolom catID -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Kategori Publikasi 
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

            <!-- Input untuk kolom nama_file -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Nama File / Judul Publikasi
                </div>
                <input type="text" name="nama_file" class="form-control" maxlength="50" required>
            </div>

            <!-- Input untuk kolom tahun -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small>
                    Tahun
                </div>
                <!-- Menggunakan tipe number agar mempermudah input tahun -->
                <input type="number" min="2000" max="<?php echo date('Y'); ?>" name="tahun" class="form-control" placeholder="Contoh: 2026" required>
            </div>

            <!-- Input untuk kolom file -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small>
                    Upload Dokumen
                </div>
                <div class="custom-file mb-3">
                    <input type="file" class="custom-file-input" name='file' id="validatedCustomFile" required>
                    <label class="custom-file-label" for="validatedCustomFile">Choose file...</label>
                    <div class="invalid-feedback">Example invalid custom file feedback</div>
                </div>
            </div>

             

            <button class="btn btn-success w-100" type="submit">TAMBAH</button>
        </form>

    </div>
</div>
