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
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <?= $head ?>

</head>

<body class="">

    <div class=" grid grid-rows-[1fr_auto] h-screen">
        <section>
            <?= $section ?>
        </section>
        <?php include "./layout/footer.php" ?>
    </div>
</body>

</html>