<?php
class Pasien_model extends CI_Model {
    function __construct() {
    $this->load->database();
    }

    public function data_pasien() {
    $query = $this->db->query("select * from pasien");
    if($query->num_rows() > 0) {
        return $query->result();
    }
    return array();
}
public function info_pasien($id) {
    $query = $this->db->query("select * from pasien where kd_pasien ='$id'");
    if($query->num_rows() > 0) {
        return $query->row();
    }else {
        return false;
    }
}
}