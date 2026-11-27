<?php
    $data_option_pejabat = $data_agenda->get_all_data_pejabat();           
?>

<div class="card">
    <div class="card-body">
        <form action="../transaksi/agenda/add" method="post">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('agenda', 'insert'); ?>">
            
            <div class="form-group mb-3">
                <div class = "row">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="form-label">
                            <small class="text-danger">*</small> Tanggal
                        </div>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="form-label">
                            <small class="text-danger">*</small> Jam
                        </div>
                        <input type="time" name="jam" class="form-control" required>
                     </div>
                </div>
            </div>

            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Acara
                </div>
                <input type="text" name="acara" class="form-control" placeholder="Masukkan nama acara" required>
            </div>

            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Tempat
                </div>
                <input type="text" name="tempat" class="form-control" placeholder="Masukkan lokasi/tempat" required>
            </div>

            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Pelaksana / Pejabat
                </div>
                <select name="pelaksanaID" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Pelaksana --</option>
                    <?php foreach($data_option_pejabat['data'] as $pejabat): ?>
                        <option value="<?= $pejabat['id_pejabat'] ?>"><?= $pejabat['nama'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group mb-3">
                <div class="form-label">Status</div>
                <select name="status" class="form-control">
                    <option value="Y" selected>Y (Aktif)</option>
                    <option value="N">N (Non-Aktif)</option>
                </select>
            </div>

            <button class="btn btn-success w-100" type="submit">TAMBAH AGENDA</button>
        </form>
    </div>
</div>