<?php
include "config.php";

$sql = "INSERT INTO items 
(item_type, item_name, category, location, item_date, contact, email, description)
VALUES (
'$_POST[item_type]',
'$_POST[item_name]',
'$_POST[category]',
'$_POST[location]',
'$_POST[item_date]',
'$_POST[contact]',
'$_POST[email]',
'$_POST[description]'
)";

mysqli_query($conn, $sql);

header("Location: items.php");
exit;
?>