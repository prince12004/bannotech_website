
<div class="banno_profile_wrapper">

<div class="banno_body card-profile">
         <h3>UPDATE USER DATA</h3>
        <form  action="<?= base_url('admin/updateProfile') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="banno_row" >

                <div class="banno_col_12 banno_group">
                    <label>User Name </label>
                    <input type="text" name="name" id="" class="banno_input"
                        value="<?= e($admin->name) ?>" required maxlength="100">
                </div>

                <div class="banno_col_12 banno_group">
                    <label>User Email-id</label>
                    <div class="banno_input_group">
                       <input type="email" name="email" class="banno_input"
                         value="<?= e($admin->email) ?>" required maxlength="255">
                    </div>  
                </div>

                <div class="banno_col_12 banno_group" >
                    <label>Upload Image</label>
                    <input type="file" name="image" id="image" class="banno_input" accept=".jpg,.jpeg,.png,.webp,.gif">
                    <br>
                    <?php if(!empty($admin->image)): ?>
                      <img src="<?= media($admin->image) ?>" alt="Profile photo" width="180" height="180">
                    <?php endif; ?>  
                </div>
            </div>

            <button type="submit" class="banno_btn profile-btn">
                 Update Profile
            </button>

        </form>

    </div>

    <!-- Change Password -->
    <div class="banno_body card-profile">
         <h3>CHANGE PASSWORD</h3>
        <form action="<?= base_url('admin/changePassword') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="banno_row" >

                <div class="banno_col_12 banno_group">
                    <label>Enter Your Old Password</label>
                    <input type="password" name="old_password" required autocomplete="current-password" class="banno_input" placeholder="Enter your old Password">
                </div>

                <div class="banno_col_12 banno_group">
                    <label>Enter Your New Password</label>
                    <input type="password" name="new_password" required minlength="8" maxlength="72" autocomplete="new-password" class="banno_input" placeholder="Enter your New Password">     
                </div>

                <div class="banno_col_12 banno_group" >
                    <label>Enter Your Confirm New Password</label>
                    <input type="password" name="confirm_password" required minlength="8" maxlength="72" autocomplete="new-password" class="banno_input" placeholder="Enter your Confirm New Password">
                </div>

            </div>

            <button type="submit" class="banno_btn profile-btn">
                Change Password
            </button>

        </form>

    </div>

</div>