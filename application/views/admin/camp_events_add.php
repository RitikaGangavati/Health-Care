<?php $this->load->view('layout/header',['title'=>'Add Camp Event']); ?>

<div class="container mt-4" style="max-width:600px;">

<div class="card shadow-sm">
    <div class="card-header fw-bold">Add Camp Event</div>

    <div class="card-body">

        <?php if (validation_errors()): ?>
            <div class="alert alert-danger">
                <?= validation_errors() ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('camp-events/store') ?>">

            <div class="mb-3">
                <label class="form-label">Camp Type</label>
                <select name="camp_type_id" class="form-select">
                    <option value="">Select Camp Type</option>
                    <?php foreach ($camp_types as $ct): ?>
                        <option value="<?= $ct->id ?>"><?= $ct->camp_name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">District</label>
                <select name="district_id" class="form-select">
                    <option value="">Select District</option>
                    <?php foreach ($districts as $d): ?>
                        <option value="<?= $d->id ?>"><?= $d->district_name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Camp Date</label>
                <input type="date" name="camp_date" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Location</label>
                <input type="text" name="locations" class="form-control">
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-success">Save & Next</button>
                <a href="<?= site_url('admin') ?>" class="btn btn-secondary">Back</a>
            </div>

        </form>
    </div>
</div>

</div>

<?php $this->load->view('layout/footer'); ?>