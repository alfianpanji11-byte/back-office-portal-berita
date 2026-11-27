<?php 
    // Decrypt ID pulau dari URL
    $id_pulau = justInteger($lock_data->useDecrypt($_GET['req'])) ; 
    
    // Ambil data detail pulau berdasarkan ID
    $result = $data_pulau->get_data_pulau_by_id($id_pulau);
    
    // Ambil daftar kategori untuk pilihan dropdown
    $data_option_kategori = $data_pulau->get_data_kategori_by_type('pariwisata', 'pulau');
?>

<div class="card">
    <div class="card-body">
        <form action="../transaksi/pulau/update" method="post">
            
            <!-- Token Transaksi Update Pulau -->
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('pulau', 'update'); ?>">
            
            <!-- ID Primary Key Pulau -->
            <input type="hidden" name="id_pulau" value="<?= $id_pulau; ?>">
            
            <!-- Select Pulau -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small>Pulau
                </div>
                <select name="catID" class="form-control" required>
                    <option value="" disabled>-- Pilih Kategori --</option>
                    <?php if(!empty($data_option_kategori['data'])): ?>
                        <?php foreach($data_option_kategori['data'] as $kategori): ?>
                            <option value="<?= $kategori['id_kategori'] ?>"><?= $kategori['description'] ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Caption -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> Caption
                </div>
                <input type="text" class="form-control" name="caption" value="<?=  $result['data']['caption']; ?>" required>
            </div>

            <!-- Latitude -->
            <div class="form-group">
                <div class="form-label">Latitude</div>
                <input type="text" class="form-control" name="latitude" placeholder="-5.878541" value="<?= isset($result['data']['latitude']) ? $result['data']['latitude'] : ''; ?>">
            </div>

            <!-- Longitude -->
            <div class="form-group">
                <div class="form-label">Longitude</div>
                <input type="text" class="form-control" name="longitude" placeholder="106.502142" value="<?= isset($result['data']['longitude']) ? $result['data']['longitude'] : ''; ?>">
            </div>

            <button class="btn btn-primary w-100" type="submit">UPDATE</button>
        </form>
    </div>
</div>