<?php
$nim = isset($_GET['nim']) ? $_GET['nim'] : '';
$url = "http://localhost/005/postest/getdatamhs_nim.php?nim=" . $nim;
$client = curl_init($url);
curl_setopt($client, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($client);
$result = json_decode($response, true);
$status = $result['status'] ?? '';
$data   = $result['data'] ?? [];
$result = ($status === 'success') ? [$data] : [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cari Data Mahasiswa</title>

<style>
* {
    box-sizing: border-box;
}

body {
        font-family: Arial, sans-serif;
        background: #f4f6f8;
        display: flex;
        justify-content: center; 
        min-height: 100vh;
        margin: 0;
    }

.container {
    width: 700px;
    margin: 60px auto;
    background: #ffffff;
    padding: 40px;
    border-radius: 10px;
}

h2 {
    text-align: center;
    margin-bottom: 30px;
}

.form-search {
    max-width: 100%;
    margin: 0 auto 20px;
}

.form-search label {
    font-weight: bold;
    display: block;
    margin-bottom: 8px;
}

.form-search input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
}

.form-search button {
    width: 100%;
    margin-top: 15px;
    padding: 14px;
    background: #0d6efd;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}

.alert-success {
    background: #d1e7dd;
    color: #0f5132;
    padding: 14px;
    margin-top: 25px;
    border-radius: 6px;
}

.alert-error {
    background: #f8d7da;
    color: #842029;
    padding: 14px;
    margin-top: 25px;
    border-radius: 6px;
}

.result-box {
    margin-top: 20px;
    border: 1px solid #ddd;
    border-radius: 6px;
    overflow: hidden;
}

.result-header {
    display: flex;
    background: #0d6efd;
    color: white;
    font-weight: bold;
}

.result-header div {
    width: 50%;
    padding: 14px;
}

.result-row {
    display: flex;
    border-top: 1px solid #ddd;
}

.result-row div {
    width: 50%;
    padding: 14px;
}
</style>
</head>

<body>

<div class="container">
    <h2>Cari Data Mahasiswa Berdasarkan NIM</h2>

    <form method="GET" class="form-search">
        <label>Masukkan NIM:</label>
        <input type="text" name="nim" placeholder="Contoh: 230018005"
               value="<?= htmlspecialchars($nim) ?>">
        <button type="submit">Cari Data</button>
    </form>

    <?php if ($status === 'success'): ?>
        <div class="alert-success">Data ditemukan!</div>

        <?php foreach ($result as $r): ?>
        <div class="result-box">
            <div class="result-header">
                <div>Field</div>
                <div>Nilai</div>
            </div>

            <div class="result-row">
                <div>NIM</div>
                <div><?= $r['nim']; ?></div>
            </div>
            <div class="result-row">
                <div>Nama</div>
                <div><?= $r['nama']; ?></div>
            </div>
            <div class="result-row">
                <div>Jenis Kelamin</div>
                <div><?= $r['jkel']; ?></div>
            </div>
            <div class="result-row">
                <div>Alamat</div>
                <div><?= $r['alamat']; ?></div>
            </div>
            <div class="result-row">
                <div>Tanggal Lahir</div>
                <div><?= $r['tgllhr']; ?></div>
            </div>
        </div>
        <?php endforeach; ?>

    <?php elseif ($nim !== ''): ?>
        <div class="alert-error">Data tidak ditemukan.</div>
    <?php endif; ?>

</div>

</body>
</html>
