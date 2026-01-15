<?php
// app/helpers.php

if (!function_exists('purify')) {
    function purify($html)
    {
        $config = HTMLPurifier_Config::createDefault();
        $purifier = new HTMLPurifier($config);

        return $purifier->purify($html);
    }
}

