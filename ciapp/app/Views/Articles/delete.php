<?= $this->extend("layouts/default") ?>

<?= $this->section("title") ?>Delete Articles<?= $this->endSection() ?>

<?= $this->section("content") ?>

<h1>Delete Article</h1>

<p>Are you sure?</p>

<?= form_open("articles/" . $article->id . "/delete", ['method' => 'post']) ?>

<button type="submit">Yes</button>

</form>

<?= $this->endSection() ?>
