<?php

require_once 'index.php';

$profile = get_profile_data()[0] ?? [];
$socials = get_social_data();
$projects = get_projects_data();

require 'home.php';