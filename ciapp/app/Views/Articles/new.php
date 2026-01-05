<?= $this->extend("layouts/default") ?>


<?= $this->section("title") ?>

<title>Create a new Article</title>

<?= $this->endSection() ?>


<?= $this->section("content") ?>

<h1>Create a new Article</h1>

<?php if(session()->has('errors')): ?>

    <ul>
        <?php foreach(session('errors') as $error): ?>
            <li><?= $error ?></li>
        <?php endforeach ?>
    </ul>

<?php endif; ?>

<?= form_open("articles/create") ?>

<?= $this->include("Articles/form") ?>

</form>

<?= $this->endSection() ?>
