<?php
defined('BASEPATH') OR exit('No direct script access allowed');

	class Tampilan_utama extends CI_Controller
	{

		function __construct()
		{
			parent::__construct();
		}

		function index()
		{
			// Check if user is logged in and is a student (id_level_user = 4)
			if ($this->session->userdata('id_level_user') == 4) {
				// Student dashboard
				$nisn = $this->session->userdata('nisn');

				// Get student info
				$data['siswa'] = $this->db->get_where('tbl_siswa', array('nisn' => $nisn))->row_array();

				// Get grades data for charts
				$sql = "SELECT ts.nama, tm.nama_mapel, tn.nilai
						FROM tbl_nilai AS tn, tbl_jadwal AS tj, tbl_mapel AS tm, tbl_siswa AS ts
						WHERE tn.id_jadwal = tj.id_jadwal AND tj.kd_mapel = tm.kd_mapel AND tn.nisn = ts.nisn AND tn.nisn = '$nisn'";
				$data['nilai_siswa'] = $this->db->query($sql);

				$this->template->load('template', 'dashboard_siswa', $data);
			} else {
				// Admin dashboard
				$quser = 'SELECT COUNT(*) AS hasil FROM tbl_user';
				$data['user'] = $this->db->query($quser)->row_array();

				$qsiswa = 'SELECT COUNT(*) AS hasil FROM tbl_siswa';
				$data['siswa'] = $this->db->query($qsiswa)->row_array();

				$qguru = 'SELECT COUNT(*) AS hasil FROM tbl_guru';
				$data['guru'] = $this->db->query($qguru)->row_array();

				$qruangan = 'SELECT COUNT(*) AS hasil FROM tbl_ruangan';
				$data['ruangan'] = $this->db->query($qruangan)->row_array();

				$this->template->load('template', 'dashboard', $data);
			}
		}

	}

?>