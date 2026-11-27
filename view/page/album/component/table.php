<?php 
    $get_data = $data_album->get_all_data_album();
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
        <a class="btn btn-success mb-2" href="album/add">+ Tambah Data </a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Admin</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Tanggal Post</th>
                    <th>Deskripsi</th>
                    <th>Publish</th>
                    <th>Viewed</th>
                    <th>Tindakan</th>
                </tr>       
            </thead>

            <tbody>
                <?php if(empty($get_data['data'])){ // jika data kosong ?>
                
                <tr>
                    <td class="text-capitalize text-center" colspan="10">
                        Tidak ada data
                    </td>
                </tr>

                <?php }else{ $no = 1; // jika data ada ?>

                    <?php foreach($get_data['data'] as $result): ?>
                        <tr class="text-capitalize">
                            <td><?= $no++ ?></td>
                            <td><?= $result['kategori']; ?></td>
                            <td><?= $result['user']; ?></td>
                            <td><?= $result['judul']; ?></td>
                            <td><?= $result['tanggal']; ?></td>
                            <td><?= $result['tanggal_post']; ?></td>
                            <td><?= $result['deskripsi']; ?></td>
                            <td><?= $result['publish']; ?></td>
                            <td><?= $result['viewed']; ?></td>
                            <td>

                                <input type="hidden" class="token" data_id="<?= $result['id_album']; ?>" value="<?= $lock_data->createTokenTransaction('album', 'delete'); ?>" >
                                <a href="album/preview?req=<?= $lock_data->useEncrypt(generateRandomText(10) . $result['id_album']); ?>" class="btn btn-info">
                                    <i class="fa fa-eye"></i>
                                </a>

                                <input type="hidden" class="token" data_id="<?= $result['id_album']; ?>" value="<?= $lock_data->createTokenTransaction('album', 'delete'); ?>" >
                                <a href="album/update?req=<?= $lock_data->useEncrypt(generateRandomText(10) . $result['id_album']); ?>" class="btn btn-primary">
                                    <i class="fa fa-pencil"></i>
                                </a>
                                <button class="btn btn-danger act-delete" data-id="<?= $result['id_album']; ?>">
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