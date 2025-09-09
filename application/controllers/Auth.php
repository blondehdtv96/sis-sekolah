<?php

	class Auth extends CI_Controller
	{

		function __construct()
		{
			parent::__construct();
			$this->load->model('model_user');
			$this->load->model('model_guru');
			$this->load->model('model_siswa');
		}
		
		function index()
		{
			$this->load->view('auth/login');
		}

		function check_login()
		{
			// Load form validation library
			$this->load->library('form_validation');
			
			// Set validation rules
			$this->form_validation->set_rules('username', 'Username', 'required|trim');
			$this->form_validation->set_rules('password', 'Password', 'required|trim');
			
			if ($this->form_validation->run() == FALSE) {
				$this->session->set_flashdata('error', validation_errors());
				redirect('auth');
			}
			
			if (isset($_POST['submit'])) {
				$username = $this->security->xss_clean($this->input->post('username'));
				$password = $this->security->xss_clean($this->input->post('password'));

				// Cek login sebagai user
				$loginUser = $this->model_user->login($username, $password);

				// Cek login sebagai guru
				$loginGuru = $this->model_guru->login($username, $password);

				// Cek login sebagai siswa
				$loginSiswa = $this->model_siswa->login($username, $password);

				if (is_array($loginUser)) {
					// Set session data untuk user
					$sessionData = array(
						'id_user' => $loginUser['id_user'],
						'username' => $loginUser['username'],
						'nama_lengkap' => $loginUser['nama_lengkap'],
						'id_level_user' => $loginUser['id_level_user'],
						'logged_in' => TRUE
					);
					$this->session->set_userdata($sessionData);

					// Set session timeout
					$this->session->set_userdata('last_activity', time());

					redirect('tampilan_utama');

				} elseif (is_array($loginGuru)) {
					// Set session data untuk guru
					$sessionData = array(
						'id_guru' => $loginGuru['id_guru'],
						'username' => $loginGuru['username'],
						'nama_lengkap' => $loginGuru['nama_guru'],
						'id_level_user' => 3, // Level guru
						'logged_in' => TRUE
					);
					$this->session->set_userdata($sessionData);

					// Set session timeout
					$this->session->set_userdata('last_activity', time());

					redirect('tampilan_utama');

				} elseif (is_array($loginSiswa)) {
					// Set session data untuk siswa
					$sessionData = array(
						'nisn' => $loginSiswa['nisn'],
						'username' => $loginSiswa['username'],
						'nama_lengkap' => $loginSiswa['nama'],
						'kd_kelas' => $loginSiswa['kd_kelas'],
						'id_level_user' => 4, // Level siswa
						'logged_in' => TRUE
					);
					$this->session->set_userdata($sessionData);

					// Set session timeout
					$this->session->set_userdata('last_activity', time());

					redirect('tampilan_utama');

				} else {
					// Handle specific error messages
					$error_message = 'Terjadi kesalahan saat login.';
					$error_type = 'login_failed';

					if ($loginUser === 'user_not_found' && $loginGuru === 'user_not_found' && $loginSiswa === 'user_not_found') {
						$error_message = '<strong>Username tidak ditemukan!</strong><br>Username yang Anda masukkan tidak terdaftar dalam sistem.';
						$error_type = 'user_not_found';
					} elseif (($loginUser === 'password_wrong' || $loginGuru === 'password_wrong' || $loginSiswa === 'password_wrong')) {
						$error_message = '<strong>Password salah!</strong><br>Password yang Anda masukkan tidak cocok. Silakan periksa kembali.';
						$error_type = 'password_wrong';
					} else {
						$error_message = '<strong>Login gagal!</strong><br>Username atau password yang Anda masukkan salah. Silakan coba lagi.';
						$error_type = 'login_failed';
					}

					$this->session->set_flashdata('error', $error_message);
					$this->session->set_flashdata('error_type', $error_type);
					redirect('auth');
				}
			} else {
				redirect('auth');
			}
		}

		function logout()
		{
			$this->session->sess_destroy();
			redirect('auth');
		}

	}

?>