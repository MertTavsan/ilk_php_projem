<?php
// Veritabanı dosyasına bağlan
$db = new SQLite3('app.db');

// Tablo oluştur
$db->exec('CREATE TABLE IF NOT EXISTS Products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    price REAL
)');

// Veri ekle
$db->exec("INSERT INTO Products (name, price) VALUES ('Laptop', 1200.50)");
$db->exec("INSERT INTO Products (name, price) VALUES ('Mouse', 25.75)");

// Verileri çek ve ekrana yazdır
$result = $db->query('SELECT * FROM Products');

while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    echo "ID: {$row['id']} | Name: {$row['name']} | Price: {$row['price']}\n";
}
?>
