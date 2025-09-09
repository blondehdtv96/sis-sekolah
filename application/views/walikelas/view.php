<section class="content">
    <div class="row">

        <div class="col-xs-12">
            <div class="box box-info">
                <div class="box-header  with-border">
                <table class="table table-bordered">
                <tr>
                    <td width="200">Tahun Akademik</td>
                    <td> : <?php echo get_tahun_akademik('tahun_akademik'); ?></td>
                </tr>
                <tr>
                    <td>Semester</td>
                    <td> : <?php echo get_tahun_akademik('semester'); ?></td>
                </tr>
                </table>
            </div>
            </div>
        </div>

        <div class="col-xs-12">

          <div class="box box-primary">
          <div class="box-header  with-border">
            <h3 class="box-title">Data Table Walikelas</h3>
            <div class="box-tools pull-right">
              <?php echo anchor('walikelas/add', '<button class="btn bg-navy btn-flat margin">Tambah Walikelas</button>'); ?>
            </div>
          </div>
            <!-- /.box-header -->
            <div class="box-body">

              <table id="mytable" class="table table-striped table-bordered table-hover table-full-width dataTable" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>KELAS</th>
                        <th>NAMA JURUSAN</th>
                        <th>TINGKATAN</th>
                        <th>NAMA WALIKELAS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
              </table>

            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->
</section>

<!-- punya lama -->
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.0/jquery.dataTables.js"></script> -->
<!-- <script src="https://cdn.datatables.net/1.10.12/js/dataTables.bootstrap.js"></script> -->

<!-- baru tapi cdn -->
<!-- <script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.16/js/dataTables.bootstrap.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.16/css/dataTables.bootstrap.min.css"> -->

<script src="<?php echo base_url(); ?>assets/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">

<script type="text/javascript">
    function updateWalikelas(idwalikelas){
        var id_guru = $("#guru"+idwalikelas).val();
        $.ajax({
            type    : 'GET',
            url     : '<?php echo base_url() ?>walikelas/update_walikelas',
            data    : 'id_walikelas='+idwalikelas+'&id_guru='+id_guru,
            success : function(html) {
                // Reload data after update
                loadWalikelasData();
            }
        })
    }

    $(document).ready(function() {
        loadWalikelasData();
    });

    function loadWalikelasData() {
        $.ajax({
            url: '<?php echo base_url('walikelas/get_walikelas_data'); ?>',
            type: 'GET',
            success: function(response) {
                try {
                    var data = JSON.parse(response);
                    var html = '';

                    for(var i = 0; i < data.length; i++) {
                        var walikelas = data[i];
                        html += '<tr>';
                        html += '<td class="text-center">' + (i+1) + '</td>';
                        html += '<td>' + (walikelas.nama_kelas || '-') + '</td>';
                        html += '<td class="text-center">' + (walikelas.nama_jurusan || '-') + '</td>';
                        html += '<td class="text-center">' + (walikelas.nama_tingkatan || '-') + '</td>';
                        html += '<td>' + getTeacherSelect(walikelas.id_walikelas, walikelas.id_guru, walikelas.nama_guru) + '</td>';
                        html += '<td class="text-center">';
                        html += '<a href="<?php echo base_url('walikelas/edit/'); ?>' + walikelas.id_walikelas + '" class="btn btn-xs btn-primary" title="Edit"><i class="fa fa-edit"></i></a> ';
                        html += '<a href="<?php echo base_url('walikelas/delete/'); ?>' + walikelas.id_walikelas + '" class="btn btn-xs btn-danger" title="Delete" onclick="return confirm(\'Apakah Anda yakin ingin menghapus walikelas ini?\')"><i class="fa fa-times"></i></a>';
                        html += '</td>';
                        html += '</tr>';
                    }

                    $('#mytable tbody').html(html);
                } catch(e) {
                    $('#mytable tbody').html('<tr><td colspan="6" class="text-center text-danger">Error parsing data: ' + e.message + '</td></tr>');
                }
            },
            error: function(xhr, status, error) {
                $('#mytable tbody').html('<tr><td colspan="6" class="text-center text-danger">Error loading data: ' + error + '</td></tr>');
            }
        });
    }

    function getTeacherSelect(id_walikelas, current_teacher_id, current_teacher_name) {
        var selectHtml = '<select class="form-control" id="guru' + id_walikelas + '" onchange="updateWalikelas(' + id_walikelas + ')">';
        selectHtml += '<option value="0">Pilih Guru</option>';

        // This is a simplified version - in a real implementation, you'd load all teachers via AJAX
        if (current_teacher_id && current_teacher_id != '0') {
            selectHtml += '<option value="' + current_teacher_id + '" selected>' + (current_teacher_name || 'Guru') + '</option>';
        }

        selectHtml += '</select>';
        return selectHtml;
    }
</script>