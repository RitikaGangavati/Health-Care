<?php $this->load->view('layout/header',['title'=>'Patient Report']); ?>

<div class="container mt-4" style="max-width:1000px;">

<div class="card shadow">
<div class="card-header fw-bold text-center">
    Patient Health Report
</div>

<div class="card-body">

<!-- ================= PATIENT DETAILS ================= -->
<h6 class="fw-bold text-primary mb-3">Patient Details</h6>
<div class="row mb-3">
    <div class="col-md-4"><b>UHID:</b> <?= $report->uhid ?></div>
    <div class="col-md-4"><b>Name:</b> <?= $report->patient_name ?></div>
    <div class="col-md-4"><b>Age / Gender:</b> <?= $report->age ?> / <?= ucfirst($report->gender) ?></div>
    <div class="col-md-4"><b>Mobile:</b> <?= $report->mobile ?></div>
    <div class="col-md-4"><b>District:</b> <?= $report->district_name ?></div>
</div>

<hr>

<!-- ================= CAMP DETAILS ================= -->
<h6 class="fw-bold text-primary mb-3">Camp Details</h6>
<div class="row mb-3">
    <div class="col-md-4"><b>Camp Name:</b> <?= $report->camp_name ?></div>
    <div class="col-md-4"><b>Camp Date:</b> <?= date('d-m-Y',strtotime($report->camp_date)) ?></div>
    <div class="col-md-4"><b>Location:</b> <?= $report->locations ?></div>
</div>

<hr>

<!-- ================= GENERAL SCREENING ================= -->
<h6 class="fw-bold text-primary mb-3">General Screening</h6>
<div class="row mb-3">
    <div class="col-md-3"><b>Height:</b> <?= $report->height_cm ?> cm</div>
    <div class="col-md-3"><b>Weight:</b> <?= $report->weight_kg ?> kg</div>
    <div class="col-md-3"><b>BMI:</b> <?= $report->bmi ?></div>
    <div class="col-md-3"><b>BP:</b> <?= $report->bp ?></div>

    <div class="col-md-3"><b>Pulse:</b> <?= $report->pulse ?></div>
    <div class="col-md-3"><b>SpO₂:</b> <?= $report->oxygen_saturation ?>%</div>
    <div class="col-md-3"><b>Temperature:</b> <?= $report->temperature ?> °C</div>
</div>

<hr>

<!-- ================= LAB SCREENING ================= -->
<h6 class="fw-bold text-primary mb-3">Lab Investigations</h6>
<div class="row mb-4">
    <div class="col-md-3"><b>Hemoglobin:</b> <?= $report->hemoglobin ?></div>
    <div class="col-md-3"><b>Blood Sugar:</b> <?= $report->blood_sugar ?></div>
    <div class="col-md-3"><b>HbA1c:</b> <?= $report->hba1c ?></div>
    <div class="col-md-3"><b>Urine:</b> <?= $report->urine_routine ?></div>

    <div class="col-md-3"><b>WBC:</b> <?= $report->wbc_count ?></div>
    <div class="col-md-3"><b>Platelet:</b> <?= $report->platelet_count ?></div>
    <div class="col-md-3"><b>ECG:</b> <?= $report->ecg ?></div>
    <div class="col-md-3"><b>Chest X-Ray:</b> <?= $report->chest_xray ?></div>
</div>

<!-- ================= ACTION BUTTONS ================= -->
<div class="text-end">
    <a href="<?= site_url('reports') ?>" class="btn btn-secondary">
        Back
    </a>
    <a href="<?= site_url('reports/pdf/'.$report->visit_no) ?>" class="btn btn-danger">
        Download PDF
    </a>
</div>

</div>
</div>
</div>

<?php $this->load->view('layout/footer'); ?>
