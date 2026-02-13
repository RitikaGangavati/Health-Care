<?php $this->load->view('layout/header', ['title' => 'JOIN Demo']); ?>

<div class="mb-3">
    <a href="<?= site_url('join/inner') ?>" class="btn btn-outline-secondary">Inner Join</a>
    <a href="<?= site_url('join/left') ?>" class="btn btn-outline-secondary">Left Join</a>
    <a href="<?= site_url('join/no_states') ?>" class="btn btn-outline-secondary"> No State</a>
    <a href="<?= site_url('join/stateCount') ?>" class="btn btn-outline-secondary">State Count</a>
    <a href="<?= site_url('join/cityCount') ?>" class="btn btn-outline-secondary">City Count</a>
    <a href="<?= site_url('join/filterCity') ?>" class="btn btn-outline-secondary">Filter City</a>
</div>



<table id="myTable" class="table table-bordered table-striped">

    <thead>
        <tr>
            <?php if ($mode == 'cities'): ?>
                <th>City</th>
                <th>State</th>
                <th>Country</th>
            <?php elseif ($mode == 'countries'): ?>
                <th>Country Without State</th>
            <?php elseif ($mode == 'stateCount'): ?>
                <th>Country</th>
                <th>Total States</th>
            <?php elseif ($mode == 'cityCount'): ?>
                <th>State</th>
                <th>Total Cities</th>
            <?php elseif ($mode == 'filterCity'): ?>
                <th>City</th>
            <?php endif; ?>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>

                <?php if ($mode == 'cities'): ?>
                    <td><?= $r->city_name ?></td>
                    <td><?= $r->state_name ?></td>
                    <td><?= $r->country_name ?></td>

                <?php elseif ($mode == 'countries'): ?>
                    <td><?= $r->country_name ?></td>

                <?php elseif ($mode == 'stateCount'): ?>
                    <td><?= $r->country_name ?></td>
                    <td><?= $r->total_state ?></td>

                <?php elseif ($mode == 'cityCount'): ?>
                    <td><?= $r->state_name ?></td>
                    <td><?= $r->total_city ?></td>

                <?php elseif ($mode == 'filterCity'): ?>
                    <td><?= $r->city_name ?></td>

                <?php endif; ?>

            </tr>
        <?php endforeach; ?>
    </tbody>

</table>



<?php $this->load->view('layout/footer'); ?>