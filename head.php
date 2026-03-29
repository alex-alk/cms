<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="styles.css" rel="stylesheet">
    <link href="spacing.css" rel="stylesheet">
    <link href="backgrounds.css" rel="stylesheet">
    <link href="typography.css" rel="stylesheet">
    <link href="flexbox&grid.css" rel="stylesheet">
    <link href="sizing.css" rel="stylesheet">
    <link href="borders.css" rel="stylesheet">
    <link href="layout.css" rel="stylesheet">
    <link href="effects.css" rel="stylesheet">
    <link href="components.css" rel="stylesheet">
    <link href="base.css" rel="stylesheet">

    <?php if (isset($scripts)): ?>
        <?php foreach ($scripts as $script): ?>
            <script src="<?= $script ?>" defer></script>
        <?php endforeach ?>
    <?php endif ?>
</head>

<body>
    <main>