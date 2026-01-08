<?= $this->extend("layouts/default") ?>

<?= $this->section('title') ?>User permissions<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <h1>User Permissions</h1>

<?= form_open("admin/users/" . $user->id . "/permissions") ?>
    <label>
        <input type="checkbox" name="permissions[]" value="articles.edit" <?= $user->hasPermission("articles.edit") ? "checked" : "" ?>> articles.edit
    </label>

    <label>
        <input type="checkbox" name="permissions[]" value="articles.delete" <?= $user->hasPermission("articles.delete") ? "checked" : "" ?>> articles.delete
    </label>

    <button type="submit">Save</button>

    </form>
<?= $this->endSection() ?>