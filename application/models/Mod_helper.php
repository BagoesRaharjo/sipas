<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mod_helper extends CI_Model {

	public function sekolah(){
		$sekolah = $this->db->get('tb_sekolah');
		return $sekolah->result();
	}

	public function pelajaran(){
		$pelajaran = $this->db->get('tb_pelajaran');
		return $pelajaran->result();
	}

	public function get_disposisi(){
		$disposisi = $this->db->order_by('disposisi', 'ASC');
		$disposisi = $this->db->get('tb_disposisi');
		return $disposisi->result();
	}

}

/* End of file Mod_helper.php */
/* Location: ./application/models/Mod_helper.php */
