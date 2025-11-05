<?php
class M_biodata extends CI_Model
{
    // Menggunakan properti tabel dengan nama yang sesuai
    protected $_table = "biodata";

    // Fungsi untuk mengambil semua data biodata
    public function get_all_biodata()
    {
        $query = $this->db->get($this->_table);
        return $query->result();
    }

    public function ubah_biodata($data, $username)
    {
        $query = $this->db->set($data);
        $query = $this->db->where(['username' => $username]);
        $query = $this->db->update($this->_table);
        return $query;
    }

    public function lihat_username($username)
    {
        $query = $this->db->get_where($this->_table, ['username' => $username]);
        return $query->row();
    }

    public function ubah_data_ganda($data_biodata, $data_akun, $username)
    {
        $this->db->trans_start();

        $this->db->where('username', $username);
        $this->db->update('biodata', $data_biodata);

        $this->db->where('username', $username);
        $this->db->update('akun', $data_akun);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function hapus_biodata($username)
    {
        return $this->db->delete($this->_table, ['username' => $username]);
    }

    public function hapus_data_ganda($username)
    {
        $this->db->trans_start();

        $this->db->delete('akun', ['username' => $username]);

        $this->db->delete('biodata', ['username' => $username]);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function cekbiodata($username)
    {
        return $this->db->get_where('biodata', ['username' => $username]);
    }
}
