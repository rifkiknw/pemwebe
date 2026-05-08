<!DOCTYPE html>
<html>
<head>
    <title>Form Mahasiswa</title>
</head>
<body>

    <h1>Input Data Mahasiswa</h1>

    <form action="/simpanmahasiswa" method="POST">
        @csrf

        <table>
            <tr>
                <td>Nama</td>
                <td>
                    <input type="text" name="nama">
                </td>
            </tr>

            <tr>
                <td>NIM</td>
                <td>
                    <input type="text" name="nim">
                </td>
            </tr>

            <tr>
                <td>Jurusan</td>
                <td>
                    <input type="text" name="jurusan">
                </td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <button type="submit">Simpan</button>
                </td>
            </tr>
        </table>
    </form>

</body>
</html>
