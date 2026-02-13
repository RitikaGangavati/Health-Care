<?php $this->load->view('layout/header', ['title' => 'Employees']); ?>

<a href="<?= site_url('employees/add') ?>" class="btn btn-primary mb-3">+ Add Employee</a>

<table id="myTable" class="table table-bordered table-striped">
   <thead>
      <tr>
         <!-- <th>ID</th> -->
         <th>Name</th>
         <th>Email</th>
         <th>Department</th>
         <th>Country</th>
         <th>State</th>
         <th>City</th>
         <th>Action</th>
      </tr>
   </thead>
   <tbody>
      <?php foreach ($emps as $e): ?>
         <tr>
            <!-- <td><?= $e->id ?></td> -->
            <td><?= $e->name ?></td>
            <td><?= $e->email ?></td>
            <td><?= $e->dept_name ?></td>
            <td><?= $e->country_name ?></td>
            <td><?= $e->state_name ?></td>
            <td><?= $e->city_name ?></td>
            <td>
               <button class="btn btn-warning btn-sm editBtn" data-id="<?= $e->id ?>">Edit</button>

               <a href="<?= site_url('employees/delete/' . $e->id) ?>" class="btn btn-danger btn-sm"
                  onclick="return confirm('Delete this employee?')">Delete</a>
            </td>
         </tr>
      <?php endforeach; ?>
   </tbody>
</table>


<!-- Edit Modal -->
<div class="modal fade" id="editModal">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">

         <div class="modal-header">
            <h5>Edit Employee</h5>
            <button class="btn-close" data-bs-dismiss="modal"></button>
         </div>

         <div class="modal-body" id="editBox"></div>

      </div>
   </div>
</div>

<?php $this->load->view('layout/footer'); ?>


<script>
   $('.editBtn').click(function () {
      let id = $(this).data('id');
      $('#editModal').modal('show');

      $.get("<?= site_url('employees/getEditModal') ?>/" + id, function (res) {
         $('#editBox').html(res);
      });
   });</script>