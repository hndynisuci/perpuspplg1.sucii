<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa</title>
</head>
<body>
    <h3>Tambah Data Siswa</h3>
    <form action="halaman/siswa/siswatambah_aksi.php" method="post">
        <table>
            <tr>
                <td>NIS</td>
                <td><input type="text" name="nis" placeholder="Masukkan ID buku"></td>
            </tr>
            <tr>
                <td>Nama Siswa</td>
                <td><input type="text" name="namasiswa" placeholder="Masukkan judul buku"></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td><input type="text" name="kelas" placeholder="Masukkan pengarang buku"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" placeholder="Masukkan penerbit buku"></td>
            </tr>
            <tr>
                <td>HP</td>
                <td><input type="text" name="hp" placeholder="Masukkan penerbit buku"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="tomboltambah" value="Tambah"></td>
            </tr>
        </table>
    </form>
</body>
</html>