<?php $this->load->view('layout/header', ['title' => 'Employee']); ?>

<div class="row justify-content-center">
  <div class="col-md-5">

    <div class="card shadow">
      <div class="card-header text-center">
        <?= isset($edit) ? 'Edit Employee' : 'Add Employee' ?>
      </div>

      <div class="card-body">

        <form method="post" action="<?= isset($edit) ? site_url('employees/update') : site_url('employees/store') ?>">

          <?php if (isset($edit)): ?>
            <input type="hidden" name="id" value="<?= $edit->id ?>">
          <?php endif; ?>

          <div class="mb-3">
            <label>Name</label>
            <input name="name" value="<?= isset($edit) ? $edit->name : '' ?>" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input name="email" value="<?= isset($edit) ? $edit->email : '' ?>" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Department</label>
            <select name="dept_id" class="form-control" required>
              <option value="">Select Department</option>
              <?php foreach ($depts as $d): ?>
                <option value="<?= $d->id ?>" <?= isset($edit) && $edit->dept_id == $d->id ? 'selected' : '' ?>>
                  <?= $d->dept_name ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label>Country</label>
            <select name="country_id" id="country" class="form-control" required>
              <option value="">Select Country</option>
              <?php foreach ($countries as $c): ?>
                <option value="<?= $c->id ?>"><?= $c->country_name ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label>State</label>
            <select name="state_id" id="state" class="form-control" required>
              <option value="">Select State</option>
            </select>
          </div>

          <div class="mb-3">
            <label>City</label>
            <select name="city_id" id="city" class="form-control" required>
              <option value="">Select City</option>
            </select>
          </div>

          <button class="btn btn-success w-100">
            <?= isset($edit) ? 'Update Employee' : 'Save Employee' ?>
          </button>

        </form>

      </div>
    </div>
  </div>
</div>

<?php $this->load->view('layout/footer'); ?>

<script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
<script>
  $(function () {

    $('#country').change(function () {
      let cid = $(this).val();
      if (cid) {
        $.get("<?= site_url('employees/getStates') ?>/" + cid, function (res) {
          $('#state').html(res);
          $('#city').html('<option value="">Select City</option>');
        });
      }
    });

    $('#state').change(function () {
      let sid = $(this).val();
      if (sid) {
        $.get("<?= site_url('employees/getCities') ?>/" + sid, function (res) {
          $('#city').html(res);
        });
      }
    });

  });
</script>