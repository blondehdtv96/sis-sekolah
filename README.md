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

# Sistem Informasi Sekolah (SIS) - Analisis dan Diagram

## Ringkasan Eksekutif

Sistem Informasi Sekolah (SIS) adalah platform terintegrasi berbasis web yang dibangun menggunakan framework CodeIgniter 3.1.13 dengan arsitektur Model-View-Controller (MVC). Sistem ini dirancang untuk memudahkan pengelolaan data akademik dan administrasi sekolah secara efisien dan modern.

## 1. Analisis Struktur Sistem

### 1.1 Arsitektur Teknologi
- **Framework**: CodeIgniter 3.1.13 (PHP MVC Framework)
- **Database**: MySQL dengan 13+ tabel utama
- **Frontend**: AdminLTE template dengan Bootstrap 3.3.7
- **Authentication**: Multi-level user authentication system
- **File Management**: PHPExcel untuk ekspor/impor data

### 1.2 Struktur Direktori
```
sis/
├── application/           # Core aplikasi
│   ├── controllers/      # Business Logic (18 controllers)
│   ├── models/          # Data Access Layer (13 models)
│   ├── views/           # Presentation Layer (multiple modules)
│   ├── config/          # Konfigurasi sistem
│   └── libraries/       # Custom libraries
├── assets/              # Static resources
├── system/              # CodeIgniter framework
└── uploads/             # File uploads
```

## 2. Identifikasi Aktor Sistem

### 2.1 Diagram Aktor

```mermaid
graph TB
    A[Guest User] --> B[Authentication System]
    B --> C[Administrator]
    B --> D[Guru/Teacher]
    B --> E[Wali Kelas]
    B --> F[Siswa/Student]
    
    C --> G[Full System Access]
    D --> H[Academic Management]
    E --> I[Class Management]
    F --> J[Student Portal]
```

### 2.2 Detail Aktor

| Aktor | Level | Deskripsi | Akses |
|-------|-------|-----------|-------|
| **Administrator** | 1 | Super user dengan akses penuh | Full CRUD semua modul |
| **Guru** | 3 | Tenaga pengajar | Nilai, jadwal, siswa |
| **Wali Kelas** | 2 | Guardian kelas tertentu | Data kelas, siswa, laporan |
| **Siswa** | 4 | Peserta didik | Dashboard nilai, profil |
| **Guest** | 0 | Pengunjung belum login | Halaman login saja |

## 3. Use Case Diagram

### 3.1 Use Case Utama

```mermaid
graph TB
    subgraph "Sistem Informasi Sekolah"
        A[Login] --> B[Dashboard]
        
        subgraph "Admin Functions"
            C[Manage Users]
            D[Manage Students] 
            E[Manage Teachers]
            F[Manage Classes]
            G[Manage Subjects]
            H[Manage Schedule]
            I[System Configuration]
        end
        
        subgraph "Teacher Functions"
            J[View Schedule]
            K[Input Grades]
            L[View Students]
            M[Generate Reports]
        end
        
        subgraph "Student Functions"
            N[View Grades]
            O[View Schedule]
            P[Update Profile]
            Q[View Reports]
        end
        
        subgraph "Common Functions"
            R[Change Password]
            S[Logout]
        end
    end
    
    Administrator --> C
    Administrator --> D
    Administrator --> E
    Administrator --> F
    Administrator --> G
    Administrator --> H
    Administrator --> I
    
    Guru --> J
    Guru --> K
    Guru --> L
    Guru --> M
    
    Siswa --> N
    Siswa --> O
    Siswa --> P
    Siswa --> Q
    
    Administrator --> R
    Guru --> R
    Siswa --> R
    
    Administrator --> S
    Guru --> S
    Siswa --> S
```

### 3.2 Detail Use Cases

#### 3.2.1 Authentication Use Cases
- **UC001**: Login System
- **UC002**: Multi-level User Authentication  
- **UC003**: Session Management
- **UC004**: Password Recovery
- **UC005**: Logout

