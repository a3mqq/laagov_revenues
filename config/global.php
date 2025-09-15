<?php
$jsonString = file_get_contents(base_path('public/assets/files/settings.json'));
$data = json_decode($jsonString, true);
return $data;
