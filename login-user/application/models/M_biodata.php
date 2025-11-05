<?php

class M_biodata extends CI_Model
{

    protected $_table = 'biodata';

    public function lihat_biodata()
    {
        $query = $this->db->select('*');
        $query = $this->db->get($this->_table);
        return $query->result();
    }
}