#### 3.2.2 Administrative Use Cases
- **UC006**: Manage User Accounts
- **UC007**: Manage Student Data
- **UC008**: Manage Teacher Data
- **UC009**: Manage Academic Year
- **UC010**: Manage Classes & Majors
- **UC011**: Manage Subjects
- **UC012**: Manage Schedule
- **UC013**: Manage Rooms
- **UC014**: System Configuration

#### 3.2.3 Academic Use Cases
- **UC015**: Input Student Grades
- **UC016**: Generate Academic Reports
- **UC017**: View Grade History
- **UC018**: Curriculum Management
- **UC019**: Class Assignment
- **UC020**: Teacher-Subject Assignment

#### 3.2.4 Student Portal Use Cases
- **UC021**: View Personal Grades
- **UC022**: View Class Schedule
- **UC023**: Update Student Profile
- **UC024**: View Academic Progress

## 4. Activity Diagram

### 4.1 Login Process Activity

```mermaid
graph TD
    A[Start] --> B[Access Login Page]
    B --> C[Enter Username & Password]
    C --> D[Submit Login Form]
    D --> E{Validate Credentials}
    
    E -->|Invalid| F[Show Error Message]
    F --> C
    
    E -->|Valid| G{Check User Type}
    
    G -->|Admin/Teacher| H[Check User Table]
    G -->|Teacher| I[Check Guru Table]  
    G -->|Student| J[Check Siswa Table]
    
    H --> K{User Found?}
    I --> L{Guru Found?}
    J --> M{Siswa Found?}
    
    K -->|No| F
    L -->|No| F
    M -->|No| F
    
    K -->|Yes| N[Set Admin Session]
    L -->|Yes| O[Set Teacher Session]
    M -->|Yes| P[Set Student Session]
    
    N --> Q[Redirect to Dashboard]
    O --> Q
    P --> R[Redirect to Student Dashboard]
    
    Q --> S[End]
    R --> S
```

### 4.2 Grade Input Activity

```mermaid
graph TD
    A[Start] --> B[Teacher Login]
    B --> C[Access Grade Module]
    C --> D[Select Class & Subject]
    D --> E[Load Student List]
    E --> F[Display Grade Form]
    F --> G[Input/Update Grades]
    G --> H{Validate Grade Data}
    
    H -->|Invalid| I[Show Validation Error]
    I --> G
    
    H -->|Valid| J{Grade Exists?}
    J -->|Yes| K[Update Existing Grade]
    J -->|No| L[Insert New Grade]
    
    K --> M[Save to Database]
    L --> M
    M --> N{Save Successful?}
    
    N -->|No| O[Show Error Message]
    O --> G
    
    N -->|Yes| P[Show Success Message]
    P --> Q[Update Grade Display]
    Q --> R[End]
```

### 4.3 Student Data Management Activity

```mermaid
graph TD
    A[Start] --> B[Admin Access Student Module]
    B --> C{Select Action}
    
    C -->|Add| D[Open Add Student Form]
    C -->|Edit| E[Select Student to Edit]
    C -->|Delete| F[Select Student to Delete]
    C -->|View| G[Display Student List]
    
    D --> H[Fill Student Data]
    E --> I[Load Student Data]
    F --> J{Confirm Delete?}
    G --> K[Show DataTable]
    
    H --> L[Upload Photo]
    I --> M[Modify Student Data]
    J -->|No| G
    J -->|Yes| N[Delete Student Record]
    
    L --> O{Validate Data}
    M --> O
    N --> P[Update Database]
    
    O -->|Invalid| Q[Show Validation Error]
    Q --> H
    
    O -->|Valid| R[Save to Database]
    R --> S{Save Successful?}
    
    S -->|No| T[Show Error Message]
    T --> H
    
    S -->|Yes| U[Show Success Message]
    P --> U
    U --> G
    K --> V[End]
    G --> V
```

## 5. Sequence Diagram

### 5.1 Authentication Sequence

```mermaid
sequenceDiagram
    participant U as User
    participant C as Auth Controller
    participant M as Model (User/Guru/Siswa)
    participant DB as Database
    participant S as Session
    
    U->>C: Access login page
    C->>U: Display login form
    U->>C: Submit credentials
    C->>C: Validate input
    
    alt Valid input
        C->>M: Check user credentials
        M->>DB: Query user table
        DB->>M: Return user data
        
        alt User found and password correct
            M->>C: Return user data
            C->>S: Create session
            S->>C: Session created
            C->>U: Redirect to dashboard
        else User not found or wrong password
            M->>C: Return error
            C->>U: Show error message
        end
    else Invalid input
        C->>U: Show validation error
    end
```

