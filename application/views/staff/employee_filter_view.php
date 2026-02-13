<?php $this->load->view('layout/header', ['title' => 'Employee Filters']); ?>

<div class="card shadow mb-3 mx-auto" style="max-width:900px;">
  <div class="card-header text-center">
    Employee Filters
  </div>

  <div class="card-body">

    <form method="post" action="<?= site_url('employees/filter') ?>">

      <div class="row">

        <div class="col-md-3 mb-3">
          <label>Department</label>
          <select name="dept_id" class="form-control">
            <option value="">All</option>
            <?php foreach ($departments as $d): ?>
              <option value="<?= $d->id ?>"><?= $d->dept_name ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-3 mb-3">
          <label>Country</label>
          <select name="country_id" id="country" class="form-control">
            <option value="">All</option>
            <?php foreach ($countries as $c): ?>
              <option value="<?= $c->id ?>"><?= $c->country_name ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-3 mb-3">
          <label>State</label>
          <select name="state_id" id="state" class="form-control">
            <option value="">All</option>
          </select>
        </div>

        <div class="col-md-3 mb-3">
          <label>City</label>
          <select name="city_id" id="city" class="form-control">
            <option value="">All</option>
          </select>
        </div>

        <div class="col-md-6 mb-3">
          <label>Status</label>
          <select name="status" class="form-control">
            <option value="">All</option>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>

        <div class="col-md-6">
          <button class="btn btn-primary w-100">Apply Filters</button>
        </div>

      </div>
    </form>

  </div>
</div>

<!-- RESULT TABLE BELOW -->
<div class="card shadow">
  <div class="card-header text-center">
    Employee List
  </div>
  <div class="card-body p-0">

    <table id="myTable" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Department</th>
          <th>Country</th>
          <th>State</th>
          <th>City</th>
          <th>Status</th>
        </tr>
      </thead>

      <tbody>
        <?php if (!empty($employees)):
          foreach ($employees as $e): ?>
            <tr>
              <td><?= $e->name ?></td>
              <td><?= $e->email ?></td>
              <td><?= $e->dept_name ?></td>
              <td><?= $e->country_name ?></td>
              <td><?= $e->state_name ?></td>
              <td><?= $e->city_name ?></td>
              <td>
                <span class="badge bg-<?= $e->status == 1 ? 'success' : 'danger' ?>">
                  <?= $e->status == 1 ? 'Active' : 'Inactive' ?>
                </span>
              </td>
            </tr>
          <?php endforeach; else: ?>
          <tr>
            <td colspan="7" class="text-center">No Records Found</td>
          </tr>
        <?php endif; ?>

      </tbody>
    </table>

  </div>
</div>

<?php $this->load->view('layout/footer'); ?>

<script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
<script>
  $(function () {

    $('#country').change(function () {
      $('#state').html('<option value="">Loading...</option>');
      $.get("<?= site_url('employees/getStates') ?>/" + $(this).val(), function (res) {
        $('#state').html(res);
        $('#city').html('<option value="">All</option>');
      });
    });

    $('#state').change(function () {
      $('#city').html('<option value="">Loading...</option>');
      $.get("<?= site_url('employees/getCities') ?>/" + $(this).val(), function (res) {
        $('#city').html(res);
      });
    });

  });
</script>