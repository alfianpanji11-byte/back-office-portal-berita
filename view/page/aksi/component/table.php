<?php 
// Asumsi variabel objek pemanggilnya adalah $data_aksi
$get_data = $data_aksi->get_all_data_aksi(); 
?>
<div class="card">
    <div class="card-body">
        <!-- Mengubah link tujuan tambah data ke folder aksi -->
        <a class="btn btn-success mb-2" href="aksi/add">+ Tambah Data </a>
        
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <!-- Menyesuaikan header dengan kolom di tb_aksi -->
                    <th>PrivilegeID</th>
                    <th>Konten</th>
                    <th>Lihat</th>
                    <th>Tambah</th>
                    <th>Edit</th>
                    <th>Hapus</th>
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
                            <!-- Menampilkan data sesuai nama kolom di database tb_aksi -->
                            <td><?= $result['privilegeID']; ?></td>
                            <td><?= $result['konten']; ?></td>
                            <td><?= $result['lihat']; ?></td>
                            <td><?= $result['tambah']; ?></td>
                            <td><?= $result['edit']; ?></td>
                            <td><?= $result['hapus']; ?></td>
                            
                            <td>
                                <!-- Menyesuaikan token, data_id, dan link update untuk publikasi -->
                                <input type="hidden" class="token" data_id="<?= $result['id_aksi']; ?>" value="<?= $lock_data->createTokenTransaction('aksi', 'delete'); ?>" >
                                
                                <a href="aksi/update?req=<?= $lock_data->useEncrypt( generateRandomText(10) . $result['id_aksi'] ); ?>" class="btn btn-primary">
                                    <i class="fa fa-pencil"></i>
                                </a>
                                
                                <button class="btn btn-danger act-delete" data-id="<?= $result['id_aksi']; ?>">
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