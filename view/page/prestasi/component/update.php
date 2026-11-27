<?php 
    // Menyesuaikan penamaan variabel dan fungsi untuk prestasi
    $prestasi_id = justInteger($lock_data->useDecrypt($_GET['req'])); 
    $result       = $data_prestasi->get_data_prestasi_by_id($prestasi_id);
?>

<div class="card">
    <div class="card-body">
        <!-- WAJIB menggunakan enctype="multipart/form-data" untuk menangani file upload -->
        <form action="../transaksi/prestasi/update" method="post">
            <!-- Menyesuaikan token menjadi prestasi -->
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('prestasi', 'update'); ?>">
            
            <!-- Mengubah name id_kategori menjadi id_prestasi -->
            <input type="hidden" name="id_prestasi" value="<?= $prestasi_id; ?>">
            
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Kategori Prestasi
                </div>
                <!-- Menampilkan data pilihan kategori (catID) dari database[cite: 4] -->
                <select name="catID" class="form-control text-capitalize" required>
                    <option value="" disabled selected>-- Pilih Kategori Prestasi --</option>
                    <?php foreach($data_prestasi->get_all_data_kategori('informasi')['data'] as $kategori): ?>
                        <option value="<?= $kategori['id_kategori'] ?>" <?= ($result['data']['catID'] == $kategori['id_kategori']) ? 'selected' : ''; ?>>
                            <?= $kategori['description'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Keterangan
                </div>
                <!-- Mengambil data nama_file[cite: 4] -->
                <input type="text" class="form-control" name="ket" value="<?= $result['data']['ket']; ?>" required>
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

            <!-- Mengganti teks 'TAMBAH' menjadi 'SIMPAN PERUBAHAN' agar sesuai dengan konteks halaman update -->
            <button class="btn btn-primary w-100" type="submit">SIMPAN PERUBAHAN</button>
        </form>
    </div>
</div>