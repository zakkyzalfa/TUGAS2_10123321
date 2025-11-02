<?php

include_once("Pegawai.php");

if (isset($_GET["aksi"])) {
    $pegawai = new Pegawai();
    $aksi = $_GET["aksi"];

    if (($_SERVER["REQUEST_METHOD"] == "POST") && ($aksi == "tambah")) {
        $id_pegawai = $_POST["id_pegawai"];
        $nama_pegawai = $_POST["nama_pegawai"];
        $tanggal_gabung = $_POST["tanggal_gabung"];
        $divisi = $_POST["divisi"];
        $golongan = $_POST["golongan"];

        try {
            $data = $pegawai->insert_pegawai($id_pegawai, $nama_pegawai, $tanggal_gabung, $divisi, $golongan);
            if ($data == true) {
                echo '<script type="text/javascript">';
                echo 'alert("Data Pegawai berhasil disimpan !");';
                echo 'window.location.href = "tampil_pegawai.php";'; // Redirect ke halaman lain setelah alert
                echo '</script>';
            }
        } catch (mysqli_sql_exception $ex) {
            echo '<script type="text/javascript">';
            echo 'alert("Data Pegawai Tidak Berhasil Disimpan !");';
            echo 'window.location.href = "tampil_pegawai.php";'; // Redirect ke halaman lain setelah alert
            echo '</script>';
        }
    } else if (($_SERVER["REQUEST_METHOD"] == "POST") && ($aksi == "edit")) {
        $id_pegawai = $_POST["id_pegawai"];
        $nama_pegawai = $_POST["nama_pegawai"];
        $tanggal_gabung = $_POST["tanggal_gabung"];
        $divisi = $_POST["divisi"];
        $golongan = $_POST["golongan"];

        try {
            $data = $pegawai->update_pegawai($id_pegawai, $nama_pegawai, $tanggal_gabung, $divisi, $golongan);
            if ($data == true) {
                echo '<script type="text/javascript">';
                echo 'alert("Data Pegawai berhasil Diubah !");';
                echo 'window.location.href = "tampil_pegawai.php";'; // Redirect ke halaman lain setelah alert
                echo '</script>';
            }
        } catch (mysqli_sql_exception $ex) {
            echo '<script type="text/javascript">';
            echo 'alert("Data Pegawai Tidak Berhasil Diubah !");';
            echo 'window.location.href = "tampil_pegawai.php";'; // Redirect ke halaman yang sama setelah alert
            echo '</script>';
        }
    } else if (($_SERVER["REQUEST_METHOD"] == "GET") && ($aksi == "hapus")) {
        $id_pegawai = $_GET["id"];
        try {
            $data = $pegawai->delete_pegawai($id_pegawai);
            if ($data == true) {
                echo '<script type="text/javascript">';
                echo 'alert("Data Pegawai dengan id : ' . $id_pegawai . ' berhasil dihapus !");';
                echo 'window.location.href = "tampil_pegawai.php";'; // Redirect ke halaman lain setelah alert
                echo '</script>';
            }
        } catch (mysqli_sql_exception $ex) {
            echo '<script type="text/javascript">';
            echo 'alert("Data Pegawai dengan id : ' . $id_pegawai . ' Tidak Ditemukan !");';
            echo 'window.location.href = "tampil_pegawai.php";'; // Redirect ke halaman lain setelah alert
            echo '</script>';
        }
    }
}
