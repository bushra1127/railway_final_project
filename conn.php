
<?php
$conn = new mysqli("sql307.infinityfree.com", "if0_41678313", "bushra112005", "if0_41678313_railway");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function connect()
{
    $conn = new mysqli("sql307.infinityfree.com", "if0_41678313", "bushra112005", "if0_41678313_railway");
    if (!$conn) die("Database is being upgrade!");
    return $conn;
}

if ($conn->connect_error) {
    die("Connection failed: ". $conn->connect_error);
    
}


$conn = connect();
if (!$conn) die("Under Construction!");

?>




