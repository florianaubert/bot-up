<?php
/** @var string $messageErreur */
if (empty($messageErreur)) {
    $messageErreur = "Problème avec la question";
}
echo "<p class='notification is-danger'> $messageErreur </p>";
?>