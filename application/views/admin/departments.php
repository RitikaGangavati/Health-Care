<?php $this->load->view('layout/header', ['title' => 'Departments']); ?>

<div class="row">



   <div class="col-md-8">
      <table id="myTable" class="table table-bordered table-striped">
         <thead>
            <tr class="table-secondary">
               <th>Name</th>
               <th>Action</th>
            </tr>
         </thead>

         <tbody>
            <?php foreach ($depts as $d): ?>
               <tr>
                  <td><?= $d->dept_name ?></td>
                  <td>
                     <a href="<?= site_url('departments/edit/' . $d->id) ?>" class="btn btn-warning btn-sm">Edit</a>
                     <a href="<?= site_url('departments/delete/' . $d->id) ?>" class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete?')">Delete</a>
                  </td>
               </tr>
            <?php endforeach; ?>
         </tbody>
      </table>
   </div>

</div>

<?php $this->load->view('layout/footer'); ?>