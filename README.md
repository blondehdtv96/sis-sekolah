# Sistem Informasi Sekolah (SIS) - School Information System

[![CodeIgniter](https://img.shields.io/badge/CodeIgniter-3.1.13-red.svg)](https://codeigniter.com/)
[![PHP](https://img.shields.io/badge/PHP-7.4+-blue.svg)](https://php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange.svg)](https://mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-3.3.7-purple.svg)](https://getbootstrap.com/)

Sistem Informasi Sekolah adalah platform terintegrasi yang dirancang untuk memudahkan pengelolaan data akademik dan administrasi sekolah secara efisien dan modern.

## 📋 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Arsitektur Sistem](#-arsitektur-sistem)
- [Alur Kerja](#-alur-kerja)
- [Struktur Database](#-struktur-database)
- [Teknologi](#-teknologi)
- [Instalasi](#-instalasi)
- [Konfigurasi](#-konfigurasi)
- [Penggunaan](#-penggunaan)
- [API Reference](#-api-reference)
- [Testing](#-testing)
- [Kontribusi](#-kontribusi)
- [Lisensi](#-lisensi)

## 🚀 Fitur Utama

### 👥 Manajemen Pengguna
- **Autentikasi Multi-level**: Admin, Guru, Wali Kelas
- **Manajemen User**: CRUD operations untuk pengguna sistem
- **Session Management**: Secure login dengan remember me
- **Password Security**: Hashing dengan bcrypt + fallback MD5

### 👨‍🎓 Manajemen Siswa
- **Data Siswa**: Informasi lengkap siswa
- **Kelas & Jurusan**: Pengelolaan kelas dan jurusan
- **Tahun Akademik**: Manajemen periode akademik
- **Wali Kelas**: Penugasan wali kelas per kelas

### 👨‍🏫 Manajemen Guru
- **Data Guru**: Informasi lengkap tenaga pengajar
- **Mata Pelajaran**: Pengelolaan mata pelajaran
- **Jadwal Mengajar**: Penjadwalan pelajaran
- **Penilaian**: Sistem penilaian siswa

### 📚 Manajemen Akademik
- **Kurikulum**: Pengelolaan kurikulum pembelajaran
- **Jadwal Pelajaran**: Sistem penjadwalan otomatis
- **Penilaian Online**: Input nilai dan rapor digital
- **Laporan Akademik**: Statistik dan laporan prestasi

### 🏢 Manajemen Sarana & Prasarana
- **Ruangan**: Manajemen ruangan kelas dan fasilitas
- **Inventaris**: Pengelolaan barang inventaris sekolah
- **Fasilitas**: Monitoring kondisi sarana sekolah

## 🏗️ Arsitektur Sistem

### MVC Architecture
```
application/
├── controllers/     # Business Logic Layer
├── models/         # Data Access Layer
├── views/          # Presentation Layer
├── libraries/      # Custom Libraries
├── helpers/        # Helper Functions
└── config/         # Configuration Files

system/             # CodeIgniter Core
assets/             # Static Assets (CSS, JS, Images)
```

### User Roles & Permissions
1. **Administrator**
   - Full system access
   - User management
   - System configuration
   - All CRUD operations

2. **Guru (Teacher)**
   - Student data access
   - Grade management
   - Schedule viewing
   - Report generation

3. **Wali Kelas (Class Guardian)**
   - Class-specific access
   - Student monitoring
   - Parent communication
   - Class reports

## 🔄 Alur Kerja

### 1. Authentication Flow
```mermaid
graph TD
    A[User Access Login Page] --> B[Enter Credentials]
    B --> C[Validate Input]
    C --> D{Valid Credentials?}
    D -->|Yes| E[Check User Level]
    D -->|No| F[Show Error Message]
    E --> G[Load Dashboard]
    G --> H[Initialize Session]
```

### 2. Academic Management Flow
```mermaid
graph TD
    A[Academic Year Setup] --> B[Create Classes]
    B --> C[Assign Students]
    C --> D[Create Subjects]
    D --> E[Assign Teachers]
    E --> F[Generate Schedule]
    F --> G[Start Academic Activities]
```

### 3. Grade Management Flow
```mermaid
graph TD
    A[Teacher Login] --> B[Select Class & Subject]
    B --> C[View Student List]
    C --> D[Input Grades]
    D --> E[Calculate Averages]
    E --> F[Generate Reports]
    F --> G[Parent Notification]
```

### 4. Administrative Workflow
```mermaid
graph TD
    A[Admin Dashboard] --> B[User Management]
    B --> C[Academic Setup]
    C --> D[Schedule Management]
    D --> E[Report Generation]
    E --> F[System Maintenance]
```

## 🗄️ Struktur Database

### Core Tables
- `tbl_user` - User accounts and authentication
- `tbl_siswa` - Student information
- `tbl_guru` - Teacher information
- `tbl_kelas` - Class information
- `tbl_mapel` - Subject information
- `tbl_jadwal` - Schedule information
- `tbl_nilai` - Grade records
- `tbl_tahunakademik` - Academic year management

### Relationship Diagram
```
tbl_user (1) ──── (M) tbl_siswa
    │
    ├── (1) ──── (M) tbl_guru
    │
    ├── (1) ──── (M) tbl_kelas
    │       │
    │       └── (M) ──── (M) tbl_siswa
    │
    └── (1) ──── (M) tbl_mapel
            │
            └── (M) ──── (M) tbl_jadwal
                    │
                    └── (M) ──── (M) tbl_nilai
```

## 🛠️ Teknologi

### Backend
- **Framework**: CodeIgniter 3.1.13
- **PHP Version**: 7.4+
- **Database**: MySQL 5.7+
- **Session Management**: Native PHP Sessions

### Frontend
- **CSS Framework**: Bootstrap 3.3.7
- **JavaScript**: jQuery 3.x
- **Icons**: Font Awesome
- **Charts**: AdminLTE Charts

### Libraries & Tools
- **PHPExcel**: Excel file processing
- **SSP (Server-side Processing)**: DataTables server-side
- **Template Engine**: Custom AdminLTE theme
- **Image Processing**: GD Library

## 📦 Instalasi

### Prerequisites
```bash
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Composer (optional)
- Git
```

### Step-by-step Installation
```bash
# 1. Clone repository
git clone https://github.com/your-repo/sis-school.git
cd sis-school

# 2. Configure database
cp application/config/database.php.example application/config/database.php
# Edit database.php with your credentials

# 3. Import database
mysql -u username -p database_name < admin_user.sql

# 4. Set permissions
chmod 755 application/logs/
chmod 755 application/cache/
chmod 755 uploads/

# 5. Configure base URL
# Edit application/config/config.php
$config['base_url'] = 'http://your-domain.com/';

# 6. Access application
# Open browser and go to: http://your-domain.com/
# Default login: admin / admin
```

## ⚙️ Konfigurasi

### Database Configuration
```php
// application/config/database.php
$db['default'] = array(
    'dsn'   => '',
    'hostname' => 'localhost',
    'username' => 'your_username',
    'password' => 'your_password',
    'database' => 'sis_school',
    'dbdriver' => 'mysqli',
    'dbprefix' => '',
    'pconnect' => FALSE,
    'db_debug' => (ENVIRONMENT !== 'production'),
    'cache_on' => FALSE,
    'cachedir' => '',
    'char_set' => 'utf8',
    'dbcollat' => 'utf8_general_ci',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE
);
```

### Environment Configuration
```php
// application/config/config.php
$config['base_url'] = 'http://localhost/sis/';
$config['index_page'] = '';
$config['encryption_key'] = 'your-encryption-key-here';
```

## 📖 Penggunaan

### Login Process
1. Access the login page
2. Enter username and password
3. Select "Remember Me" for persistent login
4. Click "Sign In" to authenticate

### Dashboard Navigation
- **Statistics Cards**: Overview of system data
- **Quick Actions**: Fast access to common tasks
- **Menu Navigation**: Organized by modules
- **User Profile**: Account management

### Academic Management
```php
// Example: Add new student
$data = array(
    'nama_siswa' => 'John Doe',
    'nis' => '12345',
    'id_kelas' => 1,
    'alamat' => 'Jl. Example No. 123'
);
$this->db->insert('tbl_siswa', $data);
```

## 🔌 API Reference

### Authentication Endpoints
```
POST /auth/check_login
- Login validation
- Parameters: username, password
- Returns: session data or error

GET /auth/logout
- Destroy user session
- Redirects to login page
```

### Data Management Endpoints
```
GET /siswa/data - Get students data (JSON)
POST /siswa/add - Add new student
PUT /siswa/edit/{id} - Update student
DELETE /siswa/delete/{id} - Delete student
```

## 🧪 Testing

### Unit Testing
```bash
# Run PHP Unit tests
php vendor/bin/phpunit

# Run specific test
php vendor/bin/phpunit tests/models/UserModelTest.php
```

### Manual Testing Checklist
- [ ] User registration and login
- [ ] CRUD operations for all modules
- [ ] File upload functionality
- [ ] Report generation
- [ ] Data export/import
- [ ] Responsive design on mobile

## 🤝 Kontribusi

### Development Workflow
1. Fork the repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

### Coding Standards
- Follow PSR-4 autoloading standard
- Use meaningful variable and method names
- Add comments for complex logic
- Maintain consistent indentation (4 spaces)

## 📄 Lisensi

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👥 Tim Pengembang

- **Project Lead**: [Your Name]
- **Backend Developer**: [Developer Name]
- **Frontend Developer**: [Developer Name]
- **UI/UX Designer**: [Designer Name]

## 📞 Dukungan

Untuk pertanyaan dan dukungan teknis:
- Email: support@sis-school.com
- Documentation: [Wiki](https://github.com/your-repo/sis-school/wiki)
- Issues: [GitHub Issues](https://github.com/your-repo/sis-school/issues)

## 🔄 Changelog

### Version 2.0.0 (Latest)
- ✨ Modern iOS 16 inspired UI design
- 🔐 Enhanced security with bcrypt password hashing
- 📱 Responsive design improvements
- 🎨 Colorful gradient backgrounds
- 📊 Advanced reporting features
- 🔄 Code optimization and performance improvements

### Version 1.5.0
- ➕ New grade management system
- 📅 Academic year management
- 👥 Multi-role user system
- 📈 Dashboard statistics

---

**Dibuat dengan ❤️ untuk kemajuan pendidikan Indonesia**

*SIS - Sistem Informasi Sekolah yang membantu sekolah dalam mengelola data akademik dan administrasi dengan lebih efisien dan modern.*
