<?php 
    $get_data = $data_agenda->get_all_data_agenda(); 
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
        <a class="btn btn-success mb-2" href="agenda/add">+ Tambah Data </a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Acara</th>
                    <th>Tempat</th>
                    <th>Pelaksana</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                </tr>       
            </thead>

            <tbody>
                <?php if(empty($get_data['data'])){ // jika data kosong ?>
                
                <tr>
                    <td class="text-capitalize text-center" colspan="8">
                        Tidak ada data
                    </td>
                </tr>

                <?php }else{ $no = 1; // jika data ada ?>

                    <?php foreach($get_data['data'] as $result): ?>
                        <tr class="text-capitalize">
                            <td><?= $no++?></td>
                            <td><?= $result['tanggal']; ?></td>
                            <td><?= $result['jam']; ?></td>
                            <td><?= $result['acara']; ?></td>
                            <td><?= $result['tempat']; ?></td>
                            <td><?= $result['nama_pejabat']; ?></td>
                            <td><?= $result['status']; ?></td>
                            <td>
                                <input type="hidden" class="token" data_id="<?= $result['id_agenda']; ?>" value="<?= $lock_data->createTokenTransaction('agenda', 'delete'); ?>" >
                                <a href="agenda/update?req=<?= $lock_data->useEncrypt(generateRandomText(10) . $result['id_agenda']); ?>" class="btn btn-primary">
                                    <i class="fa fa-pencil"></i>
                                </a>
                                <button class="btn btn-danger act-delete" data-id="<?= $result['id_agenda']; ?>">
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