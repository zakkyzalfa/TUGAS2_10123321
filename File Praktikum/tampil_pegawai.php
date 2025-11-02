<?php
include_once("function/template.php");
include_once("Pegawai.php");
$pegawai = new Pegawai();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    headerTemplate();
    ?>
    <h1>Kelola Data Pegawai</h1>
    <a href="form_tambah_pegawai.php"><button style="width: 140px; height: 30px; font-size: 14px; font-weight: bold;">Tambah Pegawai </button></a> </br>


    <table border=" 1px" align="left">
        <tr>
            <th>Id Pegawai</th>
            <th>Nama Pegawai</th>
            <th>Divisi</th>
            <th>Golongan</th>
            <th>Tanggal Bergabung</th>
            <th width="150">Aksi</th>
        </tr>
        <?php
        foreach ($pegawai->tampil_pegawai() as $data_pegawai) {
        ?>
            <tr>
                <td><?php echo $data_pegawai["id_pegawai"]; ?></td>
                <td><?php echo $data_pegawai["employee_name"]; ?> </td>
                <td><?php echo $data_pegawai["division_role"]; ?> </td>
                <td><?php echo $data_pegawai["title"] . " - " . $data_pegawai["golongan"]; ?> </td>
                <td><?php echo $data_pegawai["join_date"]; ?> </td>
                <td width="150" align="center">
                    <a href="form_ubah_pegawai.php?id=<?php echo $data_pegawai["id_pegawai"]; ?>"><button>EDIT</button></a> |
                    <a href="update_pegawai.php?id=<?php echo $data_pegawai["id_pegawai"]; ?>&aksi=hapus"><button>HAPUS</button></a>
                </td>
            </tr>
        <?php
        } ?>

    </table>

</body>

</html>