### 5.2 Grade Management Sequence

```mermaid
sequenceDiagram
    participant T as Teacher
    participant NC as Nilai Controller
    participant DB as Database
    participant S as Session
    
    T->>NC: Access grade module
    NC->>S: Check teacher session
    S->>NC: Valid teacher session
    NC->>DB: Get teacher's classes
    DB->>NC: Return class list
    NC->>T: Display class selection
    
    T->>NC: Select class
    NC->>DB: Get students in class
    DB->>NC: Return student list
    NC->>T: Display grade form
    
    T->>NC: Input grade
    NC->>NC: Validate grade data
    
    alt Valid grade
        NC->>DB: Check existing grade
        DB->>NC: Return grade status
        
        alt Grade exists
            NC->>DB: Update grade
        else New grade
            NC->>DB: Insert grade
        end
        
        DB->>NC: Confirm save
        NC->>T: Show success message
    else Invalid grade
        NC->>T: Show validation error
    end
```

### 5.3 Student Data CRUD Sequence

```mermaid
sequenceDiagram
    participant A as Admin
    participant SC as Siswa Controller
    participant M as Siswa Model
    participant DB as Database
    participant FS as File System
    
    A->>SC: Access student module
    SC->>DB: Get student list
    DB->>SC: Return student data
    SC->>A: Display student table
    
    A->>SC: Add new student
    SC->>A: Show add form
    A->>SC: Submit student data + photo
    SC->>SC: Validate data
    
    alt Valid data
        SC->>FS: Upload photo
        FS->>SC: Return filename
        SC->>M: Save student data
        M->>DB: Insert student record
        DB->>M: Confirm insert
        M->>SC: Return success
        SC->>A: Show success message
    else Invalid data
        SC->>A: Show validation errors
    end
```

### 5.4 Dashboard Loading Sequence

```mermaid
sequenceDiagram
    participant U as User
    participant TC as Tampilan_utama Controller
    participant DB as Database
    participant S as Session
    
    U->>TC: Access dashboard
    TC->>S: Get user session
    S->>TC: Return user data
    
    alt Student User (level 4)
        TC->>DB: Get student info
        TC->>DB: Get student grades
        DB->>TC: Return grade data
        TC->>U: Display student dashboard
    else Admin/Teacher User
        TC->>DB: Count total users
        TC->>DB: Count total students  
        TC->>DB: Count total teachers
        TC->>DB: Count total rooms
        DB->>TC: Return statistics
        TC->>U: Display admin dashboard
    end
```

## 6. Database Design Diagram

### 6.1 Entity Relationship Diagram

