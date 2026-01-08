<?= $this->extend("layouts/default") ?>

<?= $this->section('title') ?>Users<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h1>Users</h1>

<table>
    <thead>
        <tr>
            <th>email</th>
            <th>First Name</th>
            <th>Active</th>
            <th>Banned</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($users as $user): ?>
            <tr>
                <td><a href="<?= url_to("\Admin\Controllers\Users::show", $user->id) ?>"><?= esc($user->email) ?></a></td>
                <td><?= esc($user->first_name) ?></td>
                <td><?= $user->active ? 'Yes' : 'No' ?></td>
                <td><?= $user->isBanned() ? 'Yes' : 'No' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $pager->links() ?>

<?= $this->endSection() ?>