<?php
// layout.php
$title   = $title   ?? 'Document';
$head    = $head    ?? '';   // optional extra <head> content per page
$section = $section ?? '';   // main section content (the slot)
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="./public/css/style.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <?= $head ?>
</head>

<body class="">
    <div class=" grid grid-rows-[auto_1fr_auto] h-screen">
        <?php include "./layout/header.php" ?>
        <section>
            <?= $section ?>
        </section>
        <?php include "./layout/footer.php" ?>
    </div>
</body>

</html>