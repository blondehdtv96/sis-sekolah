<?php
 
	class Walikelas extends CI_Controller
	{
		
		function __construct()
		{
			parent::__construct();
			//checkAksesModule();
			$this->load->library('ssp');
			$this->load->model('model_walikelas');
		}

		function data()
		{
			// nama table
			$table      = 'tbl_walikelas';
			// nama PK
			$primaryKey = 'id_walikelas';
			// list field yang mau ditampilkan
			$columns    = array(
				//tabel db(kolom di database) => dt(nama datatable di view)
				array('db' => 'id_walikelas', 'dt' => 'id_walikelas'),
				array('db' => 'id_guru', 'dt' => 'id_guru'),
				array('db' => 'kd_kelas', 'dt' => 'kd_kelas'),
				array('db' => 'id_tahun_akademik', 'dt' => 'id_tahun_akademik'),
		    );

			$sql_details = array(
				'user' => $this->db->username,
				'pass' => $this->db->password,
				'db'   => $this->db->database,
				'host' => $this->db->hostname
		    );

		    echo json_encode(
		     	SSP::simple($_GET, $sql_details, $table, $primaryKey, $columns)
		     );
		}

		function index()
		{
			$this->template->load('template', 'walikelas/view');
		}

		function update_walikelas()
		{
			$id_walikelas = $_GET['id_walikelas'];
			$id_guru	  = $_GET['id_guru'];
			$this->db->where('id_walikelas', $id_walikelas);
			$this->db->update('tbl_walikelas', array('id_guru' => $id_guru));
		}

		function add()
		{
			if (isset($_POST['submit'])) {
				$this->model_walikelas->save();
				redirect('walikelas');
			} else {
				$this->load->model('model_tahunakademik');
				$data['tahun_akademik'] = $this->model_tahunakademik->get_active_year();
				$data['available_teachers'] = $this->model_walikelas->get_available_teachers();
				$data['available_classes'] = $this->model_walikelas->get_available_classes();
				$this->template->load('template', 'walikelas/add', $data);
			}
		}

		function edit()
		{
			if (isset($_POST['submit'])) {
				$this->model_walikelas->update();
				redirect('walikelas');
			} else {
				$id_walikelas = $this->uri->segment(3);
				$this->load->model('model_tahunakademik');
				$data['tahun_akademik'] = $this->model_tahunakademik->get_active_year();
				$data['walikelas'] = $this->model_walikelas->get_by_id($id_walikelas);
				$data['available_teachers'] = $this->model_walikelas->get_available_teachers();
				$data['available_classes'] = $this->model_walikelas->get_available_classes();
				$this->template->load('template', 'walikelas/edit', $data);
			}
		}

		function delete()
		{
			$id_walikelas = $this->uri->segment(3);
			if (!empty($id_walikelas)) {
				$this->model_walikelas->delete($id_walikelas);
			}
			redirect('walikelas');
		}

		function get_walikelas_data()
		{
			$walikelas_data = $this->model_walikelas->get_walikelas_detail();
			echo json_encode($walikelas_data);
		}

	}

?>