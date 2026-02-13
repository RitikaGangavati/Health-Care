<?php $this->load->view('layout/header',['title'=>'Lab Screening']); ?>

<div class="container mt-4" style="max-width:800px;">
<div class="card shadow">
<div class="card-header fw-bold">Lab Investigations</div>
<div class="card-body">

<?php if(validation_errors()): ?>
<div class="alert alert-danger">
<?= validation_errors('<div>','</div>'); ?>
</div>
<?php endif; ?>

<form method="post" action="<?= site_url('screening-lab/store') ?>">

<div class="row">
<div class="col-md-4 mb-3">
<label>Hemoglobin</label>
<input type="number" step="0.1" name="hemoglobin"
 class="form-control" placeholder="e.g. 13.5 g/dL"
 value="<?= set_value('hemoglobin',$lab->hemoglobin ?? '') ?>">
</div>

<div class="col-md-4 mb-3">
<label>Blood Sugar </label>
<input type="number" name="blood_sugar" 
 class="form-control" placeholder="e.g. 140 mg/dL"
 value="<?= set_value('blood_sugar',$lab->blood_sugar ?? '') ?>">
</div>

<div class="col-md-4 mb-3">
<label>HbA1c</label>
<input type="number" step="0.1" name="hba1c"
 class="form-control"placeholder="e.g. 5.8 %"
 value="<?= set_value('hba1c',$lab->hba1c ?? '') ?>">
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>Urine Routine</label>
<select name="urine_routine" class="form-select">
    <option value="">Select (Normal / Abnormal)</option>
<option value="Normal" <?= isset($lab)&&$lab->urine_routine=='Normal'?'selected':'' ?>>Normal</option>
<option value="Abnormal" <?= isset($lab)&&$lab->urine_routine=='Abnormal'?'selected':'' ?>>Abnormal</option>
<option value="Not Done" <?= isset($lab)&&$lab->urine_routine=='Not Done'?'selected':'' ?>>Not Done</option>
</select>

</div>

<div class="col-md-3 mb-3">
<label>WBC Count</label>
<input type="number" name="wbc_count"
 class="form-control"  placeholder="e.g. 7000 /µL"
 value="<?= set_value('wbc_count',$lab->wbc_count ?? '') ?>">
</div>

<div class="col-md-3 mb-3">
<label>Platelet Count</label>
<input type="number" step="0.1" name="platelet_count"
 class="form-control" placeholder="e.g. 2.5 lakh /µL"
 value="<?= set_value('platelet_count',$lab->platelet_count ?? '') ?>">
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>ECG</label>
<select name="ecg" class="form-select">
<option value="">Select ECG Status </option>
<option value="Normal" <?= isset($lab)&&$lab->ecg=='Normal'?'selected':'' ?>>Normal</option>
<option value="Abnormal" <?= isset($lab)&&$lab->ecg=='Abnormal'?'selected':'' ?>>Abnormal</option>
<option value="Not Done" <?= isset($lab)&&$lab->ecg=='Not Done'?'selected':'' ?>>Not Done</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label>Chest X-Ray</label>
<select name="chest_xray" class="form-select">
<option value="">Select X-Ray Status</option>
<option value="Normal" <?= isset($lab)&&$lab->chest_xray=='Normal'?'selected':'' ?>>Normal</option>
<option value="Abnormal" <?= isset($lab)&&$lab->chest_xray=='Abnormal'?'selected':'' ?>>Abnormal</option>
<option value="Not Required"<?= isset($lab)&&$lab->chest_xray=='Not Required'?'selected':'' ?>>Not Required</option>
</select>
</div>
</div>

<div class="d-flex justify-content-between">
<a href="<?= site_url('screening-general/add') ?>" class="btn btn-secondary">
Back
</a>
<button class="btn btn-success">Save & Next</button>
</div>

</form>

</div>
</div>
</div>

<?php $this->load->view('layout/footer'); ?>
