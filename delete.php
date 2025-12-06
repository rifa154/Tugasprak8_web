<?php
require_once 'Novel.php';
$novel = new Novel();

$id = $_GET['id'];
$novel->delete($id);

header("Location: index.php");
