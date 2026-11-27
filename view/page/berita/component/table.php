<?php 
    $get_data = $data_berita->get_all_data_berita(); 
?>
<div class="card">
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

    <div class="card-body">
        <a class="btn btn-success mb-2" href="berita/add">+ Tambah Data </a>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Redaktur</th>
                    <th>Isi</th>
                    <th>Tanggal</th>
                    <th>Tanggal Post</th>
                    <th>Jam</th>
                    <th>Img</th>
                    <th>Publish</th>
                    <th>Tindakan</th>
                </tr>       
            </thead>

            <tbody>
                <?php if(empty($get_data['data'])){ // jika data kosong ?>
                
                <tr>
                    <td class="text-capitalize text-center" colspan="12">
                        Tidak ada data
                    </td>
                </tr>

                <?php }else{ $no = 1; // jika data ada ?>

                    <?php foreach($get_data['data'] as $result): ?>
                        <tr class="text-capitalize">
                            <td><?= $no++ ?></td>
                            <td><?= $result['kategori']; ?></td>
                            <td><?= $result['judul']; ?></td>
                            <td><?= $result['nama_penulis']; ?></td>
                            <td><?= $result['nama_redaktur']; ?></td>
                            <td><?= $result['isi']; ?></td>
                            <td><?= $result['tanggal']; ?></td>
                            <td><?= $result['tanggal_post']; ?></td>
                            <td><?= $result['jam']; ?></td>
                            <td><?= $result['img']; ?></td>
                            <td><?= $result['publish']; ?></td>
                            <td>
                                <input type="hidden" class="token" data_id="<?= $result['id_berita']; ?>" value="<?= $lock_data->createTokenTransaction('berita', 'delete'); ?>" >
                                <a href="berita/update?req=<?= $lock_data->useEncrypt(generateRandomText(10) . $result['id_berita']); ?>" class="btn btn-primary">
                                    <i class="fa fa-pencil"></i>
                                </a>
                                <button class="btn btn-danger act-delete" data-id="<?= $result['id_berita']; ?>">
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