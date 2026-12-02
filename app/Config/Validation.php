<?php

namespace Config;

use App\Validation\CustomValidation;
use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Validation\StrictRules\CreditCardRules;
use CodeIgniter\Validation\StrictRules\FileRules;
use CodeIgniter\Validation\StrictRules\FormatRules;
use CodeIgniter\Validation\StrictRules\Rules;

class Validation extends BaseConfig
{
    // --------------------------------------------------------------------
    // Setup
    // --------------------------------------------------------------------

    /**
     * Stores the classes that contain the
     * rules that are available.
     *
     * @var list<string>
     */
    public array $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
        CustomValidation::class,
    ];

    /**
     * Specifies the views that are used to display the
     * errors.
     *
     * @var array<string, string>
     */
    public array $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

    // --------------------------------------------------------------------
    // Rules
    // --------------------------------------------------------------------

    // Validation rule for Member 
    public static $member = [
        'name'          => 'required|max_length[100]',
        'nim'           => 'required|numeric|exact_length[9]|is_unique[members.nim]',
        'class'         => 'required|alpha_numeric|max_length[6]',
        'majors'        => 'required|in_list[Teknik Informatika,Sistem Informasi,Manajemen Informatika,Komputerisasi Akuntansi]',
        'gender'        => 'required|in_list[Laki-Laki,Perempuan]',
        'birthplace'    => 'required|max_length[50]',
        'birthday'      => 'required|valid_date[Y-m-d]',
        'address'       => 'required',
        'phone'         => 'required|numeric|max_length[15]',
        'email'         => 'required|valid_email|max_length[50]',
        'photo'         => 'uploaded[photo]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]|max_size[photo,1024]',
    ];

    public static $member_errors = [
        'name' => [
            'required' => 'Nama harus diisi',
            'max_length' => 'Karakter terlalu banyak'
        ],
        'nim' => [
            'required' => 'NIM harus diisi',
            'numeric' => 'NIM tidak sesuai',
            'exact_length' => 'NIM terdiri dari 9 karakter',
            'is_unique' => 'NIM sudah terdaftar'
        ],
        'class' => [
            'required' => 'Kelas harus diisi',
            'alpha_numeric' => 'Kelas tidak sesuai',
            'max_length' => 'Karakter terlalu banyak'
        ],
        'majors' => [
            'required' => 'Jurusan harus dipilih',
            'in_list' => 'Jurusan tidak sesuai'
        ],
        'gender' => [
            'required' => 'Jenis kelamin harus dipilih',
            'in_list' => 'Jenis kelamin tidak sesuai'
        ],
        'birthplace' => [
            'required' => 'Tempat lahir harus diisi',
            'max_length' => 'Karakter terlalu banyak',
        ],
        'birthday' => [
            'required' => 'Tanggal lahir harus diisi',
            'valid_date' => 'Format tanggal lahir tidak sesuai',
        ],
        'address' => [
            'required' => 'Alamat harus diisi',
        ],
        'phone' => [
            'required' => 'No. telepon harus diisi',
            'numeric' => 'No. telepon tidak sesuai',
            'max_length' => 'Karakter terlalu banyak'
        ],
        'email' => [
            'required' => 'Email harus diisi',
            'valid_email' => 'Email tidak sesuai',
            'max_length' => 'Karakter terlalu banyak'
        ],
        'photo' => [
            'uploaded' => 'Upload foto terlebih dahulu',
            'max_size' => 'Ukuran gambar terlalu besar',
            'is_image' => 'Yang anda pilih bukan gambar',
            'mime_in' => 'Yang anda pilih bukan gambar'
        ],
    ];

    // Validation rule for Department
    public $department = ['name' => 'required|alpha_space|max_length[50]'];

    public static $department_errors = [
        'name' => [
            'required' => 'Nama departemen tidak boleh kosong',
            'alpha_space' => 'Nama departemen hanya boleh huruf',
            'max_length' => 'Karakter terlalu banyak'
        ],
    ];

    // Validation rule for Position
    public $position = [
        'name' => 'required|alpha_space|max_length[50]',
        'is_bph' => 'numeric|exact_length[1]',
        'is_only_one' => 'numeric|exact_length[1]',
    ];

    public static $position_errors = [
        'name' => [
            'required' => 'Nama jabatan tidak boleh kosong',
            'alpha_space' => 'Nama jabatan hanya boleh huruf',
            'max_length' => 'Karakter terlalu banyak'
        ],
    ];

    // Validation rule for Period
    public $period = ['period' => 'required|valid_date[Y/Y]'];

    public static $period_errors = [
        'period' => [
            'required' => 'Periode tidak boleh kosong',
            'valid_date' => 'Format periode tidak sesuai',
        ]
    ];

    // Validation rule for Management
    public static $management_errors = [
        'member_id' => [
            'required' => 'Anggota tidak boleh kosong',
            'is_member_exist' => 'Anggota sudah berada di kepengurusan'
        ],
        'position_id' => [
            'required' => 'Jabatan belum dipilih',
            'in_list' => 'Jabatan tidak sesuai',
            'is_position_exist' => 'Jabatan sudah terisi'
        ],
        'department_id' => [
            'required' => 'Departemen belum dipilih',
            'in_list' => 'Departemen tidak sesuai',
            'not_in_list' => 'Departemen tidak sesuai'
        ],
        'period_id' => [
            'required' => 'Periode belum dipilih',
            'is_exist' => 'Periode tidak sesuai'
        ],
    ];

    // Validation rule for Recruitment
    public $recruitment = [
        'open' => 'required|valid_date[Y-m-d\TH:i]|smaller[close]',
        'close' => 'required|valid_date[Y-m-d\TH:i]|greater[open]',
    ];

    public static $recruitment_errors = [
        'open' => [
            'required' => 'Mulai harus diisi',
            'valid_date' => 'Format tidak sesuai',
            'smaller' => 'Mulai tidak boleh lebih dari batas'
        ],
        'close' => [
            'required' => 'Batas harus diisi',
            'valid_date' => 'Format tidak sesuai',
            'greater' => 'Batas harus lebih lama dari mulai'
        ],
    ];

    // Validation rule for Registrar
    public static $registrar = [
        'recruitment_id'        => 'required',
        'name'                  => 'required|max_length[100]',
        'nim'                   => 'required|numeric|exact_length[9]|is_unique[members.nim]|is_registered[]',
        'class'                 => 'required|alpha_numeric|max_length[6]',
        'majors'                => 'required|in_list[Teknik Informatika,Sistem Informasi,Manajemen Informatika,Komputerisasi Akuntansi]',
        'gender'                => 'required|in_list[Laki-Laki,Perempuan]',
        'birthplace'            => 'required|max_length[50]',
        'birthday'              => 'required|valid_date[Y-m-d]',
        'address'               => 'required',
        'phone'                 => 'required|numeric|max_length[15]',
        'email'                 => 'required|valid_email|max_length[50]',
        'talent'                => 'required',
        'reason'                => 'required',
        'interested_department' => 'required',
        'photo'                 => 'uploaded[photo]|max_size[photo,1024]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]',
        'moriest'               => 'uploaded[moriest]|max_size[moriest,1024]|mime_in[moriest,image/jpg,image/jpeg,image/png,application/pdf]',
        'amt'                   => 'uploaded[amt]|max_size[amt,1024]|mime_in[amt,image/jpg,image/jpeg,image/png,application/pdf]',
        'lkm'                   => 'uploaded[lkm]|max_size[lkm,1024]|mime_in[lkm,image/jpg,image/jpeg,image/png,application/pdf]',
    ];

    public static $registrar_errors = [
        'recruitment_id' => [
            'required' => 'Recruitment harus diisi',
        ],
        'name' => [
            'required' => 'Nama harus diisi',
            'max_length' => 'Karakter terlalu banyak'
        ],
        'nim' => [
            'required' => 'NIM harus diisi',
            'numeric' => 'NIM tidak sesuai',
            'exact_length' => 'NIM terdiri dari 9 karakter',
            'is_registered' => 'NIM sudah terdaftar',
            'is_unique' => 'NIM sudah terdaftar',
        ],
        'class' => [
            'required' => 'Kelas harus diisi',
            'alpha_numeric' => 'Kelas tidak sesuai',
            'max_length' => 'Karakter terlalu banyak'
        ],
        'majors' => [
            'required' => 'Jurusan harus dipilih',
            'in_list' => 'Jurusan tidak sesuai'
        ],
        'gender' => [
            'required' => 'Jenis kelamin harus dipilih',
            'in_list' => 'Jenis kelamin tidak sesuai'
        ],
        'birthplace' => [
            'required' => 'Tempat lahir harus diisi',
            'max_length' => 'Karakter terlalu banyak',
        ],
        'birthday' => [
            'required' => 'Tanggal lahir harus diisi',
            'valid_date' => 'Format tanggal lahir tidak sesuai',
        ],
        'address' => [
            'required' => 'Alamat harus diisi',
        ],
        'phone' => [
            'required' => 'No. handphone harus diisi',
            'numeric' => 'No. handphone tidak sesuai',
            'max_length' => 'Karakter terlalu banyak'
        ],
        'email' => [
            'required' => 'Email harus diisi',
            'valid_email' => 'Email tidak sesuai',
            'max_length' => 'Karakter terlalu banyak'
        ],
        'talent' => [
            'required' => 'Bakat harus diisi',
        ],
        'reason' => [
            'required' => 'Motivasi harus diisi',
        ],
        'interested_department' => [
            'required' => 'Minat departemen harus dipilih',
        ],
        'photo' => [
            'uploaded' => 'Upload foto terlebih dahulu',
            'max_size' => 'Ukuran file terlalu besar',
            'is_image' => 'Yang anda pilih bukan gambar',
            'mime_in' => 'Yang anda pilih bukan gambar'
        ],
        'moriest' => [
            'uploaded' => 'Upload file terlebih dahulu',
            'max_size' => 'Ukuran file terlalu besar',
            'mime_in' => 'Ekstensi file tidak valid'
        ],
        'amt' => [
            'uploaded' => 'Upload file terlebih dahulu',
            'max_size' => 'Ukuran file terlalu besar',
            'mime_in' => 'Ekstensi file tidak valid'
        ],
        'lkm' => [
            'uploaded' => 'Upload file terlebih dahulu',
            'max_size' => 'Ukuran file terlalu besar',
            'mime_in' => 'Ekstensi file tidak valid'
        ],
    ];

    // Validation rule for Profile
    public $profile = [
        'phone'         => 'required|numeric|max_length[15]',
        'email'         => 'required|valid_email|max_length[50]',
        'instagram'     => 'required',
        'hero'          => 'max_size[hero,5120]|is_image[hero]|mime_in[hero,image/jpg,image/jpeg,image/png]',
        'logo'          => 'max_size[logo,1024]|is_image[logo]|mime_in[logo,image/jpg,image/jpeg,image/png]',
    ];

    public static $profile_errors = [
        'phone'         => [
            'required'      => 'No. Telepon harus diisi',
            'numeric'       => 'No. Telepon tidak sesuai',
            'max_length'    => 'Karakter terlalu banyak'
        ],
        'instagram'     => ['required' => 'Instagram harus diisi'],
        'email'         => [
            'required'      => 'Email harus diisi',
            'valid_email'   => 'Email tidak sesuai',
            'max_length'    => 'Karakter terlalu banyak'
        ],
        'hero' => [
            'max_size' => 'Ukuran file terlalu besar',
            'is_image' => 'Yang anda pilih bukan gambar',
            'mime_in' => 'Yang anda pilih bukan gambar'
        ],
        'logo' => [
            'max_size' => 'Ukuran file terlalu besar',
            'is_image' => 'Yang anda pilih bukan gambar',
            'mime_in' => 'Yang anda pilih bukan gambar'
        ],
    ];

    // Validation rule for User
    public static $user = [
        'username' => 'required|is_unique[users.username]',
        'repeat_password' => 'matches[new_password]'
    ];

    public static $user_errors = [
        'username' => [
            'required' => 'Username harus diisi',
            'is_unique'=> 'Username sudah terdaftar'
        ],
        'repeat_password' => [
            'matches' => 'Konfirmasi password tidak sesuai',
        ],
    ];

    // Validation rule for Gallery
    public static $gallery = [
        'image' => 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]',
        'department' => 'required',
        'description' => 'required',
    ];

    public static $gallery_errors = [
        'image' => [
            'uploaded' => 'Upload foto terlebih dahulu',
            'max_size' => 'Ukuran file terlalu besar',
            'is_image' => 'Yang anda pilih bukan gambar',
            'mime_in' => 'Yang anda pilih bukan gambar'
        ],
        'department' => ['required' => 'Department harus diisi'],
        'description' => ['required' => 'Deskripsi harus diisi'],
    ];
}
