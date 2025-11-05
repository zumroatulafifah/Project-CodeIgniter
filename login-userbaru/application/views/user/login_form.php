<!DOCTYPE html>
<html lang="en">

<head>
    <title>Login Dashboard</title>
    <?php $this->load->view('_partials/head.php'); ?>
</head>

<body>
    <?php $this->load->view('_partials/side_nav.php'); ?>

    <div class="container-signin">
        <h1>Login</h1>
        <p>Masuk ke Dashboard</p>

        <?php if ($this->session->flashdata('message_login_error')): ?>
            <div class="invalid-feedback">
                <?= $this->session->flashdata('message_login_error') ?>
            </div>
        <?php endif ?>

        <form method="post" action="<?php echo base_url('Auth/proses_login') ?>">
            <label for="username">Username : </label>
            <input type="text" name="username" placeholder="Masukkan Username anda">

            <label for="password">Password : </label>
            <input type="password" name="password" placeholder="Masukkan Password anda"><br />


            <div class="button-log">
                <button type="submit" class="but-login">Login</button>
            </div>

        </form>
    </div>
    <?php $this->load->view('_partials/footer.php'); ?>
</body>

</html>