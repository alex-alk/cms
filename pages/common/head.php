<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="../../css/main.css" rel="stylesheet">
    <link href="../../css/spacing.css" rel="stylesheet">
    <link href="../../css/backgrounds.css" rel="stylesheet">
    <link href="../../css/typography.css" rel="stylesheet">
    <link href="../../css/flexbox&grid.css" rel="stylesheet">
    <link href="../../css/sizing.css" rel="stylesheet">
    <link href="../../css/borders.css" rel="stylesheet">
    <link href="../../css/layout.css" rel="stylesheet">
    <link href="../../css/effects.css" rel="stylesheet">
    <link href="../../css/components.css" rel="stylesheet">
    <link href="../../css/base.css" rel="stylesheet">

    <?php if (isset($scripts)): ?>
        <?php foreach ($scripts as $script): ?>
            <script src="<?= $script ?>" defer></script>
        <?php endforeach ?>
    <?php endif ?>
</head>

<body>
    <main>