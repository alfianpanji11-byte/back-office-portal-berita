<?php 
    $privilege_id = justInteger($lock_data->useDecrypt($_GET['req'])); 
    $result       = $data_privilege->get_data_privilege_by_id($privilege_id);
    $data_aksi    = $data_privilege->get_data_aksi_by_privilege($privilege_id);
?>

<div class="card">
    <div class="card-body">
        <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('privilege', 'update'); ?>">
        <input type="hidden" name="id_privilege" value="<?= $privilege_id; ?>">
        <div class="form-group">
            <div class="form-label">
                Privilege
            </div>
            <input type="varchar(50)" class="form-control" name="nama" value="<?= $result['data']['nama']; ?>" disabled>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <!-- Form Tambah Aksi -->
        <form id="form-add-aksi" action="../transaksi/aksi/add" method="post">
            <!-- Token CSRF/Transaction khusus Form Add -->
            <input type="hidden" name="token" class="token-add" value="<?= $lock_data->createTokenTransaction('aksi', 'insert'); ?>">
            <input type="hidden" name="privilegeID" value="<?= $privilege_id; ?>">

            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-12">
                    <div class="form-group">
                        <div class="form-label">
                            <small class="text-danger">*</small> Konten
                        </div>
                        <select name="konten" class="form-control" required>
                            <option value="" selected>Pilih Konten/Menu</option>
                            <option value="agenda">Agenda</option>
                            <option value="album">Album Foto</option>
                            <option value="artikel">Artikel</option>
                            <option value="kategori">Kategori</option>
                            <option value="pejabat">Pejabat</option>
                            <option value="publikasi">Publikasi</option>
                            <option value="pulau">Pulau</option>
                            <option value="privileges">Privileges</option>
                            <option value="log">Log Aktifitas</option>
                        </select>
                    </div>
                </div>
                <div class="col">
                    <div class="form-group mt-2">
                        <div class="form-label text-center font-weight-bold">Lihat</div>
                        <div class="form-check text-center">
                            <input class="form-check-input position-static" type="checkbox" name="lihat" value="Y">
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="form-group mt-2">
                        <div class="form-label text-center font-weight-bold">Tambah</div>
                        <div class="form-check text-center">
                            <input class="form-check-input position-static" type="checkbox" name="tambah" value="Y">
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="form-group mt-2">
                        <div class="form-label text-center font-weight-bold">Edit</div>
                        <div class="form-check text-center">
                            <input class="form-check-input position-static" type="checkbox" name="edit" value="Y">
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="form-group mt-2">
                        <div class="form-label text-center font-weight-bold">Hapus</div>
                        <div class="form-check text-center">
                            <input class="form-check-input position-static" type="checkbox" name="hapus" value="Y">
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-12">
                    <button class="btn btn-success w-100 mt-3 btn-submit-aksi" type="submit">TAMBAH</button>
                </div>
            </div>
        </form>

        <div class="form-group mt-3 p-3">
            <div class="form-label text-center font-weight-bold text-uppercase">Daftar Akses</div>
            <!-- Berikan ID #table-aksi pada tabel untuk proses reload partial -->
            <table class="table table-bordered table-striped mt-3" id="table-aksi">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Konten</th>
                        <th>Lihat</th>
                        <th>Tambah</th>
                        <th>Edit</th>
                        <th>Hapus</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($data_aksi['data'])): ?>
                    <tr>
                        <td class="text-capitalize text-center" colspan="6">Tidak ada data</td>
                    </tr>
                    <?php else: $no = 1; ?>
                        <?php foreach($data_aksi['data'] as $result_aksi): ?>
                            <tr class="text-capitalize">
                                <td><?= $no++ ?></td>
                                <td><?= $result_aksi['konten']; ?></td>
                                <td class="text-center"><?= $data_privilege->icon_checklist_transaction_action($result_aksi['lihat']); ?></td>
                                <td class="text-center"><?= $data_privilege->icon_checklist_transaction_action($result_aksi['tambah']); ?></td>
                                <td class="text-center"><?= $data_privilege->icon_checklist_transaction_action($result_aksi['edit']); ?></td>
                                <td class="text-center"><?= $data_privilege->icon_checklist_transaction_action($result_aksi['hapus']); ?></td>
                                <td>
                                    <input type="hidden" class="token-delete-aksi" data-id="<?= $lock_data->useEncrypt($result_aksi['id_aksi']); ?>" value="<?= $lock_data->createTokenTransaction('aksi', 'delete'); ?>">
                                    <button type="button" class="btn btn-danger btn-sm btn-delete-aksi" data-id="<?= $lock_data->useEncrypt($result_aksi['id_aksi']); ?>">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>        
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>