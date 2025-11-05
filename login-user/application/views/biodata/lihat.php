<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Biodata</title>
    <?php $this->load->view('_partials/head.php'); ?>
</head>

<body>
    <div class="main-container">
        <div class="sidebar">
            <?php $this->load->view('_partials/side_nav'); ?>
        </div>

        <div class="content">
            <h2>Daftar Biodata Pengguna</h2>
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Username</th>
                        <th>Nama</th>
                        <th>TTL</th>
                        <th>Email</th>
                        <th>Telepon</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1; // Inisialisasi nomor di sini atau dari controller
                    foreach ($all_biodata as $biodata): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?php echo $biodata->username; ?></td>
                            <td><?php echo $biodata->name; ?></td>
                            <td><?php echo $biodata->ttl; ?></td>
                            <td><?php echo $biodata->email; ?></td>
                            <td><?php echo $biodata->telepon; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php $this->load->view('partials/footer.php') ?>
        </div>
    </div>

    <?php $this->load->view('partials/js.php') ?>
    <script src="<?= base_url('sb-admin/js/demo/datatables-demo.js') ?>"></script>
    <script src="<?= base_url('sb-admin') ?>/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="<?= base_url('sb-admin') ?>/vendor/datatables/dataTables.bootstrap4.min.js"></script>

</body>

</html>