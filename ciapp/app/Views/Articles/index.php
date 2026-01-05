<?= $this->extend("layouts/default") ?>


<?= $this->section("title") ?>

<title>Articles</title>

<?= $this->endSection() ?>


<?= $this->section("content") ?>

<h1>Articles</h1>

<?php foreach ($articles as $article): ?>
    <article>
        <h2><a href="<?= site_url('/articles/' . $article->id) ?>"><?= esc($article->title) ?></a></h2>
        <p><?= esc($article->content) ?></p>
    </article>

<?php endforeach; ?>

<a href="<?= url_to("articles.new") ?>">Create a new article</a>

<?= $this->endSection() ?>
