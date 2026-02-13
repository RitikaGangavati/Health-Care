<form id="updateUserForm">

   <input type="hidden" name="id" value="<?= $user->id ?>">

   <input name="name" value="<?= $user->name ?>" class="form-control mb-2">
   <input name="email" value="<?= $user->email ?>" class="form-control mb-2">

   <select name="role_id" class="form-control mb-2">
      <?php foreach ($roles as $r): ?>
         <option value="<?= $r->id ?>" <?= $user->role_id == $r->id ? 'selected' : '' ?>>
            <?= $r->role_name ?>
         </option>
      <?php endforeach; ?>
   </select>

   <button class="btn btn-success w-100">Update</button>
</form>