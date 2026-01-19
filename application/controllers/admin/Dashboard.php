<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	function __construct(){
		parent::__construct();
		// Cek apakah sudah login
		if($this->session->userdata('status') != "login"){
            redirect(base_url('Login'));
        }

        $this->load->model(['Mod_helper','Mod_surat','Mod_sekolah', 'Mod_master']);
	}

	public function index()
	{
		$data = array(
			'title' => "SIPAS - Sistem Informasi Pengarsipan Surat",
			'inbox' => $this->Mod_surat->count_inbox(),
			'send' => $this->Mod_surat->count_send(),
			'sekolah' => $this->Mod_sekolah->get_sekolah(),
			'tujuan_sekolah' => $this->Mod_master->get_users()
		);

		$this->load->view('tmp_site/index', $data);
		$this->load->view('tmp_site/nav');
		$this->load->view('tmp_site/sidebar');
		$this->load->view('backend/index');
		$this->load->view('tmp_site/footer');
	}

}

/* End of file Dashboard.php */
/* Location: ./application/controllers/admin/Dashboard.php */
