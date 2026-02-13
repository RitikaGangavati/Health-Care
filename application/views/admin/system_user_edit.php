<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<link rel="stylesheet" href="<?=base_url('assets/css/bootstrap.min.css')?>">
</head>
<body class="bg-light">

<?php $this->load->view('layout/header',['title'=>'Edit User']); ?>

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-5">

<div class="card shadow">
<div class="card-header  text-white text-center"style="background-color: #76c8d1ff;">Edit User</div>
<div class="card-body">

<form method="post" action="<?=site_url('systemusers/update')?>">

<input type="hidden" name="id" value="<?=$user->id?>">

<div class="mb-3">
<input type="text" name="name" value="<?=$user->name?>" class="form-control" required>
</div>

<div class="mb-3">
<input type="email" name="email" value="<?=$user->email?>" class="form-control" required>
</div>

<div class="mb-3">
<select name="role_id" class="form-control">
<?php foreach($roles as $r): ?>
<option value="<?=$r->id?>" <?=$user->role_id==$r->id?'selected':''?>>
<?=$r->role_name?>
</option>
<?php endforeach; ?>
</select>


</div>

<button class="btn  w-100" style="background-color: #76d1a1ff;">Update</button>
<a href="<?=site_url('systemusers')?>" class="btn btn-secondary w-100 mt-2">Back</a>

</form>
</div>
</div>

</div>
</div>
</div>

<?php $this->load->view('layout/footer'); ?>
</body>
</html>
