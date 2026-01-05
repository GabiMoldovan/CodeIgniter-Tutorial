<?= $this->extend("layouts/default") ?>


<?= $this->section("title") ?>

<title>Edit an Article</title>

<?= $this->endSection() ?>


<?= $this->section("content") ?>

<h1>Edit an Article</h1>

<?php if(session()->has('errors')): ?>

    <ul>
        <?php foreach(session('errors') as $error): ?>
            <li><?= $error ?></li>
        <?php endforeach ?>
    </ul>

<?php endif; ?>

<?= form_open("articles/update/" . $article->id) ?>

<?= $this->include("Articles/form") ?>

</form>

<?= $this->endSection() ?>
