<?= $this->extend("layouts/default") ?>


<?= $this->section("title") ?>

<title>Set password</title>

<?= $this->endSection() ?>


<?= $this->section("content") ?>

<h1>Set password</h1>

<?php if(session()->has('errors')): ?>

    <ul>
        <?php foreach(session('errors') as $error): ?>
            <li><?= $error ?></li>
        <?php endforeach ?>
    </ul>

<?php endif; ?>

<?= form_open("/set-password") ?>

<label for="password">Password</label>
<input type="password" id="password" name="password">

<label for="password_confirmation">Repeat Password</label>
<input type="password" id="password_confirmation" name="password_confirmation">

<button type="submit">Save</button>

</form>

<?= $this->endSection() ?>
