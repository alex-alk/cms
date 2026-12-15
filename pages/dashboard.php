<?php $layout_title = 'Panou principal'; ?>
<?php /*$scripts = ['script.js'];*/ ?>
<?php require 'common/layout-begin.php'; ?>

<h1>Dashboard</h1>

<p>Bine ai venit <?= htmlspecialchars($email) ?></p>

<a href="?route=logout">Logout</a>

<?php require 'common/layout-end.php'; ?>