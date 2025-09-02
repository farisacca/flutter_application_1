<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TUGAS</title>
    <style>
        body {
            background-color: aqua;
            font-family: Arial, sans-serif;
        }
        table {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
        }
        .atas {
            border: 2px solid black;
            border-radius: 40px;
            background-image: linear-gradient(to right, blue, lime, aqua, lime, blue)
        }
    </style>
</head>
<body>
    <center>
     <div class="atas">
        <h1>TUGAS TANGGAL  07/08/2025</h1>
     </div>
        <form action="" method="post">
            <table>
                <tr>
                    <td>NAMA</td>
                    <td><input type="text" name="nama" required></td>
                </tr>
                <tr>
                    <td>KELAS</td>
                    <td>
                        <select name="kelas">
                            <option value="RPL 1">RPL 1</option>
                            <option value="RPL 2">RPL 2</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>NILAI TUGAS</td>
                    <td><input type="number" name="nilai_tugas" min="0" max="100" value="0" required></td>
                </tr>
                <tr>
                    <td>NILAI ABSEN</td>
                    <td><input type="number" name="nilai_absen" min="0" max="100" value="0" required></td>
                </tr>
                <tr>
                    <td>NILAI UTS</td>
                    <td><input type="number" name="nilai_uts" min="0" max="100" value="0" required></td>
                </tr>
                <tr>
                    <td>NILAI UAS</td>
                    <td><input type="number" name="nilai_uas" min="0" max="100" value="0" required></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" value="Kirim">
                    </td>
                </tr>
            </table>
        </form>
    </center>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = $_POST['nama'];
        $kelas = $_POST['kelas'];
        $tugas = $_POST['nilai_tugas'];
        $absen = $_POST['nilai_absen'];
        $uts = $_POST['nilai_uts'];
        $uas = $_POST['nilai_uas'];


        $total_nilai = $tugas*0.1 + $absen*0.2 + $uts*0.3 + $uas*0.4;
        $grade = $total_nilai;

        if ($grade >= 90) {
            $grade1 = "A";
        } elseif ($grade >= 80) {
            $grade1 = "B";
        } elseif ($grade >= 70) {
            $grade1 = "C";
        } elseif ($grade >= 60) {
            $grade1 = "D";
        } else {
            $grade1 = "E";
        }

        echo "<center>";
        echo "<h1>HASIL PENILAIAN</h1>";
        echo "Nama: $nama<br>";
        echo "Kelas: $kelas<br>";
        echo "Nilai Tugas: $tugas<br>";
        echo "Nilai Absen: $absen<br>";
        echo "Nilai UTS: $uts<br>";
        echo "Nilai UAS: $uas<br>";
        echo "<strong>Total Nilai: $total_nilai</strong><br>";
        echo "<strong>Grade: $grade1</strong><br>";
        echo "</center>";
    }
    ?>
</body>
</html>