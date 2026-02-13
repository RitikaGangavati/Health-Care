<!DOCTYPE html>
<html>

<head>
   <title>Admin Dashboard</title>
   <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
</head>

<body>

   <?php $this->load->view('layout/header', ['title' => 'System User List']); ?>

   <div class="container mt-4">

      <a href="<?= site_url('systemusers/add') ?>" class="btn btn-primary mb-3"><i class="bi bi-patch-plus"></i> Add User</a>

      <table id="myTable" class="table table-bordered table-striped">
         <thead>
            <tr class="table-secondary">
               <th>ID</th>
               <th>Name</th>
               <th>Email</th>
               <th>Role</th>
               <th>Actions</th>
            </tr>
         </thead>

         <tbody>
            <?php foreach ($users as $u): ?>
               <tr id="row_<?= $u->id ?>">
                  <td><?= $u->id ?></td>
                  <td><?= $u->name ?></td>
                  <td><?= $u->email ?></td>
                  <td><?= $u->role_name ?></td>
                  <td>
                     <button class="btn btn-outline-success btn-sm editUserBtn" data-id="<?= $u->id ?>">
                        Edit
                     </button>
                     <a href="<?= site_url('systemusers/delete/' . $u->id) ?>"
                        class="btn btn-outline-danger btn-sm">Delete</a>
                  </td>
               </tr>
            <?php endforeach; ?>
         </tbody>
      </table>

   </div>


   <div class="modal fade" id="userEditModal">
      <div class="modal-dialog">
         <div class="modal-content">

            <div class="modal-header bg-info text-white">
               <h5>Edit User</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
               <!-- AJAX will load here -->
            </div>

         </div>
      </div>
   </div>

   <?php $this->load->view('layout/footer'); ?>

   <!-- Jquery -->
   <script>
      $('.editUserBtn').click(function () {
         let id = $(this).data('id');

         $.get("<?= site_url('systemusers/getEditModal') ?>/" + id, function (html) {
            $('#userEditModal .modal-body').html(html);
            $('#userEditModal').modal('show');
         });
      });

      // submit modal form
      $(document).on('submit', '#updateUserForm', function (e) {
         e.preventDefault();
         $.post("<?= site_url('systemusers/update') ?>", $(this).serialize(), function () {
            location.reload();
         });
      });
   </script>

</body>
</html>