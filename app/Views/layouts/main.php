
<!DOCTYPE html>
<html>
<head>
    <title><?= esc($pageTitle ?? 'TechNews') ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
</head>
<body>

    <table width="100%">
        <tr>
            <td><h1>TECHNEWS</h1></td>
            <td><a href="<?= base_url('subscribe') ?>">SUBSCRIBE</a></td>
            <td><a href="<?= base_url('login') ?>">LOGIN</a></td>
            <td><a href="#">eBooks</a></td>
            <td><a href="<?= base_url('search') ?>">SEARCH</a></td>
        </tr>
        <tr>
            <td colspan="5">
                SCI-TECH / SCIENCE / TECHNOLOGY / HEALTH / GADGETS
            </td>
        </tr>
    </table>

    <hr>

    <?= $this->renderSection('content') ?>

    <hr>

    <table width="100%">
        <tr>
            <td><a href="<?= base_url('/') ?>">HOME</a></td>
            <td><a href="<?= base_url('post') ?>">POST</a></td>
            <td><a href="<?= base_url('search') ?>">EXPLORE</a></td>
            <td><a href="<?= base_url('subscribe') ?>">SUBSCRIBE</a></td>
        </tr>
    </table>

    <p>Copyright 2026 TECHNEWS. All rights reserved.</p>

</body>
</html>
