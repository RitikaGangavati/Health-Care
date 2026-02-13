<!DOCTYPE html>
<html>

<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
</head>

<body>

    <?php $this->load->view('layout/header', ['title' => 'User Dashboard']); ?>

    <div class="container mt-4">
        <div class="alert alert-success">Welcome User 😊</div>
    </div>


    <?php $this->load->view('layout/footer'); ?>
</body>

</html>