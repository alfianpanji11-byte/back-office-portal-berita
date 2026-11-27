<?php 
// Mengambil data dari model pulau
$get_data = $data_pulau->get_all_data_pulau();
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

        <!-- Tombol Tambah Data Pulau -->
        <a class="btn btn-success mb-2" href="pulau/add">+ Tambah Data </a>
        
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pulau</th>
                    <th>Caption</th>
                    <th>Sejarah</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <th>Tindakan</th>
                </tr>   
            </thead>

            <tbody>
                <?php if(empty($get_data['data'])){ // Jika data kosong ?>
                
                <tr>
                    <!-- Colspan diubah menjadi 7 menyesuaikan jumlah kolom di atas -->
                    <td class="text-capitalize text-center" colspan="7">
                        Tidak ada data
                    </td>
                </tr>

                <?php } else { $no = 1; // Jika data ada ?>

                    <?php foreach($get_data['data'] as $result): ?>
                        <tr class="text-capitalize">
                            <td><?= $no++ ?></td>
                            <td><?= isset($result['kategori_description']) ? $result['kategori_description'] : null ?></td>
                            <td><?= $result['caption']; ?></td>
                            <td><?= $result['sejarah']; ?></td>
                            <td><?= $result['latitude']; ?></td>
                            <td><?= $result['longitude']; ?></td>
                            <td>
                                <!-- Token Hapus Data Pulau -->
                                <input type="hidden" class="token" data_id="<?= $result['id_pulau']; ?>" value="<?= $lock_data->createTokenTransaction('pulau', 'delete'); ?>">
                                
                                <!-- Tombol Edit -->
                                <a href="pulau/update?req=<?= $lock_data->useEncrypt( generateRandomText(10) . $result['id_pulau'] ); ?>" class="btn btn-primary">
                                    <i class="fa fa-pencil"></i>
                                </a>
                                
                                <!-- Tombol Hapus -->
                                <button class="btn btn-danger act-delete" data-id="<?= $result['id_pulau']; ?>">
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