```mermaid
erDiagram
    tbl_user {
        int id_user PK
        string username
        string password
        string nama_lengkap
        int id_level_user
        string foto
    }
    
    tbl_siswa {
        string nisn PK
        string nama
        string gender
        date tanggal_lahir
        string alamat
        string kd_kelas FK
        string username
        string password
        string foto
    }
    
    tbl_guru {
        int id_guru PK
        string nuptk
        string nama_guru
        string gender
        string alamat
        string username
        string password
    }
    
    tbl_kelas {
        string kd_kelas PK
        string nama_kelas
        string kd_jurusan FK
        string kd_tingkatan FK
    }
    
    tbl_jurusan {
        string kd_jurusan PK
        string nama_jurusan
    }
    
    tbl_tingkatan_kelas {
        string kd_tingkatan PK
        string nama_tingkatan
    }
    
    tbl_mapel {
        string kd_mapel PK
        string nama_mapel
    }
    
    tbl_jadwal {
        int id_jadwal PK
        string kd_kelas FK
        string kd_mapel FK
        int id_guru FK
        string hari
        time jam
        string kd_ruangan FK
    }
    
    tbl_nilai {
        int id_nilai PK
        string nisn FK
        int id_jadwal FK
        decimal nilai
    }
    
    tbl_ruangan {
        string kd_ruangan PK
        string nama_ruangan
    }
    
    tbl_tahun_akademik {
        int id_tahun_akademik PK
        string tahun_akademik
        string semester
        enum is_aktif
    }
    
    tbl_walikelas {
        int id_walikelas PK
        int id_guru FK
        string kd_kelas FK
        int id_tahun_akademik FK
    }
    
    tbl_kurikulum {
        int id_kurikulum PK
        string nama_kurikulum
        int id_tahun_akademik FK
        enum is_aktif
    }
    
    tbl_kurikulum_detail {
        int id_kurikulum_detail PK
        int id_kurikulum FK
        string kd_mapel FK
        string kd_jurusan FK
        string kd_tingkatan FK
    }
    
    %% Relationships
    tbl_kelas ||--o{ tbl_siswa : "has"
    tbl_jurusan ||--o{ tbl_kelas : "categorizes"
    tbl_tingkatan_kelas ||--o{ tbl_kelas : "defines_level"
    tbl_kelas ||--o{ tbl_jadwal : "scheduled_for"
    tbl_mapel ||--o{ tbl_jadwal : "taught_in"
    tbl_guru ||--o{ tbl_jadwal : "teaches"
    tbl_ruangan ||--o{ tbl_jadwal : "located_in"
    tbl_siswa ||--o{ tbl_nilai : "receives"
    tbl_jadwal ||--o{ tbl_nilai : "graded_in"
    tbl_guru ||--o{ tbl_walikelas : "assigned_as"
    tbl_kelas ||--o{ tbl_walikelas : "managed_by"
    tbl_tahun_akademik ||--o{ tbl_walikelas : "during"
    tbl_tahun_akademik ||--o{ tbl_kurikulum : "applies_to"
    tbl_kurikulum ||--o{ tbl_kurikulum_detail : "contains"
    tbl_mapel ||--o{ tbl_kurikulum_detail : "included_in"
    tbl_jurusan ||--o{ tbl_kurikulum_detail : "specialized_for"
    tbl_tingkatan_kelas ||--o{ tbl_kurikulum_detail : "level_specific"
```

## 7. System Architecture Diagram

### 7.1 Overall System Architecture

```mermaid
graph TB
    subgraph "Presentation Layer"
        A[Login Page]
        B[Admin Dashboard]
        C[Teacher Dashboard] 
        D[Student Dashboard]
        E[CRUD Forms]
    end
    
    subgraph "Application Layer"
        F[Auth Controller]
        G[Admin Controllers]
        H[Teacher Controllers]
        I[Student Controllers]
        J[Helper Functions]
    end
    
    subgraph "Business Logic Layer"
        K[Models]
        L[Validation Rules]
        M[Authentication Logic]
        N[Authorization Logic]
    end
    
    subgraph "Data Access Layer"
        O[CodeIgniter Database]
        P[Query Builder]
        Q[Active Record]
    end
    
    subgraph "Database Layer"
        R[(MySQL Database)]
        S[Student Tables]
        T[Academic Tables]
        U[System Tables]
    end
    
    subgraph "File System"
        V[Photo Uploads]
        W[Excel Files]
        X[PDF Reports]
    end
    
    A --> F
    B --> G
    C --> H
    D --> I
    E --> G
    E --> H
    
    F --> M
    G --> K
    H --> K
    I --> K
    
    K --> O
    L --> K
    M --> O
    N --> O
    
    O --> P
    P --> Q
    Q --> R
    
    R --> S
    R --> T
    R --> U
    
    G --> V
    H --> W
    I --> X
```

### 7.2 MVC Architecture Flow

```mermaid
graph LR
    subgraph "View Layer"
        A[Templates]
        B[Forms]
        C[Tables]
        D[Charts]
    end
    
    subgraph "Controller Layer"
        E[Route Handling]
        F[Input Validation]
        G[Business Logic]
        H[Response Generation]
    end
    
    subgraph "Model Layer"
        I[Data Validation]
        J[Database Operations]
        K[Business Rules]
        L[Data Processing]
    end
    
    subgraph "External"
        M[User Input]
        N[Database]
        O[File System]
    end
    
    M --> E
    E --> F
    F --> G
    G --> H
    H --> A
    
    G --> I
    I --> J
    J --> K
    K --> L
    L --> N
    
    A --> B
    B --> C
    C --> D
    
    J --> O
```

