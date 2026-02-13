<?php $this->load->view('layout/header', ['title' => 'Departments']); ?>

<div class="row justify-content-center">
       <div class="col-md-4">
              <div class="card shadow">
                     <div class="card-header text-center">
                            <?= isset($edit) ? 'Edit Department' : 'Add Department' ?>
                     </div>
                     <div class="card-body">
                            <form method="post"
                                   action="<?= isset($edit) ? site_url('departments/update') : site_url('departments/store') ?>">
                                   <?php if (isset($edit)): ?>
                                          <input type="hidden" name="id" value="<?= $edit->id ?>">
                                   <?php endif; ?>
                                   <input name="dept_name" value="<?= isset($edit) ? $edit->dept_name : '' ?>"
                                          class="form-control mb-3" placeholder="Department Name" required>
                                   <button class="btn btn-success w-100">
                                          <?= isset($edit) ? 'Update' : 'Save' ?>
                                   </button>
                            </form>
                     </div>
              </div>
       </div>
</div>


<?php $this->load->view('layout/footer'); ?>