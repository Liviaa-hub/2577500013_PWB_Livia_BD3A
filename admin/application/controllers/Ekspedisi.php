<?php
class Ekspedisi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Ekspedisi_model');
        $this->load->model('General_model');
    }

    public function index() {
        $query = $this->Ekspedisi_model->data_ekspedisi();
        $data = array(
            'title' => 'Halaman Dashboard Administrator E-Commerce',
            'isi'   => 'ekspedisi/ekspedisi_view',
            'data'  => $query
        );
        $this->load->view('layout/wrapper', $data);
    }

    public function delete($id='') {
        $where_data['kd_ekspedisi'] = $id;
        $this->General_model->delete_data('ekspedisi', $where_data);
        redirect(base_url().'ekspedisi/');
    }

    public function tambah_ekspedisi() {
        $this->form_validation->set_rules('kd_ekspedisi','Kode Ekspedisi','required');
        $this->form_validation->set_rules('nama_ekspedisi','Nama Ekspedisi','required');
        $this->form_validation->set_rules('tujuan','Tujuan','required');
        $this->form_validation->set_rules('ongkir','Ongkir','required');

        if ($this->form_validation->run() === FALSE) {
            $data = array(
                'title' => 'Menambah Ekspedisi',
                'isi'   => 'ekspedisi/tambah_ekspedisi'
            );
            $this->load->view('layout/wrapper', $data);
        } else {
            $data = array(
                'kd_ekspedisi'   => $this->input->post('kd_ekspedisi'),
                'nama_ekspedisi' => $this->input->post('nama_ekspedisi'),
                'tujuan'         => $this->input->post('tujuan'),
                'ongkir'         => $this->input->post('ongkir'),
            );
            $this->General_model->add_new('ekspedisi', $data);
            redirect(base_url().'ekspedisi');
        }
    }

    public function edit($id='') {
        $this->form_validation->set_rules('kd_ekspedisi','Kode Ekspedisi','required');
        $this->form_validation->set_rules('nama_ekspedisi','Nama Ekspedisi','required');
        $this->form_validation->set_rules('tujuan','Tujuan','required');
        $this->form_validation->set_rules('ongkir','Ongkir','required');

        if ($this->form_validation->run() === FALSE) {
            $data = array(
                'title'        => 'Edit Ekspedisi',
                'isi'          => 'ekspedisi/edit_ekspedisi',
                'data'         => $this->Ekspedisi_model->info_ekspedisi($id),
                'kd_ekspedisi' => $id
            );
            $this->load->view('layout/wrapper', $data);
        } else {
            $data = array(
                'nama_ekspedisi' => $this->input->post('nama_ekspedisi'),
                'tujuan'         => $this->input->post('tujuan'),
                'ongkir'         => $this->input->post('ongkir'),
            );

            $where_data['kd_ekspedisi'] = $this->input->post('kd_ekspedisi');
            $this->General_model->edit_data('ekspedisi', $data, $where_data);
            redirect(base_url().'ekspedisi/');
        }
    }
}
?>