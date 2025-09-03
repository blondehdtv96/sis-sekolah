<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Sistem Informasi Sekolah - Login</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Custom iOS 16 Theme CSS -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/login-ios.css">

  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/font-awesome/css/font-awesome.min.css">

  <!-- Bootstrap for basic components -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
</head>
<body class="hold-transition login-page">

  <!-- Floating colorful shapes -->
  <div class="floating-shapes">
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
  </div>

  <div class="login-container">
    <div class="login-box">
      <div class="login-header">
        <div class="login-logo">
          <a href="<?php echo base_url(); ?>">
            <!-- <i class="fa fa-graduation-cap"></i> -->
            <span>Sistem Informasi Sekolah SMK Bina Mandiri Bekasi</span>
          </a>
        </div>
      </div>

      <div class="login-box-body">
        <p class="login-box-msg">Silakan login untuk memulai sesi</p>

        <?php
        // Tampilkan pesan error jika ada
        if($this->session->flashdata('error')) {
            $error_type = $this->session->flashdata('error_type');
            $alert_class = 'alert-danger';
            $icon_class = 'fa-exclamation-triangle';
            $title = 'Login Gagal!';
            $animation = 'shake';

            switch($error_type) {
                case 'user_not_found':
                    $alert_class = 'alert-info';
                    $icon_class = 'fa-user-times';
                    $title = 'Username Tidak Ditemukan!';
                    $animation = 'bounce';
                    break;
                case 'password_wrong':
                    $alert_class = 'alert-warning';
                    $icon_class = 'fa-key';
                    $title = 'Password Salah!';
                    $animation = 'shake';
                    break;
                case 'login_failed':
                default:
                    $alert_class = 'alert-danger';
                    $icon_class = 'fa-lock';
                    $title = 'Login Gagal!';
                    $animation = 'shake';
                    break;
            }
        ?>
            <div class="alert <?php echo $alert_class; ?> alert-dismissible login-error-alert" style="border-radius: 10px; border: 2px solid; animation: <?php echo $animation; ?> 0.5s;">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true" style="font-size: 18px;">&times;</button>
                <h4 style="margin: 0 0 10px 0;"><i class="fa <?php echo $icon_class; ?>"></i> <strong><?php echo $title; ?></strong></h4>
                <div style="font-size: 14px;"><?php echo $this->session->flashdata('error'); ?></div>
            </div>

            <style>
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                    20%, 40%, 60%, 80% { transform: translateX(5px); }
                }
                @keyframes bounce {
                    0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
                    40% { transform: translateY(-10px); }
                    60% { transform: translateY(-5px); }
                }
                .login-error-alert {
                    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                    margin-bottom: 20px;
                }
                .login-error-alert .close {
                    opacity: 0.8;
                }
                .login-error-alert .close:hover {
                    opacity: 1;
                }
            </style>
        <?php } ?>

        <?php echo form_open('auth/check_login'); ?>

            <div class="form-group has-feedback">
              <input type="text" name="username" class="form-control" placeholder="Username" required>
              <span class="fa fa-user form-control-feedback"></span>
            </div>

            <div class="form-group has-feedback">
              <input type="password" name="password" class="form-control" placeholder="Password" required>
              <span class="fa fa-lock form-control-feedback"></span>
            </div>

            <div class="row">
              <div class="col-xs-8">
                <div class="checkbox">
                  <input type="checkbox" id="remember">
                  <label for="remember">Remember Me</label>
                </div>
              </div>
              <!-- /.col -->
              <div class="col-xs-4">
                <button type="submit" name="submit" class="btn btn-primary btn-block">Sign In</button>
              </div>
              <!-- /.col -->
            </div>
        </form>

      </div>
      <!-- /.login-box-body -->
    </div>
    <!-- /.login-box -->

    <!-- App Explanation Card -->
    <div class="app-explanation-card">
      <div class="card-header">
        <h3>
          <i class="fa fa-info-circle"></i>
          Tentang Sistem Informasi Sekolah
        </h3>
      </div>

      <div class="card-content">
        <div class="card-section">
          <p class="card-description">
            Sistem Informasi Sekolah adalah platform terintegrasi yang dirancang untuk memudahkan pengelolaan data akademik dan administrasi sekolah secara efisien dan modern.
          </p>
        </div>

        <div class="card-section">
          <h4 class="section-title">
            <i class="fa fa-star"></i>
            Fitur Utama
          </h4>
          <ul class="feature-list">
            <li>Manajemen data siswa, guru, dan staf</li>
            <li>Pengelolaan jadwal pelajaran dan kurikulum</li>
            <li>Sistem penilaian dan rapor online</li>
            <li>Laporan akademik dan statistik</li>
            <li>Komunikasi antara guru, siswa, dan orang tua</li>
            <li>Manajemen inventaris dan fasilitas sekolah</li>
          </ul>
        </div>

        <div class="card-section">
          <p class="card-conclusion">
            Dengan antarmuka yang user-friendly dan fitur-fitur canggih, sistem ini membantu meningkatkan efisiensi operasional sekolah dan mendukung proses pembelajaran yang lebih baik.
          </p>
        </div>
      </div>
    </div>
  </div>

<!-- jQuery 3 -->
<script src="<?php echo base_url(); ?>assets/bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

<script>
$(document).ready(function() {
    // Auto-focus pada field yang sesuai berdasarkan jenis error
    <?php
    $error_type = $this->session->flashdata('error_type');
    if($this->session->flashdata('error')) {
        if($error_type == 'user_not_found') {
            // Focus pada username jika user tidak ditemukan
            echo "$('input[name=\"username\"]').focus();";
            echo "$('input[name=\"username\"]').select();";
        } elseif($error_type == 'password_wrong') {
            // Focus pada password jika password salah
            echo "$('input[name=\"password\"]').focus();";
            echo "$('input[name=\"password\"]').select();";
        } else {
            // Default focus pada username
            echo "$('input[name=\"username\"]').focus();";
            echo "$('input[name=\"username\"]').select();";
        }
    }
    ?>

    // Tambahkan efek highlight pada form ketika ada error
    <?php if($this->session->flashdata('error')) { ?>
        $('.login-box-body').addClass('error-highlight');
        setTimeout(function() {
            $('.login-box-body').removeClass('error-highlight');
        }, 3000);
    <?php } ?>

    // Tambahkan animasi pada input fields
    $('input[type="text"], input[type="password"]').on('focus', function() {
        $(this).parent('.form-group').addClass('focused');
    });

    $('input[type="text"], input[type="password"]').on('blur', function() {
        $(this).parent('.form-group').removeClass('focused');
    });

    // Tambahkan efek visual pada field yang bermasalah
    <?php
    if($this->session->flashdata('error')) {
        if($error_type == 'user_not_found') {
            echo "$('input[name=\"username\"]').parent('.form-group').addClass('error-field');";
        } elseif($error_type == 'password_wrong') {
            echo "$('input[name=\"password\"]').parent('.form-group').addClass('error-field');";
        }
    }
    ?>
});
</script>

<style>
.error-highlight {
    animation: pulse 1s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.4); }
    70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
    100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
}

.form-group.focused {
    transform: scale(1.02);
    transition: transform 0.2s ease;
}

.form-group.error-field {
    animation: errorShake 0.5s ease-in-out;
}

@keyframes errorShake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

.form-group.error-field .form-control {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.login-error-alert {
    animation: slideIn 0.5s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</body>
</html>
