<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>
<title>Article</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

</br>

<?php if ($article->image): ?>

    <img src="<?= url_to("Article\Image::get", $article->id) ?>">

    <?= form_open("articles/" . $article->id . "/image/delete") ?>
        <button type="submit">Delete</button>
    </form>

<?php else: ?>

    <a href="<?= url_to("Article\Image::new", $article->id)?>">Edit Image</a>

<?php endif; ?>

<article>
    <h2><?= esc($article->title) ?></h2>

    <p><?= esc($article->content) ?></p>

    <?php if ($article->isOwner() || (auth()->loggedIn() && auth()->user()->can('articles.edit'))): ?>
        <a href="<?= url_to('Articles::edit', $article->id) ?>">Edit</a>
    <?php endif; ?>

    <?php if ($article->isOwner() || (auth()->loggedIn() && auth()->user()->can('articles.delete'))): ?>
        <a href="<?= url_to('Articles::confirmDelete', $article->id) ?>">Delete</a>
    <?php endif; ?>
</article>

<?= $this->endSection() ?>
