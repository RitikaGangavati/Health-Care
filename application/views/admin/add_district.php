<?php $this->load->view('layout/header',['title'=>'District']); ?>

<div class="row justify-content-center mt-4">
<div class="col-md-5">

<div class="card shadow">
<div class="card-header text-center fw-bold">
<?= isset($edit) ? 'Edit District' : 'Add District' ?>
</div>

<div class="card-body">

<form method="post"
 action="<?= isset($edit)
            ? site_url('districts/update')
            : site_url('districts/store') ?>">

<?php if(isset($edit)): ?>
<input type="hidden" name="id" value="<?=$edit->id?>">
<?php endif; ?>

<div class="mb-3">
<label>District Name</label>
<input type="text"
       name="district_name"
       class="form-control"
       value="<?= isset($edit) ? $edit->district_name : '' ?>"
       required>
</div>

<button class="btn btn-success w-100">
<?= isset($edit) ? 'Update District' : 'Save District' ?>
</button>

<a href="<?=site_url('districts')?>"
   class="btn btn-secondary w-100 mt-2">
Back
</a>

</form>

</div>
</div>

</div>
</div>

<?php $this->load->view('layout/footer'); ?>
