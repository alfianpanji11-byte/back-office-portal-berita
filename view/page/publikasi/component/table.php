<?php 
// Asumsi variabel objek pemanggilnya adalah $data_publikasi
$get_data = $data_publikasi->get_all_data_publikasi(); 
?>
<div class="card">
    <div class="card-body">
       <!-- Notifikasi Bootstrap -->
        <?php if(isset($_GET['req']) && $_GET['req'] == 200): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= base64_decode(isset ($_GET['msg']) ? $_GET['msg'] : ''); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php endif; ?>
    <!-- Notifikasi Bootstrap -->
        <?php if(isset($_GET['req']) && $_GET['req'] != 200): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= base64_decode(isset($_GET['msg']) ? $_GET['msg'] : ''); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php endif; ?>
        <!-- Mengubah link tujuan tambah data ke folder publikasi -->
        <a class="btn btn-success mb-2" href="publikasi/add">+ Tambah Data </a>
        
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <!-- Menyesuaikan header dengan kolom di tb_publikasi -->
                    <th>Kategori</th>
                    <th>Judul </th>
                    <th>Tahun</th>
                    <th>File</th>
                    <th>Diunduh</th>
                    <th>Tindakan</th>
                </tr>   
            </thead>

            <tbody>
                <?php if(empty($get_data['data'])){ // jika data kosong ?>
                
                <tr>
                    <!-- Colspan diubah menjadi 7 menyesuaikan jumlah kolom tabel di atas -->
                    <td class="text-capitalize text-center" colspan="7">
                        Tidak ada data
                    </td>
                </tr>

                <?php }else{ $no = 1; // jika data ada ?>

                    <?php foreach($get_data['data'] as $result): ?>
                        <!-- Class text-capitalize dihapus agar ekstensi file (misal .pdf) tidak menjadi huruf besar (.Pdf) -->
                        <tr>
                            <td><?= $no++ ?></td>
                            <!-- Menampilkan data sesuai nama kolom di database tb_publikasi -->
                            <td><?= $result['description']; ?></td>
                            <td><?= $result['nama_file']; ?></td>
                            <td><?= $result['tahun']; ?></td>
                            <td>
                                <!-- Membuat nama file bisa diklik (opsional, sesuaikan href dengan folder upload Anda) -->
                                <a href="../path-ke-folder-upload/<?= $result['file']; ?>" target="_blank">
                                    <?= $result['file']; ?>
                                </a>
                            </td>
                            <td><?= $result['downloaded']; ?> kali</td>
                            <td>
                                <!-- Menyesuaikan token, data_id, dan link update untuk publikasi -->
                                <input type="hidden" class="token" data_id="<?= $result['id_publikasi']; ?>" value="<?= $lock_data->createTokenTransaction('publikasi', 'delete'); ?>" >
                                
                                <a href="publikasi/update?req=<?= $lock_data->useEncrypt( generateRandomText(10) . $result['id_publikasi'] ); ?>" class="btn btn-primary">
                                    <i class="fa fa-pencil"></i>
                                </a>
                                
                                <button class="btn btn-danger act-delete" data-id="<?= $result['id_publikasi']; ?>">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php } ?>
            </tbody>
        </table>
    </div>
</div>