<?php $this->load->view('layout/header', ['title' => 'General Screening']); ?>

<div class="container mt-4" style="max-width:750px;">
    <div class="card shadow-sm">
        <div class="card-header fw-bold">General Checkup</div>

        <div class="card-body">

            <?php if (validation_errors()): ?>
                <div class="alert alert-danger">
                    <?= validation_errors('<div>', '</div>'); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('screening-general/store') ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Height (cm)</label>
                        <input type="number" name="height_cm" id="height_cm" class="form-control" placeholder="Eg: 165"
                            value="<?= set_value('height_cm', $general->height_cm ?? '') ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Weight (kg)</label>
                        <input type="number" name="weight_kg" id="weight_kg" class="form-control" placeholder="Eg: 60"
                            value="<?= set_value('weight_kg', $general->weight_kg ?? '') ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>BMI</label>
                        <input type="text" name="bmi" id="bmi" class="form-control" placeholder="Auto calculated"
                            value="<?= $general->bmi ?? '' ?>" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Blood Pressure</label>
                        <input type="text" name="bp" class="form-control" placeholder="Eg: 120/80"
                            value="<?= set_value('bp', $general->bp ?? '') ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Pulse</label>
                        <input type="number" name="pulse" class="form-control" placeholder="Eg: 72"
                            value="<?= set_value('pulse', $general->pulse ?? '') ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>SpO₂ (%)</label>
                        <input type="number" name="oxygen_saturation" class="form-control" placeholder="Eg: 98"
                            value="<?= set_value('oxygen_saturation', $general->oxygen_saturation ?? '') ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Temperature (°C)</label>
                        <input type="number" step="0.1" name="temperature" class="form-control" placeholder="Eg: 36.8"
                            value="<?= set_value('temperature', $general->temperature ?? '') ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button class="btn btn-success">
                        Save & Next
                    </button>
                    <a href="<?= site_url('patients/edit_by_visit') ?>" class="btn btn-secondary">
                        Back
                    </a>

                </div>

            </form>

        </div>
    </div>
</div>

<?php $this->load->view('layout/footer'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const heightInput = document.getElementById('height_cm');
    const weightInput = document.getElementById('weight_kg');
    const bmiInput    = document.getElementById('bmi');

    function calculateBMI() {
        const height = parseFloat(heightInput.value);
        const weight = parseFloat(weightInput.value);

        if (height > 0 && weight > 0) {
            const heightInMeters = height / 100;
            const bmi = weight / (heightInMeters * heightInMeters);
            bmiInput.value = bmi.toFixed(2);
        } else {
            bmiInput.value = '';
        }
    }

    heightInput.addEventListener('input', calculateBMI);
    weightInput.addEventListener('input', calculateBMI);

});
</script>
