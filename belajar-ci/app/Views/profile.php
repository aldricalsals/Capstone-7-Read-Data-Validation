<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="pagetitle">
    <h1>Profile</h1>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Profile Information</h5>

        <table class="table">
            <tr>
                <td><strong class="text-primary">Username</strong></td>
                <td><?= session()->get('username'); ?></td>
            </tr>

            <tr>
                <td><strong class="text-primary">Role</strong></td>
                <td>
                    <span class="badge bg-danger">
                        <?= session()->get('role'); ?>
                    </span>
                </td>
            </tr>

            <tr>
                <td><strong class="text-primary">Email</strong></td>
                <td class="text-primary"><?= session()->get('email'); ?></td>
            </tr>
            
            <tr>
                <td><strong class="text-primary">Login Time</strong></td>
                <td><?= session()->get('login_time'); ?></td>
            </tr>

            <tr>
                <td><strong class="text-primary">Status</strong></td>
                <td>
                    <span class="badge bg-success">Sudah Login</span>
                </td>
            </tr>
        </table>

    </div>
</div>

<?= $this->endSection() ?>