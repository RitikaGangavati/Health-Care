<!DOCTYPE html>
<html>

<head>
    <title>Staff Dashboard</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
</head>

<body>

    <?php $this->load->view('layout/header', ['title' => 'Staff Dashboard']); ?>

    <div class="container mt-4">
        <div class="alert alert-info">Welcome Staff 👩‍💼</div>
    </div>


    <?php $this->load->view('layout/footer'); ?>
</body>

</html>