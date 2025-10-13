<?php
/** @var string $message */
if (empty($message)) {
    $message = "Problème avec la proposition";
}
echo "<p class='notification is-danger'> $message </p>";
?>