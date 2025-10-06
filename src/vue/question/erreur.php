<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Liste des Questions</title>
</head>
<body>
<?php
/**
 * @var string $message
 */
if (empty($message)) {
    $message = "Problème avec la question";
}
echo "<p> $message </p>";
?>
</body>
</html>
