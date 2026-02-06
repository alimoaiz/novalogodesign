<?php
session_start();
session_destroy();
header("Location: approval_tool.php");
exit;
?>
