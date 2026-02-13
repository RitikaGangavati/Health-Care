<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
</head>

<body>

    <?php $this->load->view('layout/header', ['title' => 'Admin Dashboard']); ?>
<!-- <a href="<?= site_url('camp-events/add') ?>" class="btn btn-primary">
 <i class="bi bi-patch-plus"></i> Project
</a> -->

<div class="d-flex gap-2 mb-3">

    <!-- Project -->
    <a href="<?= site_url('camp-events/add') ?>" class="btn btn-primary">
        <i class="bi bi-briefcase"></i> Project
    </a>

    <!-- Analytics / Reports -->
    <a href="<?= site_url('reports') ?>" class="btn btn-outline-primary">
        <i class="bi bi-bar-chart-line"></i> Analytics
    </a>

</div>


    <?php $this->load->view('layout/footer'); ?>
</body>

</html>