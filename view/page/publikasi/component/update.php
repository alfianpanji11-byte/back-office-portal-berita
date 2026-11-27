<?php 
    // Menyesuaikan penamaan variabel dan fungsi untuk publikasi
    $publikasi_id = justInteger($lock_data->useDecrypt($_GET['req'])); 
    $result       = $data_publikasi->get_data_publikasi_by_id($publikasi_id);
?>

<div class="card">
    <div class="card-body">
        <!-- WAJIB menggunakan enctype="multipart/form-data" untuk menangani file upload -->
        <form action="../transaksi/publikasi/update" method="post" enctype="multipart/form-data">
            
            <!-- Menyesuaikan token menjadi publikasi -->
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('publikasi', 'update'); ?>">
            
            <!-- Mengubah name id_kategori menjadi id_publikasi -->
            <input type="hidden" name="id_publikasi" value="<?= $publikasi_id; ?>">
            
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Kategori Publikasi
                </div>
                <!-- Menampilkan data pilihan kategori (catID) dari database[cite: 4] -->
                <select name="catID" class="form-control text-capitalize" required>
                    <option value="" disabled selected>-- Pilih Kategori --</option>
                    <?php foreach($data_publikasi->get_all_data_kategori('publikasi')['data'] as $kategori): ?>
                        <option value="<?= $kategori['id_kategori'] ?>" <?= ($result['data']['catID'] == $kategori['id_kategori']) ? 'selected' : ''; ?>>
                            <?= $kategori['description'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Nama File / Judul Publikasi
                </div>
                <!-- Mengambil data nama_file[cite: 4] -->
                <input type="text" class="form-control" name="nama_file" value="<?= $result['data']['nama_file']; ?>" required>
            </div>

            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small>
                    Tahun
                </div>
                <!-- Mengambil data tahun[cite: 4] -->
                <input type="number" class="form-control" name="tahun" value="<?= $result['data']['tahun']; ?>" required>
            </div>

            <div class="form-group">
                <div class="form-label">
                    Upload Dokumen Baru <small>(Opsional)</small>
                </div>
                <!-- Input file untuk upload baru. Tidak menggunakan 'required' agar form bisa disubmit tanpa mengganti file -->
                <input type="file" class="form-control" name="file">
                
                <!-- Menampilkan indikator file lama yang tersimpan di database[cite: 4] -->
                <small class="text-muted mt-2 d-block">
                    File saat ini: <a href="../path-ke-folder-upload/<?= $result['data']['file']; ?>" target="_blank"><?= $result['data']['file']; ?></a>
                </small>
                
                <!-- Menyisipkan nama file lama secara tersembunyi agar file tidak hilang jika user tidak mengunggah file baru -->
                <input type="hidden" name="file_lama" value="<?= $result['data']['file']; ?>">
            </div>

            <!-- Mengganti teks 'TAMBAH' menjadi 'SIMPAN PERUBAHAN' agar sesuai dengan konteks halaman update -->
            <button class="btn btn-primary w-100" type="submit">SIMPAN PERUBAHAN</button>
        </form>
    </div>
</div>