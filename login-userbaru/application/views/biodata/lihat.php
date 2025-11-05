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
            <?php $this->load->view('_partials/side_nav.php'); ?>
        </div>

        <!-- <div class="float-right">
            <?php if ($this->session->login['role'] == 'admin') : ?>
            <a href="<?= base_url('biodata') ?>" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Tambah</a>
        <?php endif ?>
        </div> -->

        <div class="float-right">
            <a href="<?= base_url('Auth/login') ?>" class="btn btn-primary btn-sm">&nbsp;&nbsp;Logout</a>

        </div>
        <div class="content">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('success') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('error') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <h2>Biodata Pengguna</h2>
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Username</th>
                        <th>Nama</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1 </td>
                        <td><?php echo $biodata['username'] ?></td>
                        <td><?php echo $biodata['nama'] ?></td>
                        <td><?php echo $biodata['tmplahir'] ?></td>
                        <td><?php echo $biodata['tgllahir'] ?></td>
                        <!-- <td><?= $biodata->tmplahir . ', ' . $biodata->tgllahir; ?></td> -->
                        <td>
                            <a href="<?= base_url('biodata/ubah/' . $biodata['username']) ?>" class="btn btn-success btn-sm"><i class="fa fa-pen"></i></a>
                            <a onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')" href="<?= base_url('biodata/hapus/' . $biodata['username']) ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
            <?php $this->load->view('_partials/footer.php'); ?>
        </div>
    </div>

    <!-- <?php $this->load->view('partials/js.php') ?>
    <script src="<?= base_url('sb-admin/js/demo/datatables-demo.js') ?>"></script>
    <script src="<?= base_url('sb-admin') ?>/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="<?= base_url('sb-admin') ?>/vendor/datatables/dataTables.bootstrap4.min.js"></script> -->

</body>

</html>