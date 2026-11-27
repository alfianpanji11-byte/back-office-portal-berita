<?php 
    $agenda_id = justInteger($lock_data->useDecrypt($_GET['req'])); 
    $option    = $data_agenda->get_all_data_pejabat();
    $result    = $data_agenda->get_data_agenda_by_id($agenda_id);
?>

<div class="card">
    <div class="card-body">
        <form action="../transaksi/agenda/update" method="post">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('agenda', 'update'); ?>">
            <input type="hidden" name="id_agenda" value="<?= $agenda_id; ?>">

            <div class="form-group mb-3">
                <div class="row">
                    
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="form-label">
                            <small class="text-danger">*</small> Tanggal
                        </div>
                        <input type="date" name="tanggal" class="form-control" value="<?= $result['data']['tanggal']; ?>" required>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="form-label">
                            <small class="text-danger">*</small> Jam
                        </div>
                        <input type="time" name="jam" class="form-control" value="<?= $result['data']['jam']; ?>" required>
                    </div>

                </div>
                
            </div>

            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Acara
                </div>
                <input type="text" name="acara" class="form-control" placeholder="Masukkan nama acara" value="<?= htmlspecialchars($result['data']['acara']); ?>" required>
            </div>

            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Tempat
                </div>
                <input type="text" name="tempat" class="form-control" placeholder="Masukkan lokasi/tempat" value="<?= htmlspecialchars($result['data']['tempat']); ?>" required>
            </div>

            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small> Pelaksana / Pejabat
                </div>
                <select name="pelaksanaID" class="form-control" required>
                    <?php foreach($option['data'] as $pejabat): ?>
                        <option value="<?= $pejabat['id_pejabat'] ?>" <?= ($result['data']['pelaksanaID'] == $pejabat['id_pejabat']) ? 'selected' : ''; ?>>
                            <?= $pejabat['nama']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group mb-3">
                <div class="form-label">Status</div>
                <select name="status" class="form-control">
                    <option value="Y" <?= ($result['data']['status'] == 'Y') ? 'selected' : ''; ?>>Y (Aktif)</option>
                    <option value="N" <?= ($result['data']['status'] == 'N') ? 'selected' : ''; ?>>N (Tidak Aktif)</option>
                </select>
            </div>

            <button class="btn btn-success w-100" type="submit">UPDATE AGENDA</button>
        </form>
    </div>
</div>