<?php
$url = "http://localhost/005/getdatamhs.php";
$client = curl_init($url);
curl_setopt($client, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($client);
$result = json_decode($response, true);

foreach ($result as $r) {
    echo "<p>";
    echo "<strong>Data Mahasiswa</strong><br>";
    echo "NIM: " . $r['nim'] . "<br>";
    echo "Nama: " . $r['nama'] . "<br>";
    echo "Jenis Kelamin: " . $r['jkel'] . "<br>";
    echo "Alamat: " . $r['alamat'] . "<br>";
    echo "Tanggal Lahir: " . $r['tgllhr'] . "<br>";
    echo "<hr>";
    echo "</p>";
}
?>