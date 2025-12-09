<!DOCTYPE html>
<html>
<head>
    <title>Tambah Peserta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ff9a9e, #fad0c4);
            margin: 0;
            padding: 0;
        }
        .container {
            width: 450px;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #2196F3;
            text-decoration: none;
        }
        a:hover {
            color: #0b7dda;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Peserta Baru</h2>
        <form action="proses_tambah.php" method="POST">
            <label>Nama:</label>
            <input type="text" name="nama" required>
            
            <label>Sekolah:</label>
            <input type="text" name="sekolah" required>
            
            <label>Jenjang:</label>
            <select name="jenjang" required>
                <option value="SD">SD</option>
                <option value="SMP">SMP</option>
                <option value="SMA">SMA</option>
                <option value="SMK">SMK</option>
            </select>
            
            <label>Kelas:</label>
            <input type="text" name="kelas" required>
            
            <label>Email:</label>
            <input type="email" name="email">
            
            <label>No HP:</label>
            <input type="text" name="no_hp">
            
            <button type="submit">Simpan</button>
        </form>
        <a href="daftar_peserta.php">Kembali ke Daftar Peserta</a>
    </div>
</body>
</html>