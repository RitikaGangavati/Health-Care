<?php $this->load->view('layout/header',['title'=>'Camp Events']); ?>

<div class="container mt-4">

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">Camp Events</span>
        <a href="<?= site_url('camp-events/add') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-patch-plus"></i> Add Camp
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Camp Type</th>
                    <th>District</th>
                    <th>Camp Date</th>
                    <th>Location</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($camp_events as $c): ?>
                <tr>
                    <td><?= $c->id ?></td>
                    <td><?= $c->camp_name ?></td>
                    <td><?= $c->district_name ?></td>
                    <td><?= date('d-m-Y', strtotime($c->camp_date)) ?></td>
                    <td><?= $c->locations ?></td>
                    <td>
                        <span class="badge <?= $c->status ? 'bg-success' : 'bg-danger' ?>">
                            <?= $c->status ? 'Active' : 'Inactive' ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</div>

<?php $this->load->view('layout/footer'); ?>