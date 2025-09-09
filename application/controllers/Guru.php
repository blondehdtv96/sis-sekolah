<?php

  class Guru extends CI_Controller
  {
    
    function __construct()
    {
      parent::__construct();
      //checkAksesModule();
      $this->load->library('ssp');
      $this->load->model('model_guru');
    }

    function data()
    {

      // nama table
      $table      = 'tbl_guru';
      // nama PK
      $primaryKey = 'id_guru';
      // list field yang mau ditampilkan
      $columns    = array(
            //tabel db(kolom di database) => dt(nama datatable di view)
            array('db' => 'id_guru', 'dt' => 'id_guru'),
            array('db' => 'nuptk', 'dt' => 'nuptk'),
            array('db' => 'nama_guru', 'dt' => 'nama_guru'),
            array(
                'db' => 'gender',
                'dt' => 'gender',
                'formatter' => function($d) {
                  //Apabila $d bernilai P maka akan menampilkan 'Pria' apabila bernilai selain P akan menampilkan 'Wanita'
                  return $d == 'P' ? 'Pria' : 'Wanita';
                }
              ),
            array(
                'db' => 'id_guru',
                'dt' => 'status_mapel',
                'formatter' => function($d) {
                  // Check if teacher has subjects assigned
                  $CI =& get_instance();
                  $has_subjects = $CI->model_guru->has_subjects($d);
                  $status = $has_subjects ? '<span class="label label-success">Ada Mata Pelajaran</span>' : '<span class="label label-warning">Belum Ada Mata Pelajaran</span>';
                  return $status;
                }
            ),
            //untuk menampilkan aksi(edit/delete dengan parameter id guru)
            array(
                  'db' => 'id_guru',
                  'dt' => 'aksi',
                  'formatter' => function($d) {
                      $actions = anchor('guru/edit/'.$d, '<i class="fa fa-edit"></i>', 'class="btn btn-xs btn-primary" data-placement="top" title="Edit"').' ';
                      $actions .= anchor('guru/subjects/'.$d, '<i class="fa fa-book"></i>', 'class="btn btn-xs btn-info" data-placement="top" title="Lihat Mata Pelajaran"').' ';
                      $actions .= anchor('guru/assign_subjects/'.$d, '<i class="fa fa-plus"></i>', 'class="btn btn-xs btn-success" data-placement="top" title="Tambah Mata Pelajaran"').' ';
                      $actions .= anchor('guru/delete/'.$d, '<i class="fa fa-times fa fa-white"></i>', 'class="btn btn-xs btn-danger" data-placement="top" title="Delete"');
                      return $actions;
                }
            )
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
      $data['teachers_without_subjects'] = $this->model_guru->get_teachers_without_subjects();
      $this->template->load('template', 'guru/view', $data);
    }

    function add()
    {
      if (isset($_POST['submit'])) {
        $this->model_guru->save();
        redirect('guru');
      } else {
        $this->template->load('template', 'guru/add');
      }
    }

    function edit()
    {
      if (isset($_POST['submit'])) {
        $this->model_guru->update();
        redirect('guru');
      } else {
        $id_guru     = $this->uri->segment(3);
        $data['guru']  = $this->db->get_where('tbl_guru', array('id_guru' => $id_guru))->row_array();
        $this->template->load('template', 'guru/edit', $data);
      }
    }

    function delete()
    {
      $id_guru = $this->uri->segment(3);
      if (!empty($id_guru)) {
        $this->db->where('id_guru', $id_guru);
        $this->db->delete('tbl_guru');
      }
      redirect('guru');
    }

    // Show teacher subjects
    function subjects()
    {
      $id_guru = $this->uri->segment(3);
      $data['guru'] = $this->db->get_where('tbl_guru', array('id_guru' => $id_guru))->row_array();
      $data['subjects'] = $this->model_guru->get_teacher_subjects($id_guru);
      $this->template->load('template', 'guru/subjects', $data);
    }

    // Assign subjects to teacher
    function assign_subjects()
    {
      $id_guru = $this->uri->segment(3);
      $data['guru'] = $this->db->get_where('tbl_guru', array('id_guru' => $id_guru))->row_array();

      // Get all unassigned schedule entries (id_guru = 0 or NULL)
      $this->db->select('tbl_jadwal.*, tbl_mapel.nama_mapel, tbl_kelas.nama_kelas, tbl_jurusan.nama_jurusan, tbl_tingkatan_kelas.nama_tingkatan');
      $this->db->from('tbl_jadwal');
      $this->db->join('tbl_mapel', 'tbl_jadwal.kd_mapel = tbl_mapel.kd_mapel');
      $this->db->join('tbl_kelas', 'tbl_jadwal.kd_kelas = tbl_kelas.kd_kelas');
      $this->db->join('tbl_jurusan', 'tbl_kelas.kd_jurusan = tbl_jurusan.kd_jurusan');
      $this->db->join('tbl_tingkatan_kelas', 'tbl_kelas.kd_tingkatan = tbl_tingkatan_kelas.kd_tingkatan');
      $this->db->where('(tbl_jadwal.id_guru = 0 OR tbl_jadwal.id_guru IS NULL)');
      $this->db->order_by('tbl_jadwal.kd_jurusan, tbl_jadwal.kd_tingkatan, tbl_jadwal.kd_kelas');
      $data['unassigned_subjects'] = $this->db->get()->result();

      // If no unassigned subjects, get all available subjects from curriculum
      if (empty($data['unassigned_subjects'])) {
        // Get active academic year
        $tahun_akademik = $this->db->get_where('tbl_tahun_akademik', array('is_aktif' => 'Y'))->row();

        if ($tahun_akademik) {
          // First, get all subjects from active curriculum
          $this->db->select('tkd.id_kurikulum_detail, tkd.kd_mapel, tkd.kd_jurusan, tkd.kd_tingkatan, tm.nama_mapel, tj.nama_jurusan, ttk.nama_tingkatan');
          $this->db->from('tbl_kurikulum_detail tkd');
          $this->db->join('tbl_kurikulum tk', 'tkd.id_kurikulum = tk.id_kurikulum');
          $this->db->join('tbl_mapel tm', 'tkd.kd_mapel = tm.kd_mapel');
          $this->db->join('tbl_jurusan tj', 'tkd.kd_jurusan = tj.kd_jurusan');
          $this->db->join('tbl_tingkatan_kelas ttk', 'tkd.kd_tingkatan = ttk.kd_tingkatan');
          $this->db->where('tk.is_aktif', 'Y');
          $this->db->where('tk.id_tahun_akademik', $tahun_akademik->id_tahun_akademik);
          $this->db->order_by('tkd.kd_jurusan, tkd.kd_tingkatan');
          $all_curriculum_subjects = $this->db->get()->result();

          // Get subjects already assigned to this teacher
          $assigned_subjects_query = $this->db->select('kd_mapel')
                                             ->from('tbl_jadwal')
                                             ->where('id_guru', $id_guru)
                                             ->where('id_guru !=', 0)
                                             ->get();
          $assigned_subjects = $assigned_subjects_query->result_array();
          $assigned_mapel = array_column($assigned_subjects, 'kd_mapel');

          // Filter out already assigned subjects
          $data['available_subjects'] = array();
          foreach ($all_curriculum_subjects as $subject) {
            if (!in_array($subject->kd_mapel, $assigned_mapel)) {
              $data['available_subjects'][] = $subject;
            }
          }
        } else {
          $data['error_message'] = 'Tidak ada tahun akademik yang aktif. Silakan aktifkan tahun akademik terlebih dahulu.';
        }
      }

      // Debug information
      $data['debug_info'] = array(
        'total_subjects' => $this->db->count_all('tbl_mapel'),
        'total_schedule_entries' => $this->db->count_all('tbl_jadwal'),
        'unassigned_schedule_entries' => $this->db->where('(id_guru = 0 OR id_guru IS NULL)')->count_all_results('tbl_jadwal'),
        'active_academic_year' => $this->db->get_where('tbl_tahun_akademik', array('is_aktif' => 'Y'))->row(),
        'active_curriculum' => $this->db->get_where('tbl_kurikulum', array('is_aktif' => 'Y'))->row()
      );

      $this->template->load('template', 'guru/assign_subjects', $data);
    }

    // Generate schedule entries from curriculum if they don't exist
    function generate_schedule_from_curriculum()
    {
      // Get active academic year
      $tahun_akademik = $this->db->get_where('tbl_tahun_akademik', array('is_aktif' => 'Y'))->row();

      if ($tahun_akademik) {
        // Get active curriculum
        $kurikulum = $this->db->get_where('tbl_kurikulum', array(
          'is_aktif' => 'Y',
          'id_tahun_akademik' => $tahun_akademik->id_tahun_akademik
        ))->row();

        if ($kurikulum) {
          // Get curriculum details
          $kurikulum_details = $this->db->get_where('tbl_kurikulum_detail', array(
            'id_kurikulum' => $kurikulum->id_kurikulum
          ))->result();

          foreach ($kurikulum_details as $detail) {
            // Get classes for this curriculum detail
            $kelas = $this->db->get_where('tbl_kelas', array(
              'kd_jurusan' => $detail->kd_jurusan,
              'kd_tingkatan' => $detail->kd_tingkatan
            ))->result();

            foreach ($kelas as $k) {
              // Check if schedule entry already exists
              $existing = $this->db->get_where('tbl_jadwal', array(
                'id_tahun_akademik' => $tahun_akademik->id_tahun_akademik,
                'kd_kelas' => $k->kd_kelas,
                'kd_mapel' => $detail->kd_mapel
              ))->row();

              if (!$existing) {
                // Create schedule entry
                $schedule_data = array(
                  'id_tahun_akademik' => $tahun_akademik->id_tahun_akademik,
                  'semester' => $tahun_akademik->semester ?: 'Ganjil',
                  'kd_jurusan' => $detail->kd_jurusan,
                  'kd_tingkatan' => $detail->kd_tingkatan,
                  'kd_kelas' => $k->kd_kelas,
                  'kd_mapel' => $detail->kd_mapel,
                  'id_guru' => 0,
                  'jam' => '',
                  'kd_ruangan' => '000',
                  'hari' => ''
                );

                $this->db->insert('tbl_jadwal', $schedule_data);
              }
            }
          }
        }
      }

      redirect('guru');
    }

    // Save subject assignments
    function save_assignments()
    {
      if (isset($_POST['submit'])) {
        $id_guru = $this->input->post('id_guru');
        $jadwal_ids = $this->input->post('jadwal_ids');
        $kurikulum_ids = $this->input->post('kurikulum_ids');

        // Handle existing schedule assignments
        if (!empty($jadwal_ids)) {
          foreach ($jadwal_ids as $id_jadwal) {
            $this->db->where('id_jadwal', $id_jadwal);
            $this->db->update('tbl_jadwal', array('id_guru' => $id_guru));
          }
        }

        // Handle curriculum-based assignments (create new schedule entries)
        if (!empty($kurikulum_ids)) {
          // Get active academic year
          $tahun_akademik = $this->db->get_where('tbl_tahun_akademik', array('is_aktif' => 'Y'))->row();

          if ($tahun_akademik) {
            foreach ($kurikulum_ids as $id_kurikulum_detail) {
              // Get curriculum detail
              $kurikulum_detail = $this->db->get_where('tbl_kurikulum_detail', array('id_kurikulum_detail' => $id_kurikulum_detail))->row();

              if ($kurikulum_detail) {
                // Get all classes for this curriculum detail
                $kelas = $this->db->get_where('tbl_kelas', array(
                  'kd_jurusan' => $kurikulum_detail->kd_jurusan,
                  'kd_tingkatan' => $kurikulum_detail->kd_tingkatan
                ))->result();

                foreach ($kelas as $k) {
                  // Create schedule entry
                  $schedule_data = array(
                    'id_tahun_akademik' => $tahun_akademik->id_tahun_akademik,
                    'semester' => $tahun_akademik->semester ?: 'Ganjil',
                    'kd_jurusan' => $kurikulum_detail->kd_jurusan,
                    'kd_tingkatan' => $kurikulum_detail->kd_tingkatan,
                    'kd_kelas' => $k->kd_kelas,
                    'kd_mapel' => $kurikulum_detail->kd_mapel,
                    'id_guru' => $id_guru,
                    'jam' => '',
                    'kd_ruangan' => '000',
                    'hari' => ''
                  );

                  $this->db->insert('tbl_jadwal', $schedule_data);
                }
              }
            }
          }
        }

        redirect('guru/subjects/'.$id_guru);
      }
    }

    // Remove subject from teacher
    function remove_subject()
    {
      $id_jadwal = $this->input->post('id_jadwal');
      if (!empty($id_jadwal)) {
        $this->db->where('id_jadwal', $id_jadwal);
        $this->db->update('tbl_jadwal', array('id_guru' => 0));
        echo json_encode(array('status' => 'success'));
      } else {
        echo json_encode(array('status' => 'error'));
      }
    }

  }

?>