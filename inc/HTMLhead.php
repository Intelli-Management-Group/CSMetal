<?php
$project_root = rtrim(str_replace('\\', '/', realpath(dirname(__DIR__))), '/');
$script_directory = rtrim(str_replace('\\', '/', realpath(dirname($_SERVER['SCRIPT_FILENAME']))), '/');
$relative_directory = trim(substr($script_directory, strlen($project_root)), '/');
$directory_depth = $relative_directory === '' ? 0 : substr_count($relative_directory, '/') + 1;
$base_prefix = str_repeat('../', $directory_depth);
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="<?= $base_prefix ?>css/style.css">
<link rel="stylesheet" href="<?= $base_prefix ?>css/responsive.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<script src="<?= $base_prefix ?>js/main.js"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
<link rel="apple-touch-icon" sizes="180x180" href="<?= $base_prefix ?>img/Generic/favicon/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="<?= $base_prefix ?>img/Generic/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="<?= $base_prefix ?>img/Generic/favicon/favicon-16x16.png">
<link rel="icon" type="image/png" sizes="32x32" href="<?= $base_prefix ?>img/Generic/favicon/android-chrome-192x192.png">
<link rel="icon" type="image/png" sizes="16x16" href="<?= $base_prefix ?>img/Generic/favicon/android-chrome-512x512.png">