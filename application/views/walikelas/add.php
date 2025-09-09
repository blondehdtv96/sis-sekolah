<section class="content">
    <div class="row">
        <div class="col-xs-12">

          <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Form Tambah Wali Kelas</h3>
                <div class="box-tools pull-right">
                  <?php echo anchor('walikelas', '<button class="btn btn-default btn-sm">Kembali</button>'); ?>
                </div>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <?php
                echo form_open('walikelas/add', 'role="form" class="form-horizontal"');
            ?>

                <div class="box-body">

                  <div class="form-group">
                       <label class="col-sm-2 control-label">Tahun Akademik</label>
                       <div class="col-sm-9">
                         <input type="text" class="form-control" value="<?php echo $tahun_akademik ? $tahun_akademik->tahun_akademik : ''; ?>" readonly>
                         <input type="hidden" name="id_tahun_akademik" value="<?php echo $tahun_akademik ? $tahun_akademik->id_tahun_akademik : ''; ?>">
                       </div>
                   </div>

                   <div class="form-group">
                       <label class="col-sm-2 control-label">Guru</label>
                       <div class="col-sm-9">
                         <select name="id_guru" class="form-control" required>
                           <option value="">-- Pilih Guru --</option>
                           <?php foreach($available_teachers as $guru): ?>
                             <option value="<?php echo $guru->id_guru; ?>"><?php echo $guru->nama_guru; ?> (<?php echo $guru->nuptk; ?>)</option>
                           <?php endforeach; ?>
                         </select>
                       </div>
                   </div>

                   <div class="form-group">
                       <label class="col-sm-2 control-label">Kelas</label>
                       <div class="col-sm-9">
                         <select name="kd_kelas" class="form-control" required>
                           <option value="">-- Pilih Kelas --</option>
                           <?php foreach($available_classes as $kelas): ?>
                             <option value="<?php echo $kelas->kd_kelas; ?>">
                               <?php echo $kelas->nama_kelas; ?> - <?php echo $kelas->nama_jurusan; ?> (<?php echo $kelas->nama_tingkatan; ?>)
                             </option>
                           <?php endforeach; ?>
                         </select>
                       </div>
                   </div>

                   <div class="form-group">
                       <label class="col-sm-2 control-label"></label>
                       <div class="col-sm-1">
                         <button type="submit" name="submit" class="btn btn-primary btn-flat">Simpan</button>
                       </div>
                       <div class="col-sm-1">
                         <?php echo anchor('walikelas', 'Batal', array('class'=>'btn btn-danger btn-flat')); ?>
                       </div>
                   </div>

                </div>
                <!-- /.box-body -->
            </form>
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->
</section>