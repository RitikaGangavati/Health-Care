<?php $this->load->view('layout/header', ['title' => 'Patients Master']); ?>

<div class="container mt-4" style="max-width:1100px;">

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold">Patients List</span>
            <a href="<?= site_url('patients/add') ?>" class="btn btn-primary btn-sm">
             <i class="bi bi-patch-plus"></i> Add Patient
            </a>
        </div>

        <div class="card-body">
            <table id="myTable" class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>UHID</th>
                        <th>Patient Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Mobile</th>
                        <th>District</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($patients as $p): ?>
                        <tr>
                            <td><?= $p->id ?></td>
                            <td><?= $p->uhid ?></td>
                            <td><?= $p->patient_name ?></td>
                            <td><?= $p->age ?></td>
                            <td><?= ucfirst($p->gender) ?></td>
                            <td><?= $p->mobile ?></td>
                            <td><?= $p->district_name ?? '-' ?></td>

                            <td>
                                <?php if ($p->status == 1): ?>
                                    <a href="<?= site_url('patients/toggle_status/' . $p->id) ?>"
                                        class="badge bg-success text-decoration-none"
                                        onclick="return confirm('Deactivate this patient?')">
                                        Active
                                    </a>
                                <?php else: ?>
                                    <a href="<?= site_url('patients/toggle_status/' . $p->id) ?>"
                                        class="badge bg-danger text-decoration-none"
                                        onclick="return confirm('Activate this patient?')">
                                        Inactive
                                    </a>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= site_url('patients/edit/' . $p->id) ?>" class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                <a href="<?= site_url('patients/delete/' . $p->id) ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this patient?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php $this->load->view('layout/footer'); ?>