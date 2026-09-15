<?php
require "../dologin.php";
require "../assets/php/config.php";
session_destroy();
header("LOCATION: index.php?loggedOut");