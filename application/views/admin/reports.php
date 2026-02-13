<?php $this->load->view('layout/header',['title'=>'Analytics / Reports']); ?>

<div class="container mt-4">

<div class="card shadow-sm mb-3">
<div class="card-body">

<form method="get" class="row g-2">

<div class="col-md-2">
<input type="date" name="from_date" class="form-control" value="<?= $this->input->get('from_date') ?>">
</div>

<div class="col-md-2">
<input type="date" name="to_date" class="form-control" value="<?= $this->input->get('to_date') ?>">
</div>

<div class="col-md-2">
<select name="district_id" class="form-select">
<option value="">District</option>
<?php foreach($districts as $d): ?>
<option value="<?= $d->id ?>" <?= set_select('district_id',$d->id) ?>>
<?= $d->district_name ?>
</option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-2">
<select name="camp_type" class="form-select">
<option value="">Camp Type</option>
<?php foreach($campTypes as $ct): ?>
<option value="<?= $ct->id ?>"><?= $ct->camp_name ?></option>
<?php endforeach; ?>
</select>
</div>


<div class="col-md-2">
<input type="text" name="search" class="form-control" placeholder="UHID / Visit / Mobile">
</div>

<div class="col-md-12 text-end">
<button class="btn btn-primary btn-sm">Filter</button>
<a href="<?= site_url('reports') ?>" class="btn btn-secondary btn-sm">Reset</a>
</div>

</form>

</div>
</div>

<div class="card shadow-sm">
<div class="card-body">

<table id="myTable" class="table table-bordered table-striped">
<thead>
<tr>
<th>Visit No</th>
<th>Patient</th>
<th>Age/Gender</th>
<th>UHID</th>
<th>District</th>
<th>Camp</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php foreach($reports as $r): ?>
<tr>
<td><?= $r->visit_no ?></td>
<td><?= $r->patient_name ?></td>
<td><?= $r->age ?> / <?= ucfirst($r->gender) ?></td>
<td><?= $r->uhid ?></td>
<td><?= $r->district_name ?></td>
<td><?= $r->camp_name ?></td>
<td><?= date('d-m-Y',strtotime($r->camp_date)) ?></td>
<td><?= ucfirst($r->status) ?></td>
<td>
<a href="<?= site_url('reports/view/'.$r->id) ?>" class="btn btn-info btn-sm">View</a>
<a href="<?= site_url('reports/pdf/'.$r->id) ?>" class="btn btn-danger btn-sm">PDF</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</div>
</div>

</div>

<script>
$(document).ready(function(){
    $('#reportTable').DataTable();
});
</script>

<?php $this->load->view('layout/footer'); ?>
