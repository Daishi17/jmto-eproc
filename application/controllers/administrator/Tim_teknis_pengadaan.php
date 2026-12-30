<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tim_teknis_pengadaan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $role = (int) $this->session->userdata('role');
        if ($role !== 1) {
            redirect('auth');
            return;
        }

        $this->load->model('M_laporan/Tim_teknis_pengadaan_model');
    }

    public function index()
    {
        $data['tim_teknis'] = $this->Tim_teknis_pengadaan_model->get_tim_teknis();

        $this->load->view('template_menu/header_menu');
        $this->load->view('administrator/tim_teknis_pengadaan/index', $data);
        $this->load->view('template_menu/footer_menu');
        $this->load->view('administrator/tim_teknis_pengadaan/js_tim_teknis_pengadaan');
    }

    public function detail($id_manajemen_user = null)
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $id_manajemen_user = (int) $id_manajemen_user;
        if ($id_manajemen_user <= 0 || !$this->Tim_teknis_pengadaan_model->get_tim_teknis_by_id($id_manajemen_user)) {
            return $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'status' => false,
                    'message' => 'Data Tim Teknis tidak ditemukan.'
                )));
        }

        $paket = $this->Tim_teknis_pengadaan_model->get_paket_by_tim_teknis($id_manajemen_user);

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'status' => true,
                'data' => $paket
            )));
    }
}
