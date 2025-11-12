<?php

namespace App\Vote\Configuration;

class ConfigurationSite
{
    public static function getDureeExpirationSession(): int
    {
        return 3600;
    }

    public static function getURLAbsolue() : string {
        return "http://localhost/saeS3/sae3a/web/controleurFrontal.php";
    }

    public static function getDebug() : bool {
        return true;
    }
}