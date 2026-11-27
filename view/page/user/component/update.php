<?php 
    $user_id = justInteger($lock_data->useDecrypt($_GET['req'])); 
    $result      = $data_user->get_data_user_by_id($user_id);
    // print_r($result);
?>

<div class="card">
    <div class="card-body">
        <form action="../transaksi/user/update" method="post">
            <input type="hidden" name="token" value="<?= $lock_data->createTokenTransaction('user', 'update'); ?>">
            <input type="hidden" name="id_user" value="<?= $user_id; ?>">
            <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> 
                    Jabatan
                </div>
              <select name="catID" class="form-control text-capitalize" required>
                    <option value="" disabled selected>-- Pilih Kategori --</option>
                    <?php foreach($data_user->get_all_data_privilege('user')['data'] as $privilege): ?>
                        <option value="<?= $privilege['id_privilege'] ?>" <?= ($result['data']['privilegeID'] == $privilege['id_privilege']) ? 'selected' : ''; ?>>
                            <?= $privilege['nama'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
           <div class="form-group">
                <div class="form-label">
                    <small class="text-danger">*</small> Username
                </div>
                <input type="varchar" name="username" class="form-control" maxlength="50" placeholder="Masukkan username" value="<?= $result['data']['username']; ?>" required>
            </div>

            <div class="form-group">
                <div class="form-label">Password</div>
                <input type="varchar" name="password" class="form-control" maxlength="100" placeholder="Masukkan password baru" >
            </div>

            <button class="btn btn-success w-100" type="submit">UPDATE</button>
        </form>
    </div>
</div>