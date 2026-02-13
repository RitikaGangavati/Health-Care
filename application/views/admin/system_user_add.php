<!DOCTYPE html>
<html>

<head>
    <title>Add User</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
</head>

<body class="bg-light">
    <?php $this->load->view('layout/header', ['title' => 'Add User']); ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="card shadow">
                    <div class="card-header  text-black text-center" style="background-color: #76c8d1ff;">Add User</div>
                    <div class="card-body">

                        <form method="post" action="<?= site_url('systemusers/save_user') ?>">

                            <div class="mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Name" required>
                            </div>

                            <div class="mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Email" required>
                            </div>

                            <div class="mb-3">
                                <input type="password" name="password" class="form-control" placeholder="Password"
                                    required>
                            </div>

                            <div class="mb-3">
                                <select name="role_id" class="form-control">
                                    <?php foreach ($roles as $r): ?>
                                        <option value="<?= $r->id ?>"><?= $r->role_name ?></option>
                                    <?php endforeach; ?>
                                </select>

                            </div>

                            <button class="btn  text-black w-100" style="background-color: #76d1a1ff;">Save</button>
                            <a href="<?= site_url('systemusers') ?>" class="btn  w-100 mt-2"
                                style="background-color: #90937aff;">Back</a>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php $this->load->view('layout/footer'); ?>
</body>

</html>