<?php 
    $get_data = $data_privilege->get_all_data_privilege(); 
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
    
        <a class="btn btn-success mb-2" href="privilege/add">+ Tambah Data </a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Tindakan</th>
                </tr>   
            </thead>

            <tbody>
                <?php if(empty($get_data['data'])){ // jika data kosong ?>
                
                <tr>
                    <td class="text-capitalize text-center" colspan="6">
                        Tidak ada data
                    </td>
                </tr>

                <?php }else{ $no = 1; // jika data ada ?>

                    <?php foreach($get_data['data'] as $result): ?>
                        <tr class="text-capitalize">
                            <td><?= $no++ ?></td>
                            <td><?= $result['nama']; ?></td>
                            <td>
                                <input type="hidden" class="token" data_id="<?= $result['id_privilege']; ?>" value="<?= $lock_data->createTokenTransaction('privilege', 'delete'); ?>" >
                                <a href="privilege/preview?req=<?= $lock_data->useEncrypt(generateRandomText(10) . $result['id_privilege']); ?>" class="btn btn-info">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <a href="privilege/update?req=<?= $lock_data->useEncrypt(generateRandomText(10) . $result['id_privilege']); ?>" class="btn btn-primary">
                                    <i class="fa fa-pencil"></i>
                                </a>
                              <button class="btn btn-danger act-delete" data-id="<?= $result['id_privilege']; ?>">  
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