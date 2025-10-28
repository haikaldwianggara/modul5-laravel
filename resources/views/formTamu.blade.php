<!DOCTYPE html>
<html>
<head>
    <title>Form Input Mahasiswa</title>
</head>
<body>
    <h2>Input Data Mahasiswa</h2>

    <form action="/simpanTamu" method="POST">
        @csrf
        <label>Nama Tamu:</label><br>
        <input type="text" name="nama"><br><br>

        <label>Nomor Kamar:</label><br>
        <input type="text" name="nomorKamar"><br><br>

        <label>Tanggal Check-in:</label><br>
        <input type="date" name="tanggalin"><br><br>

        <label>Tanggal Check-out:</label><br>
        <input type="date" name="tanggalout"><br><br>

        <label>Status Pembayaran:</label><br>
        <input type="text" name="statusPembayaran"><br><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>