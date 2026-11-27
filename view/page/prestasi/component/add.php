<?php
    $data_option_kategori = $data_prestasi->get_all_data_kategori('informasi');           
?>
<div class="card">
    <div class="card-body">
        <!-- WAJIB menambahkan enctype="multipart/form-data" karena ada input tipe file -->
        <form action="../transaksi/prestasi/add" method="post">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('prestasi', 'insert'); ?>">
            
            <!-- Input untuk kolom catID -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Kategori Prestasi
                </div>
                <!-- Karena catID biasanya berelasi dengan tb_kategori, sangat disarankan menggunakan tag <select> -->
                <select name="catID" class="form-control text-capitalize" required>
                    <option value="" disabled selected>-- Pilih Kategori Pretasi --</option>
                    <!-- Contoh statis. Pada implementasinya, ambil data opsi ini dari tabel kategori menggunakan looping PHP -->
                    
                    <?php foreach($data_option_kategori['data'] as $kategori): ?>
                        <option value="<?= $kategori['id_kategori'] ?>"><?= $kategori['description'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Input untuk kolom Keterangan -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                   Keterangan
                </div>
                <input type="text" name="ket" class="form-control" maxlength="50" required>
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
            <button class="btn btn-success w-100" type="submit">TAMBAH</button>
        </form>
    </div>
</div>
