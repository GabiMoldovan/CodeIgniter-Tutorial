<?= $this->extend("layouts/default") ?>


<?= $this->section("title") ?>

<title>Article</title>

<?= $this->endSection() ?>


<?= $this->section("content") ?>

    <article>
        <h2><?= esc($article->title) ?></h2>
        <p><?= esc($article->content) ?></p>
        <a href="<?= url_to("Articles::edit", $article->id) ?>">Edit</a>
        <a href="<?= url_to("Articles::delete", $article->id) ?>">Delete</a>
    </article>

<?= $this->endSection() ?>
