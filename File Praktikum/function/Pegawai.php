<?php
include_once("function/Database.php");

class Pegawai {

    private $id_pegawai;
    private $nama_pegawai;
    private $tanggal_gabung;
    private $divisi;
    private $golongan;
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    //Operasi SELECT Untuk Mengambil Seluruh Data Pegawai
    public function tampil_pegawai() {
        $query = "SELECT id_pegawai,employee_name,join_date,division_role,golongan,title
                FROM tb_pegawai
                JOIN tb_divisi USING (id_divisi) JOIN tb_golongan USING (id_golongan)
                ORDER BY id_pegawai";

        $result = mysqli_query($this->db->get_koneksi(), $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);

        return $data;
    }
}
?>
