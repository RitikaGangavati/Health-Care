<?php $this->load->view('layout/header', ['title' => 'Patient Master']); ?>
<?php $old = $this->session->flashdata('old'); ?>

<div class="container mt-4" style="max-width:700px;">

    <div class="card shadow-sm">
        <div class="card-header fw-bold">
            <?= isset($patient) ? 'Edit Patient Details' : 'Patient Registration' ?>
        </div>

        <div class="card-body">

            <!-- Validation Errors -->
            <?php if ($this->session->flashdata('errors')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('errors') ?>
                </div>
            <?php endif; ?>

            <form method="post"
                  action="<?= isset($patient) ? site_url('patients/update') : site_url('patients/store') ?>">

                <?php if (isset($patient)): ?>
                    <input type="hidden" name="id" value="<?= $patient->id ?>">
                <?php endif; ?>

                <!-- UHID (Edit only) -->
                <?php if (isset($patient)): ?>
                    <div class="mb-3">
                        <label class="form-label">UHID</label>
                        <input type="text" class="form-control" value="<?= $patient->uhid ?>" readonly>
                    </div>
                <?php endif; ?>

                <!-- Patient Name -->
                <div class="mb-3">
                    <label class="form-label">Patient Name</label>
                    <input type="text" name="patient_name" class="form-control"
                           value="<?= $old['patient_name'] ?? ($patient->patient_name ?? '') ?>">
                </div>

                <div class="row">
                    <!-- Age -->
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Age</label>
                        <input type="number" name="age" class="form-control"
                               value="<?= $old['age'] ?? ($patient->age ?? '') ?>">
                    </div>

                    <!-- Gender -->
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="">Select</option>
                            <option value="male"
                                <?= (isset($old['gender']) && $old['gender']=='male') || (isset($patient) && $patient->gender=='male') ? 'selected' : '' ?>>
                                Male
                            </option>
                            <option value="female"
                                <?= (isset($old['gender']) && $old['gender']=='female') || (isset($patient) && $patient->gender=='female') ? 'selected' : '' ?>>
                                Female
                            </option>
                            <option value="other"
                                <?= (isset($old['gender']) && $old['gender']=='other') || (isset($patient) && $patient->gender=='other') ? 'selected' : '' ?>>
                                Other
                            </option>
                        </select>
                    </div>

                    <!-- Mobile -->
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Mobile</label>
                        <input type="text" name="mobile" class="form-control"
                               value="<?= $old['mobile'] ?? ($patient->mobile ?? '') ?>">
                    </div>
                </div>

                <!-- District -->
                <div class="mb-3">
                    <label class="form-label">District</label>
                    <select name="district_id" class="form-select">
                        <option value="">Select District</option>
                        <?php foreach ($districts as $d): ?>
                            <option value="<?= $d->id ?>"
                                <?= (isset($old['district_id']) && $old['district_id']==$d->id) || (isset($patient) && $patient->district_id==$d->id) ? 'selected' : '' ?>>
                                <?= $d->district_name ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <?= isset($patient) ? 'Update & Next' : 'Save & Next' ?>
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<?php $this->load->view('layout/footer'); ?>