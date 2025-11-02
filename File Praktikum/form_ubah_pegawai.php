<?php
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
    <h1>Form Ubah Data Pegawai</h1>
    <a href="tampil_pegawai.php"><button style="width: 140px; height: 30px; font-size: 14px; font-weight: bold;">Kembali </button></a> </br>
    <form method="post" action="update_pegawai.php?id=<?php echo $_GET["id"]; ?>&aksi=edit">
        <?php
        if (isset($_GET["id"])) {
            $id = $_GET["id"];
            $data = $pegawai->get_pegawai_by_id($id);

            foreach ($data as $data_pegawai) {

        ?>
                <table border=" 1px" align="left">
                    <tr>
                        <td width="150"> Id Pegawai </td>
                        <td width="200"> <input type="text" name="id_pegawai" size="25" maxlength="3"
                                value="<?php echo $data_pegawai["id_pegawai"]; ?>" readonly> </td>
                    </tr>
                    <tr>
                        <td width="150"> Nama Pegawai </td>
                        <td width="200"> <input type="text" name="nama_pegawai" size="25" maxlength="50"
                                value="<?php echo $data_pegawai["employee_name"]; ?>"></td>
                    </tr>
                    <tr>
                        <td width="150"> Mulai Bekerja </td>
                        <td width="200"> <input type="date" name="tanggal_gabung" size="25" maxlength="15"
                                value="<?php echo $data_pegawai["join_date"]; ?>"></td>
                    </tr>
                    <tr>
                        <td> Divisi </td>
                        <td> <select name="divisi">
                                <option value=""> --Pilih Divisi-- </option>
                                <?php
                                $data_divisi = $pegawai->get_list_divisi();
                                foreach ($data_divisi as $baris_data_divisi) {
                                    echo "<option value=\"" . $baris_data_divisi["id_divisi"] . "\"
                                    " . ($baris_data_divisi["id_divisi"] == $data_pegawai["id_divisi"] ? "selected" : "") . ">"
                                        . $baris_data_divisi["division_role"] . "</option> \n";
                                }
                                ?>

                            </select></td>
                    </tr>
                    </tr>
                    <tr>
                        <td> Golongan </td>
                        <td> <select name="golongan">
                                <option value=""> --Pilih Golongan-- </option>
                                <?php
                                $data_golongan = $pegawai->get_list_golongan();
                                foreach ($data_golongan as $baris_data_golongan) {
                                    echo "<option value=\"" . $baris_data_golongan["id_golongan"] . "\"
                                    " . ($baris_data_golongan["id_golongan"] == $data_pegawai["id_golongan"] ? "selected" : "") . ">"
                                        . $baris_data_golongan["title"] . " - " . $baris_data_golongan["golongan"] . "</option> \n";
                                }
                                ?>
                            </select></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td><input type="submit" name="btn_simpan" id="btn_simpan" value="Simpan"></td>
                    </tr>
                </table>
        <?php }
        } ?>
    </form>
</body>

</html>