<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= $this->renderSection("title") ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">

</head>
<body>

<nav>
    <a href="<?= url_to("/") ?>">Home</a>

    <?php if (auth()->loggedIn()): ?>

        <a href="<?= url_to("articles") ?>">Articles</a>
        <a href="<?= url_to("massageAppointments") ?>">Massage Appointments</a>

        <?php if(auth()->user()->inGroup("admin")):?>

            <a href="<?= url_to("admin/users") ?>">Users</a>

        <?php endif;?>

        <a href="<?= url_to("logout") ?>">Log out</a>

        <br/>
        Hello <?= esc(auth()->user()->first_name) ?>

    <?php else: ?>

        <a href="<?= url_to("login") ?>">Log out</a>

    <?php endif; ?>
</nav>

<?php if(session()->has('message')): ?>
<p><?= session("message") ?></p>
<?php endif; ?>

<?php if(session()->has('error')): ?>

<p><?= session("error") ?></p>

<?php endif; ?>

<?= $this->renderSection('content') ?>


<!-- JS (CDN, sigur că există) -->
<script src="https://cdn.jsdelivr.net/npm/moment@2.30.1/min/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

</body>
</html>