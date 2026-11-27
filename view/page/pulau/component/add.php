<?php
    $data_option_kategori = $data_pulau->get_data_kategori_by_type('pariwisata', 'pulau');
?>
<div class="card">
    <div class="card-body">
        <form action="../transaksi/pulau/add" method="post">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('pulau', 'insert'); ?>">
            
            <!-- Select Kategori -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small>Pulau 
                </div>
                <select name="catID" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Kategori --</option>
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
               <textarea rows="5" name="caption" class="form-control" required></textarea>
            </div>
        <!-- Sejarah -->
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> Sejarah 
                </div>
               <textarea rows="5" name="sejarah" class="form-control" required></textarea>
            </div>
            
            <!-- Latitude -->
            <div class="form-group">
                <div class="form-label">Latitude</div>
                <input type="text" name="latitude" class="form-control" placeholder="-5.878541">
            </div>

            <!-- Longitude -->
            <div class="form-group">
                <div class="form-label">Longitude</div>
                <input type="text" name="longitude" class="form-control" placeholder="106.502142">
            </div>

            <button class="btn btn-success w-100" type="submit">TAMBAH</button>
        </form>
    </div>
</div>