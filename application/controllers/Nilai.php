<?php

	class Nilai extends CI_Controller
	{

		function __construct()
		{
			parent::__construct();
			//checkAksesModule();

			// Check if user is logged in and is a teacher
			if (!$this->session->userdata('logged_in') || $this->session->userdata('id_level_user') != 3) {
				redirect('auth');
			}
		}

		function index()
		{
			try {
				// Get teacher ID from session with validation
				$id_guru = $this->session->userdata('id_guru');

				if (empty($id_guru)) {
					$this->session->set_flashdata('error', 'Session guru tidak valid. Silakan login kembali.');
					redirect('auth');
				}

				// Use prepared statements to prevent SQL injection
				$sql = "SELECT tj.kd_kelas, tj.id_jadwal, tju.nama_jurusan, ttk.nama_tingkatan, tm.nama_mapel, tj.jam,
						tr.nama_ruangan, tj.hari, tj.semester
						FROM tbl_jadwal AS tj
						INNER JOIN tbl_jurusan AS tju ON tj.kd_jurusan = tju.kd_jurusan
						INNER JOIN tbl_ruangan AS tr ON tj.kd_ruangan = tr.kd_ruangan
						INNER JOIN tbl_mapel AS tm ON tj.kd_mapel = tm.kd_mapel
						INNER JOIN tbl_tingkatan_kelas AS ttk ON tj.kd_tingkatan = ttk.kd_tingkatan
						WHERE tj.id_guru = ?";

				$query = $this->db->query($sql, array($id_guru));

				if ($query === FALSE) {
					throw new Exception('Database query failed: ' . $this->db->error()['message']);
				}

				$data['jadwal'] = $query;
				$this->template->load('template', 'nilai/list_kelas', $data);

			} catch (Exception $e) {
				log_message('error', 'Error in Nilai controller index: ' . $e->getMessage());
				$this->session->set_flashdata('error', 'Terjadi kesalahan dalam memuat data. Silakan coba lagi.');
				redirect('tampilan_utama');
			}
		}

		function kelas()
		{
			try {
				$id_jadwal = $this->uri->segment(3);

				if (empty($id_jadwal) || !is_numeric($id_jadwal)) {
					$this->session->set_flashdata('error', 'ID jadwal tidak valid.');
					redirect('nilai');
				}

				// Get schedule data with validation
				$jadwal = $this->db->get_where('tbl_jadwal', array('id_jadwal' => $id_jadwal))->row_array();

				if (empty($jadwal)) {
					$this->session->set_flashdata('error', 'Data jadwal tidak ditemukan.');
					redirect('nilai');
				}

				$kd_kelas = $jadwal['kd_kelas'];

				// Get class information using prepared statements
				$sql_kelas = "SELECT tk.nama_kelas, tju.nama_jurusan, tm.nama_mapel, ttk.nama_tingkatan
							 FROM tbl_jadwal AS tj
							 INNER JOIN tbl_jurusan AS tju ON tj.kd_jurusan = tju.kd_jurusan
							 INNER JOIN tbl_kelas AS tk ON tj.kd_kelas = tk.kd_kelas
							 INNER JOIN tbl_mapel AS tm ON tj.kd_mapel = tm.kd_mapel
							 INNER JOIN tbl_tingkatan_kelas AS ttk ON tj.kd_tingkatan = ttk.kd_tingkatan
							 WHERE tj.id_jadwal = ?";

				$query_kelas = $this->db->query($sql_kelas, array($id_jadwal));

				if ($query_kelas === FALSE) {
					throw new Exception('Database query failed for class data: ' . $this->db->error()['message']);
				}

				// Get academic year ID safely
				$id_tahun_akademik = get_tahun_akademik('id_tahun_akademik');

				if (empty($id_tahun_akademik)) {
					$this->session->set_flashdata('error', 'Tahun akademik aktif belum diatur.');
					redirect('nilai');
				}

				// Get students using prepared statements
				$sql_siswa = "SELECT ts.nisn, ts.nama
							 FROM tbl_riwayat_kelas AS trk
							 INNER JOIN tbl_siswa AS ts ON trk.nisn = ts.nisn
							 WHERE trk.kd_kelas = ? AND trk.id_tahun_akademik = ?";

				$query_siswa = $this->db->query($sql_siswa, array($kd_kelas, $id_tahun_akademik));

				if ($query_siswa === FALSE) {
					throw new Exception('Database query failed for student data: ' . $this->db->error()['message']);
				}

				$data['kelas'] = $query_kelas->row_array();
				$data['siswa'] = $query_siswa->result();

				$this->template->load('template', 'nilai/form_nilai', $data);

			} catch (Exception $e) {
				log_message('error', 'Error in Nilai controller kelas: ' . $e->getMessage());
				$this->session->set_flashdata('error', 'Terjadi kesalahan dalam memuat data kelas. Silakan coba lagi.');
				redirect('nilai');
			}
		}

		function update_nilai()
		{
			try {
				// Use POST instead of GET for security and use CI input class
				$nisn = $this->input->post('nisn');
				$idjadwal = $this->input->post('id_jadwal');
				$nilai = $this->input->post('nilai');

				// Validate input data
				if (empty($nisn) || empty($idjadwal) || !is_numeric($nilai) || $nilai < 0 || $nilai > 100) {
					echo json_encode(array('status' => 'error', 'message' => 'Data tidak valid'));
					return;
				}

				$parameter = array(
					'nisn' => $nisn,
					'id_jadwal' => $idjadwal,
					'nilai' => $nilai
				);

				$validasi = array(
					'nisn' => $nisn,
					'id_jadwal' => $idjadwal
				);

				$check = $this->db->get_where('tbl_nilai', $validasi);

				if ($check === FALSE) {
					throw new Exception('Database query failed: ' . $this->db->error()['message']);
				}

				if ($check->num_rows() > 0) {
					// Update existing record
					$this->db->where('nisn', $nisn);
					$this->db->where('id_jadwal', $idjadwal);
					$result = $this->db->update('tbl_nilai', array('nilai' => $nilai));

					if ($result) {
						echo json_encode(array('status' => 'success', 'message' => 'Nilai berhasil diupdate'));
					} else {
						echo json_encode(array('status' => 'error', 'message' => 'Gagal mengupdate nilai'));
					}
				} else {
					// Insert new record
					$result = $this->db->insert('tbl_nilai', $parameter);

					if ($result) {
						echo json_encode(array('status' => 'success', 'message' => 'Nilai berhasil disimpan'));
					} else {
						echo json_encode(array('status' => 'error', 'message' => 'Gagal menyimpan nilai'));
					}
				}

			} catch (Exception $e) {
				log_message('error', 'Error in Nilai controller update_nilai: ' . $e->getMessage());
				echo json_encode(array('status' => 'error', 'message' => 'Terjadi kesalahan sistem'));
			}
		}
	}

?>