<?php

/*
 * You can place your custom package configuration in here.
 */
return [
    "media" => [
        "middleware" => ['web'],
        // adds the prefix to the start of the url
        "prefix" => "",
        "filesystem_disk_name" => "cms",
        "fetch_url"  => env("MEDIA_FETCH_URL"),
        "users_unique"  => env("MEDIA_USERS_UNIQUE", false)
    ],
    "log" => [
        "middleware" => ['web'],
        // adds the prefix to the start of the url
        "prefix" => "",
    ],
];
