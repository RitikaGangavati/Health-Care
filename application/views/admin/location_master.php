<?php $this->load->view('layout/header', ['title' => 'Location Master']); ?>
<?php $activeTab = $this->session->flashdata('tab') ?? 'country'; ?>

<ul class="nav nav-tabs">
    <li class="nav-item">
        <a class="nav-link <?= ($activeTab == 'country') ? 'active' : '' ?>" data-bs-toggle="tab" href="#country">Country</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= ($activeTab == 'state') ? 'active' : '' ?>" data-bs-toggle="tab" href="#state">State</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= ($activeTab == 'city') ? 'active' : '' ?>" data-bs-toggle="tab" href="#city">City</a>
    </li>
</ul>

<div class="tab-content mt-3">

    <!-- ================= COUNTRY ================= -->
    <div class="tab-pane fade <?= ($activeTab == 'country') ? 'show active' : '' ?>" id="country">

        <form method="post"
            action="<?= isset($edit_country) ? site_url('locations/country/update') : site_url('locations/country/save') ?>"
            class="col-md-4">

            <?php if (isset($edit_country)): ?>
                <input type="hidden" name="id" value="<?= $edit_country->id ?>">
            <?php endif; ?>

            <input name="country_name" value="<?= isset($edit_country) ? $edit_country->country_name : '' ?>"
                class="form-control mb-2" placeholder="Country Name" required>

            <button class="btn btn-success w-100"><?= isset($edit_country) ? 'Update' : 'Save' ?> Country</button>
        </form>

        <table class="table table-bordered mt-3">
            <tr>
                <th>Country</th>
                <th>Action</th>
            </tr>
            <?php foreach ($countries as $c): ?>
                <tr>
                    <td><?= $c->country_name ?></td>
                    <td>
                        <a href="<?= site_url('locations?edit_country=' . $c->id) ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?= site_url('locations/country/delete/' . $c->id) ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- ================= STATE ================= -->
    <div class="tab-pane fade <?= ($activeTab == 'state') ? 'show active' : '' ?>" id="state">

        <form method="post"
            action="<?= isset($edit_state) ? site_url('locations/state/update') : site_url('locations/state/save') ?>"
            class="col-md-4">

            <?php if (isset($edit_state)): ?>
                <input type="hidden" name="id" value="<?= $edit_state->id ?>">
            <?php endif; ?>

            <select name="country_id" class="form-control mb-2" required>
                <option value="">Select Country</option>
                <?php foreach ($countries as $c): ?>
                    <option value="<?= $c->id ?>" <?= isset($edit_state) && $edit_state->country_id == $c->id ? 'selected' : '' ?>>
                        <?= $c->country_name ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input name="state_name" value="<?= isset($edit_state) ? $edit_state->state_name : '' ?>"
                class="form-control mb-2" placeholder="State Name" required>

            <button class="btn btn-success w-100"><?= isset($edit_state) ? 'Update' : 'Save' ?> State</button>
        </form>

        <table class="table table-bordered mt-3">
            <tr>
                <th>State</th>
                <th>Country</th>
                <th>Action</th>
            </tr>
            <?php foreach ($states as $s): ?>
                <tr>
                    <td><?= $s->state_name ?></td>
                    <td><?= $s->country_name ?></td>
                    <td>
                        <a href="<?= site_url('locations?edit_state=' . $s->id) ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?= site_url('locations/state/delete/' . $s->id) ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- ================= CITY ================= -->
    <div class="tab-pane fade <?= ($activeTab == 'city') ? 'show active' : '' ?>" id="city">

        <form method="post"
            action="<?= isset($edit_city) ? site_url('locations/city/update') : site_url('locations/city/save') ?>"
            class="col-md-4">

            <?php if (isset($edit_city)): ?>
                <input type="hidden" name="id" value="<?= $edit_city->id ?>">
            <?php endif; ?>

            <!-- Country -->
            <select name="country_id" id="city_country" class="form-control mb-2" required>
                <option value="">Select Country</option>
                <?php foreach ($countries as $c): ?>
                    <option value="<?= $c->id ?>" <?= isset($edit_city) && $edit_city->country_id == $c->id ? 'selected' : '' ?>>
                        <?= $c->country_name ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- State (AJAX) -->
            <select name="state_id" id="city_state" class="form-control mb-2" required>
                <option value="">Select State</option>
            </select>

            <!-- City -->
            <input name="city_name" value="<?= isset($edit_city) ? $edit_city->city_name : '' ?>" class="form-control mb-2"
                placeholder="City Name" required>

            <button class="btn btn-success w-100">
                <?= isset($edit_city) ? 'Update' : 'Save' ?> City
            </button>
        </form>


        <table class="table table-bordered mt-3">
            <tr>
                <th>City</th>
                <th>State</th>
                <th>Country</th>
                <th>Action</th>
            </tr>
            <?php foreach ($cities as $c): ?>
                <tr>
                    <td><?= $c->city_name ?></td>
                    <td><?= $c->state_name ?></td>
                    <td><?= $c->country_name ?></td>
                    <td>
                        <a href="<?= site_url('locations?edit_city=' . $c->id) ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?= site_url('locations/city/delete/' . $c->id) ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

</div>
<?php $this->load->view('layout/footer'); ?>
<script>
    $(function () {

        $('#city_country').change(function () {
            loadStates($(this).val());
        });

        let editCountry = "<?= isset($edit_city) ? $edit_city->country_id : '' ?>";
        let editState = "<?= isset($edit_city) ? $edit_city->state_id : '' ?>";

        if (editCountry) {
            loadStates(editCountry, editState);
        }

        function loadStates(cid, selected = '') {
            if (cid) {
                $.get("<?= site_url('locations/getStates') ?>/" + cid, function (res) {
                    $('#city_state').html(res);
                    if (selected) $('#city_state').val(selected);
                });
            } else {
                $('#city_state').html('<option value="">Select State</option>');
            }
        }
    });
</script>