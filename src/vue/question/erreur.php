<?php
/** @var string $message */
if (empty($message)) {
    $message = "Problème avec la question";
}
echo "<p class='notification is-danger'> $message </p>";
?>