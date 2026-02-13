<?php $this->load->view('layout/header',['title'=>'District Master']); ?>

<div class="container mt-4" style="max-width:900px;">

<div class="card shadow-sm">
<div class="card-header d-flex justify-content-between align-items-center">
<span class="fw-bold">District List</span>
<a href="<?=site_url('districts/add')?>" class="btn btn-primary btn-sm"><i class="bi bi-patch-plus"></i> Add District</a>
</div>

<div class="card-body">
<table id="myTable" class="table table-bordered table-striped align-middle">
<thead class="table-light">
<tr>
<th style="width:80px;">ID</th>
<th>District Name</th>
<th style="width:180px;" class="text-center">Action</th>
</tr>
</thead>

<tbody>
<?php foreach($districts as $d): ?>
<tr>
<td><?=$d->id?></td>
<td><?=$d->district_name?></td>
<td class="text-center">
<a href="<?=site_url('districts/edit/'.$d->id)?>" class="btn btn-warning btn-sm me-1">Edit</a>
<a href="<?=site_url('districts/delete/'.$d->id)?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Delete this district?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>

</div>

<?php $this->load->view('layout/footer'); ?>
