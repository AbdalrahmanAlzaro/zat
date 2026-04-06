<?php
session_start();
session_destroy();
header('Location: /zat/auth/login.php');
exit();
