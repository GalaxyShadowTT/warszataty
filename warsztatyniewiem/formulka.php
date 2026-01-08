<pre>
<?php
var_dump($_POST)

$radio = $_POST['radioTest'];

$checkbox = $_POST['selectTest']

$db = new mysqli("localhost", "root", "", "warsztaty");

$db->close();
?>