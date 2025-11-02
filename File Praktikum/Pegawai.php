<?php
include_once("function/Database.php");

class Pegawai
{
    private $db;
    private $id_pegawai;
    private $nama_pegawai;
    private $tanggal_gabung;
    private $divisi;
    private $golongan;

    public function __construct()
    {
        //Instansiasi objek dari Class Database untuk mengambil nilai objek koneksi
        $this->db = new Database();
    }

    //Fungsi untuk menampilkan data pegawai
    public function tampil_pegawai()
    {
        $query = "SELECT id_pegawai, employee_name, join_date, division_role,golongan, title 
                  FROM tb_pegawai 
                  JOIN tb_divisi USING(id_divisi) 
                  JOIN tb_golongan USING(id_golongan)
                  ORDER BY id_pegawai";
        $result = mysqli_query($this->db->get_koneksi(), $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);

        return $data;
    }

    public function get_pegawai_by_id($id_pegawai)
    {
        $this->id_pegawai = $this->db->get_koneksi()->real_escape_string($id_pegawai);

        //Query untuk MENGGAMBIL data pegawai berdasarkan id_pegawai yang dipilih
        $query = "SELECT id_pegawai, employee_name, join_date, id_divisi, id_golongan
        FROM tb_pegawai JOIN tb_divisi USING(id_divisi) JOIN tb_golongan USING(id_golongan)
        WHERE id_pegawai ='$id_pegawai'";
        $result = mysqli_query($this->db->get_koneksi(), $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);

        return $data;
    }

    //Fungsi untuk mengambil Data Divisi
    public function get_list_divisi()
    {
        $query = "SELECT * FROM tb_divisi
                  ORDER BY id_divisi";
        $result = mysqli_query($this->db->get_koneksi(), $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);

        return $data;
    }

    //Fungsi untuk mengambil Data Golongan
    public function get_list_golongan()
    {
        $query = "SELECT * FROM tb_golongan
                  ORDER BY id_golongan";
        $result = mysqli_query($this->db->get_koneksi(), $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);

        return $data;
    }

    //Fungsi untuk operasi INSERT kedalam tabel tb_pegawai
    public function insert_pegawai($id_pegawai, $nama_pegawai, $tanggal_gabung, $divisi, $golongan)
    {

        //Validasi data untuk menghindari sql injection dengan mysqli_real_escape_string
        $this->id_pegawai = $this->db->get_koneksi()->real_escape_string($id_pegawai);
        $this->nama_pegawai = $this->db->get_koneksi()->real_escape_string($nama_pegawai);
        $this->tanggal_gabung = $this->db->get_koneksi()->real_escape_string($tanggal_gabung);
        $this->divisi = $this->db->get_koneksi()->real_escape_string($divisi);
        $this->golongan = $this->db->get_koneksi()->real_escape_string($golongan);

        //Operasi Insert
        $query = "INSERT INTO tb_pegawai(id_pegawai,employee_name,join_date,id_divisi,id_golongan)
                  VALUES('$this->id_pegawai','$this->nama_pegawai','$this->tanggal_gabung',
                  '$this->divisi',' $this->golongan')";

        $result = mysqli_query($this->db->get_koneksi(), $query);
        return $result;
    }

    //Fungsi untuk Operasi UPDATE kedalam tabel tb_pegawai
    public function update_pegawai($id_pegawai, $nama_pegawai, $tanggal_gabung, $divisi, $golongan)
    {

        //Validasi data untuk menghindari sql injection dengan mysqli_real_escape_string
        $this->id_pegawai = $this->db->get_koneksi()->real_escape_string($id_pegawai);
        $this->nama_pegawai = $this->db->get_koneksi()->real_escape_string($nama_pegawai);
        $this->tanggal_gabung = $this->db->get_koneksi()->real_escape_string($tanggal_gabung);
        $this->divisi = $this->db->get_koneksi()->real_escape_string($divisi);
        $this->golongan = $this->db->get_koneksi()->real_escape_string($golongan);

        //Query untuk MENGUBAH data pegawai berdasarkan id_pegawai yang dipilih
        $query = "UPDATE tb_pegawai SET 
                     employee_name = '$this->nama_pegawai',
                     join_date = '$this->tanggal_gabung',
                     id_divisi = '$this->divisi',
                     id_golongan = '$this->golongan'
                  WHERE id_pegawai = '$this->id_pegawai' ";

        $result = mysqli_query($this->db->get_koneksi(), $query);

        return $result;
    }

    //Fungsi untuk Operasi Delete kedalam tabel tb_pegawai
    public function delete_pegawai($id_pegawai)
    {
        $this->id_pegawai = $this->db->get_koneksi()->real_escape_string($id_pegawai);

        //Query untuk MENGHAPUS data pegawai berdasarkan id_pegawai yang dipilih
        $query = "DELETE FROM tb_pegawai
                  WHERE id_pegawai = '$this->id_pegawai'";
        $result = mysqli_query($this->db->get_koneksi(), $query);

        return $result;
    }
}
