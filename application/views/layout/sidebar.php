<div class="bg-light border-end p-3" style="width:240px">

    <h6 class="text-center text-muted mb-3">MENU</h6>

    <?php $role_id = $this->session->userdata('role_id'); ?>


    <?php if ($role_id == 1): ?>

        <a href="<?= site_url('admin') ?>" class="menu-link"> Dashboard</a>

        <!-- System Users -->
        <a class="menu-link" data-bs-toggle="collapse" href="#userMenu">
            System Users ▾
        </a>
        <div class="collapse ms-3" id="userMenu">
            <a href="<?= site_url('systemusers') ?>" class="menu-link">• Users</a>
            <a href="<?= site_url('systemusers/add') ?>" class="menu-link">• Add User</a>
        </div>


        <!-- Department Parent -->
        <a class="menu-link" data-bs-toggle="collapse" href="#deptMenu">
            Departments ▾
        </a>
        <div class="collapse ms-3" id="deptMenu">
            <a href="<?= site_url('departments') ?>" class="menu-link">• Department List</a>
            <a href="<?= site_url('departments/add') ?>" class="menu-link">• Add Department</a>
        </div>


        <!-- Location Master -->
        <a class="menu-link" data-bs-toggle="collapse" href="#locationMenu">
            Location Master ▾
        </a>
        <div class="collapse ms-3" id="locationMenu">
            <a href="<?= site_url('locations') ?>" class="menu-link">• Manage Locations</a>
            <a href="<?= site_url('join/inner') ?>" class="menu-link">• JOIN Demo</a>
        </div>

        <!-- Districts -->
        <a class="menu-link" data-bs-toggle="collapse" href="#districtMenu">
            District Master ▾
        </a>
        <div class="collapse ms-3" id="districtMenu">
            <a href="<?= site_url('districts') ?>" class="menu-link">• District List</a>
            <a href="<?= site_url('districts/add') ?>" class="menu-link">• Add District </a>
        </div>

         <!-- Camps -->
        <a class="menu-link" data-bs-toggle="collapse" href="#campsMenu">
            Camps Master ▾
        </a>
        <div class="collapse ms-3" id="campsMenu">
            <a href="<?= site_url('camptypes/list') ?>" class="menu-link">• Camps </a>
            <a href="<?= site_url('camptypes/add') ?>" class="menu-link">• Add Camps </a>
        </div>

        <!-- Patients -->
        <a class="menu-link" data-bs-toggle="collapse" href="#patientsMenu">
            Patients Master ▾
        </a>
        <div class="collapse ms-3" id="patientsMenu">
            <a href="<?= site_url('patients/list') ?>" class="menu-link">• Patients List </a>
            <a href="<?= site_url('patients/add') ?>" class="menu-link">• Add Patient </a>
        </div>

    <?php endif; ?>


    <?php if ($role_id == 2): ?>
        <a href="<?= site_url('staff') ?>" class="menu-link"> Dashboard</a>

        <a class="menu-link" data-bs-toggle="collapse" href="#empMenu">
            Employees ▾
        </a>
        <div class="collapse ms-3" id="empMenu">
            <a href="<?= site_url('employees') ?>" class="menu-link">• Employee List</a>
            <a href="<?= site_url('employees/add') ?>" class="menu-link">• Add Employee</a>
            <a href="<?= site_url('employees/filter') ?>" class="menu-link">• Employee Filters</a>
        </div>

    <?php endif; ?>

    <?php if ($role_id == 3): ?>
        <a href="<?= site_url('user') ?>" class="menu-link"> Dashboard</a>
        <a href="<?= site_url('user/profile') ?>" class="menu-link"> My Profile</a>
    <?php endif; ?>

</div>

<style>
    .menu-link {
        display: block;
        padding: 10px 12px;
        margin-bottom: 6px;
        border-radius: 8px;
        color: #333;
        text-decoration: none;
        font-weight: 500;
    }

    .menu-link:hover {
        background: #06606aff;
        color: white;
    }
</style>