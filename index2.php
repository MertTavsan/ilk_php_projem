

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

$sql = "SELECT * FROM product";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Ürün Listesi</h2><ul>";
    while($row = $result->fetch_assoc()) {
        echo "<li>" . $row["name"] . " - " . $row["price"] . " TL</li>";
    }
    echo "</ul>";
} else {
    echo "Hiç ürün yok.";
}

$conn->close();
?>


<?php
/*	
if (!empty($_SERVER['HTTPS']) && ('on' == $_SERVER['HTTPS'])) {
		$uri = 'https://';
	} else {
		$uri = 'http://';
	}
	$uri .= $_SERVER['HTTP_HOST'];
	header('Location: '.$uri.'/dashboard/');
	exit;

*/
?>