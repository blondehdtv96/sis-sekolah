<?php

  class Model_guru extends CI_Model
  {

    public $table = "tbl_guru";

    function save()
    {
      $data = array(
        //tabel di database => name di form
        'nuptk'       => $this->input->post('nuptk', TRUE),
        'nama_guru'   => $this->input->post('nama_guru', TRUE),
        'gender'      => $this->input->post('gender', TRUE),
        'username'    => $this->input->post('username', TRUE),
        'password'    => md5($this->input->post('password', TRUE)),
      );
      $this->db->insert($this->table, $data);
    }

    function update()
    {
      $data = array(
        //tabel di database => name di form
        'nuptk'       => $this->input->post('nuptk', TRUE),
        'nama_guru'   => $this->input->post('nama_guru', TRUE),
        'gender'      => $this->input->post('gender', TRUE),
        'username'    => $this->input->post('username', TRUE),
        'password'    => md5($this->input->post('password', TRUE)),
        //'semester_aktif'  = $this->input->post('semester_aktif', TRUE)
      );
      $id_guru = $this->input->post('id_guru');
      $this->db->where('id_guru', $id_guru);
      $this->db->update($this->table, $data);
    }

    function login($username, $password)
    {
      $this->db->where('username', $username);
      $user = $this->db->get('tbl_guru')->row_array();

      // Verify password using MD5 only
      if ($user) {
        if (md5($password) === $user['password']) {
          return $user;
        } else {
          return 'password_wrong';
        }
      }
      return 'user_not_found';
    }

    // Check if teacher has any subjects assigned
    function has_subjects($id_guru)
    {
      $this->db->where('id_guru', $id_guru);
      $this->db->where('id_guru !=', 0);
      $count = $this->db->count_all_results('tbl_jadwal');
      return $count > 0;
    }

    // Get subjects assigned to a teacher
    function get_teacher_subjects($id_guru)
    {
      $this->db->select('tbl_jadwal.id_jadwal, tbl_jadwal.kd_mapel, tbl_jadwal.kd_kelas, tbl_jadwal.hari, tbl_jadwal.jam, tbl_jadwal.semester, tbl_mapel.nama_mapel, tbl_kelas.nama_kelas');
      $this->db->from('tbl_jadwal');
      $this->db->join('tbl_mapel', 'tbl_jadwal.kd_mapel = tbl_mapel.kd_mapel');
      $this->db->join('tbl_kelas', 'tbl_jadwal.kd_kelas = tbl_kelas.kd_kelas');
      $this->db->where('tbl_jadwal.id_guru', $id_guru);
      $this->db->where('tbl_jadwal.id_guru !=', 0);
      return $this->db->get()->result();
    }

    // Get teachers without subjects
    function get_teachers_without_subjects()
    {
      $this->db->select('tbl_guru.*');
      $this->db->from('tbl_guru');
      $this->db->join('tbl_jadwal', 'tbl_guru.id_guru = tbl_jadwal.id_guru', 'left');
      $this->db->where('tbl_jadwal.id_guru IS NULL OR tbl_jadwal.id_guru = 0');
      $this->db->group_by('tbl_guru.id_guru');
      return $this->db->get()->result();
    }

  }