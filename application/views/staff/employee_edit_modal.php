<form id="updateEmpForm">

   <input type="hidden" name="id" value="<?= $edit->id ?>">

   <input name="name" value="<?= $edit->name ?>" class="form-control mb-2">
   <input name="email" value="<?= $edit->email ?>" class="form-control mb-2">

   <select name="dept_id" class="form-control mb-2">
      <?php foreach ($depts as $d): ?>
         <option value="<?= $d->id ?>" <?= $edit->dept_id == $d->id ? 'selected' : '' ?>><?= $d->dept_name ?></option>
      <?php endforeach; ?>
   </select>

   <select name="country_id" id="edit_country" class="form-control mb-2">
      <?php foreach ($countries as $c): ?>
         <option value="<?= $c->id ?>" <?= $edit->country_id == $c->id ? 'selected' : '' ?>><?= $c->country_name ?></option>
      <?php endforeach; ?>
   </select>

   <select name="state_id" id="edit_state" class="form-control mb-2"></select>
   <select name="city_id" id="edit_city" class="form-control mb-2"></select>

   <button class="btn btn-success w-100">Update</button>
</form>

<script>
   $(function () {

      $('#edit_country').change(function () {
         let cid = $(this).val();
         if (cid) {
            $.get("<?= site_url('employees/getStates') ?>/" + cid, function (res) {
               $('#edit_state').html(res);
               $('#edit_city').html('<option value="">Select City</option>');
            });
         }
      });

      $('#edit_state').change(function () {
         let sid = $(this).val();
         if (sid) {
            $.get("<?= site_url('employees/getCities') ?>/" + sid, function (res) {
               $('#edit_city').html(res);
            });
         }
      });

      let editCountry = "<?= $edit->country_id ?>";
      let editState = "<?= $edit->state_id ?>";
      let editCity = "<?= $edit->city_id ?>";

      if (editCountry) {
         $.get("<?= site_url('employees/getStates') ?>/" + editCountry, function (res) {
            $('#edit_state').html(res).val(editState);
            $.get("<?= site_url('employees/getCities') ?>/" + editState, function (res2) {
               $('#edit_city').html(res2).val(editCity);
            });
         });
      }

   });
   $('#updateEmpForm').submit(function (e) {
      e.preventDefault();
      $.post("<?= site_url('employees/update') ?>", $(this).serialize(), function () {
         location.reload(); // later we will replace with row update
      });
   });
</script>