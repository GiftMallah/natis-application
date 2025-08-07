<?php
$selectedLang = $_GET['lang'] ?? 'English';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Language Selected</title>
</head>
<body>
    <h1>You selected: <?php echo htmlspecialchars($selectedLang); ?></h1>
    <p>This page can be expanded to load questions or next steps in <?php echo htmlspecialchars($selectedLang); ?>.</p>
</body>
</html>