## 8. Security Architecture

### 8.1 Authentication & Authorization Flow

```mermaid
graph TD
    A[User Request] --> B{Session Valid?}
    B -->|No| C[Redirect to Login]
    B -->|Yes| D{User Level Check}
    
    C --> E[Login Form]
    E --> F[Credential Validation]
    F --> G{Valid Credentials?}
    
    G -->|No| H[Show Error]
    G -->|Yes| I[Create Session]
    H --> E
    I --> D
    
    D --> J{Admin Level?}
    D --> K{Teacher Level?}
    D --> L{Student Level?}
    
    J -->|Yes| M[Full Access]
    K -->|Yes| N[Teacher Access]
    L -->|Yes| O[Student Access]
    
    J -->|No| P[Access Denied]
    K -->|No| P
    L -->|No| P
    
    M --> Q[Process Request]
    N --> Q
    O --> Q
    P --> R[Error Page]
    Q --> S[Generate Response]
```

## 9. Data Flow Diagram

### 9.1 Level 0 - Context Diagram

```mermaid
graph TD
    A[Administrator] --> B[Sistem Informasi Sekolah]
    C[Guru] --> B
    D[Siswa] --> B
    B --> A
    B --> C
    B --> D
    B --> E[(Database)]
    E --> B
```

### 9.2 Level 1 - Main Processes

```mermaid
graph TD
    A[User Input] --> B[1.0 Authentication]
    B --> C[2.0 User Management]
    B --> D[3.0 Academic Management]
    B --> E[4.0 Grade Management]
    B --> F[5.0 Report Generation]
    
    C --> G[(User Data)]
    D --> H[(Academic Data)]
    E --> I[(Grade Data)]
    F --> J[Reports]
    
    G --> C
    H --> D
    I --> E
```

## 10. Deployment Architecture

### 10.1 Deployment Diagram

```mermaid
graph TB
    subgraph "Client Tier"
        A[Web Browser]
        B[Admin PC]
        C[Teacher PC]
        D[Student PC/Mobile]
    end
    
    subgraph "Web Server Tier"
        E[Apache/Nginx Server]
        F[PHP Runtime]
        G[CodeIgniter Framework]
    end
    
    subgraph "Application Tier"
        H[SIS Application]
        I[File Upload Handler]
        J[Session Manager]
    end
    
    subgraph "Database Tier"
        K[(MySQL Database)]
        L[Backup System]
    end
    
    A --> E
    B --> E
    C --> E
    D --> E
    
    E --> F
    F --> G
    G --> H
    
    H --> I
    H --> J
    H --> K
    
    K --> L
```

## 11. Kesimpulan Analisis

### 11.1 Kelebihan Sistem
1. **Arsitektur Terstruktur**: Menggunakan pola MVC yang jelas
2. **Multi-User Support**: Mendukung 4 level pengguna berbeda
3. **Comprehensive Features**: Mencakup semua aspek manajemen sekolah
4. **User-Friendly Interface**: AdminLTE template yang responsif
5. **Data Security**: Implementasi session management dan validation

### 11.2 Area Pengembangan
1. **Modern Framework**: Upgrade ke CodeIgniter 4 atau Laravel
2. **API Development**: Implementasi RESTful API
3. **Mobile App**: Pengembangan aplikasi mobile native
4. **Real-time Features**: Implementasi notification system
5. **Advanced Security**: Two-factor authentication, OAuth

### 11.3 Rekomendasi Teknis
1. **Database Optimization**: Indexing dan query optimization
2. **Caching System**: Implementasi Redis atau Memcached
3. **File Management**: Cloud storage integration
4. **Backup Strategy**: Automated backup dan disaster recovery
5. **Performance Monitoring**: Application performance monitoring tools

---

**Dokumen ini memberikan analisis komprehensif dari Sistem Informasi Sekolah dengan fokus pada arsitektur, alur kerja, dan interaksi antar komponen sistem.**