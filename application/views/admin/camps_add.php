<?php $this->load->view('layout/header',['title'=>'Camp Master']); ?>

<div class="container mt-4" style="max-width:600px;">

<div class="card shadow-sm">
    <div class="card-header fw-bold">
        <?= isset($camp_type) ? 'Edit Camp' : 'Add Camp' ?>
    </div>

    <div class="card-body">

        <form method="post"
              action="<?= isset($camp_type) ? site_url('camptypes/update') : site_url('camptypes/store') ?>">

            <?php if (isset($camp_type)): ?>
                <input type="hidden" name="id" value="<?= $camp_type->id ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Camp Name</label>
                <input type="text"
                       name="camp_name"
                       class="form-control"
                       value="<?= $camp_type->camp_name	 ?? '' ?>"
                       required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <?= isset($camp_type) ? 'Update' : 'Save' ?>
                </button>

                <a href="<?= site_url('camptypes/list') ?>" class="btn btn-secondary">
                    Back
                </a>
            </div>

        </form>

    </div>
</div>

</div>

<?php $this->load->view('layout/footer'); ?>
