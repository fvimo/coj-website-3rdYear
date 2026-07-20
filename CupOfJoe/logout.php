<?php
session_start();
session_unset();
session_destroy();
header("Location: index.php"); // or toc.php if you want
exit();
?>