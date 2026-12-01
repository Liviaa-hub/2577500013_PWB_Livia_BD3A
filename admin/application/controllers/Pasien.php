<?php
class Pasien extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Pasien_model');
        $this->load->model('General_model');
    }

    public function index() {
        $query = $this->Pasien_model->data_pasien();
        $data = array(
            'title' => 'Halaman Dashboard Administrator',
            'isi'   => 'pasien/pasien_view',
            'data'  => $query
        );
        $this->load->view('layout/wrapper', $data);
    }

    public function delete($id='') {
        $where_data['kd_pasien'] = $id;
        $this->General_model->delete_data('pasien', $where_data);
        redirect(base_url().'pasien/');
    }

    public function tambah_pasien() {
        $this->form_validation->set_rules('kd_pasien','Kode Pasien','required');
        $this->form_validation->set_rules('nm_pasien','Nama Pasien','required');
        $this->form_validation->set_rules('email','Email','required');
        $this->form_validation->set_rules('kota','Kota','required');
        $this->form_validation->set_rules('propinsi','Propinsi','required');

        if ($this->form_validation->run() === FALSE) {
            $data = array(
                'title' => 'Menambah Pasien',
                'isi'   => 'pasien/tambah_pasien'
            );
            $this->load->view('layout/wrapper', $data);
        } else {
            $data = array(
                'kd_pasien' => $this->input->post('kd_pasien'),
                'nm_pasien' => $this->input->post('nm_pasien'),
                'email'     => $this->input->post('email'),
                'kota'      => $this->input->post('kota'),
                'propinsi'  => $this->input->post('propinsi'),
            );
            $this->General_model->add_new('pasien', $data);
            redirect(base_url().'pasien');
        }
    }

    public function edit($id='') {
        $this->form_validation->set_rules('kd_pasien','Kode Pasien','required');
        $this->form_validation->set_rules('nm_pasien','Nama Pasien','required');
        $this->form_validation->set_rules('email','Email','required');
        $this->form_validation->set_rules('kota','Kota','required');
        $this->form_validation->set_rules('propinsi','Propinsi','required');

        if ($this->form_validation->run() === FALSE) {
            $data = array(
                'title'     => 'Edit Pasien',
                'isi'       => 'pasien/edit_pasien',
                'data'      => $this->Pasien_model->info_pasien($id),
                'kd_pasien' => $id
            );
            $this->load->view('layout/wrapper', $data);
        } else {
            $data = array(
                'nm_pasien' => $this->input->post('nm_pasien'),
                'email'     => $this->input->post('email'),
                'kota'      => $this->input->post('kota'),
                'propinsi'  => $this->input->post('propinsi'),
            );

            $where_data['kd_pasien'] = $this->input->post('kd_pasien');
            $this->General_model->edit_data('pasien', $data, $where_data);
            redirect(base_url().'pasien/');
        }
    }
}
?>