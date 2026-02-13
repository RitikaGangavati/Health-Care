<?php $this->load->view('layout/header', ['title' => 'Camp List']); ?>

<div class="container mt-4" style="max-width:900px;">
<?php if ($msg = $this->session->flashdata('success')): ?>
  <div class="alert alert-success alert-dismissible fade show">
    <?= $msg ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
    <div class="card shadow-sm">
    

        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold">Camps List</span>
            <a href="<?= site_url('camptypes/add') ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-patch-plus"></i> Add Camp
            </a>
        </div>

        <div class="card-body">
            <table id="myTable" class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width:80px;">ID</th>
                        <th>Camps Name</th>
                        <th style="width:120px;">Status</th>
                        <th style="width:200px;" class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($camp_types as $ct): ?>
                        <tr>
                            <td><?= $ct->id ?></td>
                            <td><?= $ct->camp_name ?></td>
                            <td>
                                <?php if ($ct->status == 1): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= site_url('camptypes/edit/' . $ct->id) ?>" class="btn btn-warning btn-sm me-1"
                                    title="Edit" aria-label="Edit">
                                    <i class="bi bi-pen"></i>
                                </a>

                                <a href="<?= site_url('camptypes/delete/' . $ct->id) ?>" class="btn btn-danger btn-sm"
                                    title="Delete" aria-label="Delete" onclick="return confirm('Delete this camp type?')">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
        </div>
    </div>

</div>

<?php $this->load->view('layout/footer'); ?>