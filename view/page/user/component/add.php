<?php
    $data_option_privilege = $data_user->get_all_data_privilege();
?>

<div class="card">
    <div class="card-body">
        <form action="../transaksi/user/add" method="post">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('user', 'insert'); ?>">
           
            <div class="form-group mb-3">
                <div class="form-label">
                    <small class="text-danger">*</small>Privilege
                </div>
                <select name="privilegeID" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Privilege --</option>
                    <?php foreach($data_option_privilege['data'] as $privilege): ?>
                        <option value="<?= $privilege['id_privilege'] ?>"><?= $privilege['nama'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    username
                </div>
                <input type="varchar(20)" name="username" class="form-control">
            </div>

            <div class="form-group">
                <div class="form-label">Password <small class="text-danger">*</small> </div>
                <input type="varchar(40)" name="password" class="form-control">
            </div>

            <button class="btn btn-success w-100" type="submit">TAMBAH</button>
        </form>
    </div>
</div>