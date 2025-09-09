<?php
 
	class Model_walikelas extends CI_Model
	{
		public $table = "tbl_walikelas";

		// menginset data walikelas secaa otomatis ketika insert tahun akademik ->> dimasukan di function add pada controller Tahunakadmeik
		 function insert_walikelas($idTahunAkademik)
		 {
		 	$kelas = $this->db->get('tbl_kelas');
		 	foreach ($kelas->result() as $row) {
		 		$walikelas = array(
		 			'id_guru'				=> '0',
		 			'id_tahun_akademik'		=> $idTahunAkademik,
		 			'kd_kelas'				=> $row->kd_kelas
		 		);
		 		$this->db->insert('tbl_walikelas', $walikelas);
		 	}
		 }

		 // Get all walikelas with details
		 function get_walikelas_detail()
		 {
		 	$this->db->select('tbl_walikelas.*, tbl_guru.nama_guru, tbl_kelas.nama_kelas, tbl_jurusan.nama_jurusan, tbl_tingkatan_kelas.nama_tingkatan, tbl_tahun_akademik.tahun_akademik');
		 	$this->db->from('tbl_walikelas');
		 	$this->db->join('tbl_guru', 'tbl_walikelas.id_guru = tbl_guru.id_guru', 'left');
		 	$this->db->join('tbl_kelas', 'tbl_walikelas.kd_kelas = tbl_kelas.kd_kelas');
		 	$this->db->join('tbl_jurusan', 'tbl_kelas.kd_jurusan = tbl_jurusan.kd_jurusan');
		 	$this->db->join('tbl_tingkatan_kelas', 'tbl_kelas.kd_tingkatan = tbl_tingkatan_kelas.kd_tingkatan');
		 	$this->db->join('tbl_tahun_akademik', 'tbl_walikelas.id_tahun_akademik = tbl_tahun_akademik.id_tahun_akademik');
		 	return $this->db->get()->result();
		 }

		 // Get walikelas by ID
		 function get_by_id($id_walikelas)
		 {
		 	$this->db->select('tbl_walikelas.*, tbl_guru.nama_guru, tbl_kelas.nama_kelas, tbl_jurusan.nama_jurusan, tbl_tingkatan_kelas.nama_tingkatan');
		 	$this->db->from('tbl_walikelas');
		 	$this->db->join('tbl_guru', 'tbl_walikelas.id_guru = tbl_guru.id_guru', 'left');
		 	$this->db->join('tbl_kelas', 'tbl_walikelas.kd_kelas = tbl_kelas.kd_kelas');
		 	$this->db->join('tbl_jurusan', 'tbl_kelas.kd_jurusan = tbl_jurusan.kd_jurusan');
		 	$this->db->join('tbl_tingkatan_kelas', 'tbl_kelas.kd_tingkatan = tbl_tingkatan_kelas.kd_tingkatan');
		 	$this->db->where('tbl_walikelas.id_walikelas', $id_walikelas);
		 	return $this->db->get()->row();
		 }

		 // Save new walikelas
		 function save()
		 {
		 	$data = array(
		 		'id_guru'				=> $this->input->post('id_guru', TRUE),
		 		'id_tahun_akademik'		=> $this->input->post('id_tahun_akademik', TRUE),
		 		'kd_kelas'				=> $this->input->post('kd_kelas', TRUE)
		 	);
		 	$this->db->insert($this->table, $data);
		 }

		 // Update walikelas
		 function update()
		 {
		 	$data = array(
		 		'id_guru'				=> $this->input->post('id_guru', TRUE),
		 		'id_tahun_akademik'		=> $this->input->post('id_tahun_akademik', TRUE),
		 		'kd_kelas'				=> $this->input->post('kd_kelas', TRUE)
		 	);
		 	$id_walikelas = $this->input->post('id_walikelas');
		 	$this->db->where('id_walikelas', $id_walikelas);
		 	$this->db->update($this->table, $data);
		 }

		 // Delete walikelas
		 function delete($id_walikelas)
		 {
		 	$this->db->where('id_walikelas', $id_walikelas);
		 	$this->db->delete($this->table);
		 }

		 // Get available teachers (not assigned as walikelas)
		 function get_available_teachers()
		 {
		 	// Get all teachers
		 	$all_teachers = $this->db->get('tbl_guru')->result();

		 	// Get teachers assigned as walikelas (excluding id_guru = 0)
		 	$this->db->select('DISTINCT id_guru');
		 	$this->db->from('tbl_walikelas');
		 	$this->db->where('id_guru !=', 0);
		 	$this->db->where('id_guru IS NOT NULL');
		 	$assigned_teachers = $this->db->get()->result_array();
		 	$assigned_ids = array_column($assigned_teachers, 'id_guru');

		 	// Filter out assigned teachers
		 	$available_teachers = array();
		 	foreach ($all_teachers as $teacher) {
		 		if (!in_array($teacher->id_guru, $assigned_ids)) {
		 			$available_teachers[] = $teacher;
		 		}
		 	}

		 	return $available_teachers;
		 }

		 // Get available classes (not assigned to walikelas)
		 function get_available_classes()
		 {
		 	// Get all classes with details
		 	$this->db->select('tbl_kelas.*, tbl_jurusan.nama_jurusan, tbl_tingkatan_kelas.nama_tingkatan');
		 	$this->db->from('tbl_kelas');
		 	$this->db->join('tbl_jurusan', 'tbl_kelas.kd_jurusan = tbl_jurusan.kd_jurusan');
		 	$this->db->join('tbl_tingkatan_kelas', 'tbl_kelas.kd_tingkatan = tbl_tingkatan_kelas.kd_tingkatan');
		 	$all_classes = $this->db->get()->result();

		 	// Get classes already assigned to walikelas
		 	$this->db->select('DISTINCT kd_kelas');
		 	$this->db->from('tbl_walikelas');
		 	$assigned_classes = $this->db->get()->result_array();
		 	$assigned_kelas = array_column($assigned_classes, 'kd_kelas');

		 	// Filter out assigned classes
		 	$available_classes = array();
		 	foreach ($all_classes as $class) {
		 		if (!in_array($class->kd_kelas, $assigned_kelas)) {
		 			$available_classes[] = $class;
		 		}
		 	}

		 	return $available_classes;
		 }

	}

?>