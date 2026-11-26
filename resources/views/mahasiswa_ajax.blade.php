<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistem Informasi Akademik | Data Mahasiswa</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        /* Custom Styling untuk tampilan Corporate/Enterprise */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            color: #333;
        }
        .navbar-custom {
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            background: #ffffff;
        }
        .table-custom th {
            font-weight: 600;
            color: #6c757d;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e9ecef;
            background-color: transparent;
        }
        .table-custom td {
            vertical-align: middle;
            border-bottom: 1px solid #f0f0f0;
            color: #495057;
        }
        .table-custom tbody tr:hover {
            background-color: #f8f9fa;
            transition: background-color 0.2s ease;
        }
        .btn-primary-custom {
            background-color: #0d6efd;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-primary-custom:hover {
            background-color: #0b5ed7;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
        }
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 10px 15px;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
        .action-btn {
            border-radius: 6px;
            padding: 5px 12px;
            font-size: 0.85rem;
            transition: all 0.2s;
        }
        .badge-semester {
            background-color: #e0f2fe;
            color: #0284c7;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<!-- Navbar Atas -->
<nav class="navbar navbar-expand-lg navbar-custom mb-4 py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#">
            <i class="bi bi-mortarboard-fill me-2"></i>UNPAM Academic
        </a>
        <div class="d-flex align-items-center">
            <span class="text-muted me-3 d-none d-md-inline">Halo, Administrator</span>
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                <i class="bi bi-person-fill"></i>
            </div>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #212529;">Data Mahasiswa</h3>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Manajemen data akademik mahasiswa terintegrasi API</p>
        </div>
        <button class="btn btn-primary-custom text-white" id="btnTambah" data-bs-toggle="modal" data-bs-target="#mahasiswaModal">
            <i class="bi bi-plus-lg me-2"></i>Tambah Data
        </button>
    </div>

    <!-- Card Tabel -->
    <div class="card card-custom p-4">
        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">NIM</th>
                        <th width="25%">Nama Lengkap</th>
                        <th width="20%">Jurusan</th>
                        <th width="10%">Semester</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelMahasiswa">
                    <!-- Data akan diisi oleh AJAX -->
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <div class="spinner-border spinner-border-sm me-2" role="status"></div> Memuat data...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form (Create & Update) -->
<div class="modal fade" id="mahasiswaModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="modalLabel">Form Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="mahasiswaForm">
                <div class="modal-body pt-3">
                    <input type="hidden" id="mahasiswa_id" name="id">
                    <input type="hidden" id="method" name="_method" value="POST">
                    
                    <div class="mb-3">
                        <label for="nim" class="form-label text-muted fw-medium">NIM <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nim" name="nim" placeholder="Contoh: 221011450001" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nama" class="form-label text-muted fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label for="jurusan" class="form-label text-muted fw-medium">Jurusan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="jurusan" name="jurusan" placeholder="Contoh: Teknik Informatika" required>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label for="semester" class="form-label text-muted fw-medium">Semester <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="semester" name="semester" placeholder="Contoh: 4" required min="1" max="14">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light fw-medium" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom text-white" id="btnSimpan">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Setup CSRF Token
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // ==========================================
    // 1. FUNGSI READ (GET)
    // ==========================================
    function loadData() {
        $.ajax({
            url: '/api/mahasiswa',
            type: 'GET',
            dataType: 'JSON',
            success: function(response) {
                let rows = '';
                let data = response.data ? response.data : response; 
                
                if(data.length === 0) {
                    $('#tabelMahasiswa').html('<tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data mahasiswa.</td></tr>');
                    return;
                }

                $.each(data, function(index, item) {
                    rows += `<tr>
                        <td>${index + 1}</td>
                        <td class="fw-medium">${item.nim}</td>
                        <td>${item.nama}</td>
                        <td class="text-muted">${item.jurusan}</td>
                        <td><span class="badge-semester">Smtr ${item.semester}</span></td>
                        <td class="text-center">
                            <button class="btn btn-outline-warning btn-sm action-btn btnEdit me-1" data-id="${item.id}">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                            <button class="btn btn-outline-danger btn-sm action-btn btnHapus" data-id="${item.id}">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>`;
                });
                $('#tabelMahasiswa').html(rows);
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                Swal.fire('Error', 'Gagal mengambil data dari API', 'error');
            }
        });
    }

    loadData(); 

    // ==========================================
    // 2. FUNGSI CREATE (Buka Modal Tambah)
    // ==========================================
    $('#btnTambah').click(function() {
        $('#mahasiswaForm')[0].reset();
        $('#method').val('POST');
        $('#mahasiswa_id').val('');
        $('#modalLabel').text('Tambah Data Mahasiswa');
    });

    // ==========================================
    // 3. FUNGSI UPDATE (Ambil Data by ID)
    // ==========================================
    $(document).on('click', '.btnEdit', function() {
        let id = $(this).data('id');
        
        // Tampilkan loading pada tombol edit
        $(this).html('<span class="spinner-border spinner-border-sm"></span>');

        $.ajax({
            url: `/api/mahasiswa/${id}`,
            type: 'GET',
            success: function(response) {
                let data = response.data ? response.data : response;
                
                $('#modalLabel').text('Edit Data Mahasiswa');
                $('#mahasiswa_id').val(data.id);
                $('#nim').val(data.nim);
                $('#nama').val(data.nama);
                $('#jurusan').val(data.jurusan);
                $('#semester').val(data.semester);
                
                $('#method').val('PUT'); 
                $('#mahasiswaModal').modal('show');
                loadData(); // Reload untuk mereset tombol edit
            },
            error: function() {
                Swal.fire('Error', 'Gagal mengambil detail data', 'error');
                loadData();
            }
        });
    });

    // ==========================================
    // 4. PROSES SIMPAN (POST / PUT)
    // ==========================================
    $('#mahasiswaForm').submit(function(e) {
        e.preventDefault();
        
        let id = $('#mahasiswa_id').val();
        let method = $('#method').val();
        let url = method === 'POST' ? '/api/mahasiswa' : `/api/mahasiswa/${id}`;
        let formData = new FormData(this); 

        // Ubah tombol jadi loading
        let originalText = $('#btnSimpan').html();
        $('#btnSimpan').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...');

        $.ajax({
            url: url,
            type: 'POST', 
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#mahasiswaModal').modal('hide');
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data mahasiswa berhasil disimpan.',
                    showConfirmButton: false,
                    timer: 1500
                });
                loadData(); 
            },
            error: function(xhr) {
                if(xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMsg = '<ul class="text-start mb-0" style="font-size: 0.9rem;">';
                    $.each(errors, function(key, value) {
                        errorMsg += `<li>${value[0]}</li>`;
                    });
                    errorMsg += '</ul>';
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        html: errorMsg
                    });
                } else {
                    Swal.fire('Error', 'Terjadi kesalahan pada server.', 'error');
                }
            },
            complete: function() {
                // Kembalikan tombol ke semula
                $('#btnSimpan').prop('disabled', false).html(originalText);
            }
        });
    });

    // ==========================================
    // 5. FUNGSI DELETE
    // ==========================================
    $(document).on('click', '.btnHapus', function() {
        let id = $(this).data('id');
        
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: "Data mahasiswa ini akan dihapus secara permanen. Lanjutkan?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/api/mahasiswa/${id}`,
                    type: 'POST', 
                    data: {
                        _method: 'DELETE'
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Data berhasil dihapus.',
                            showConfirmButton: false,
                            timer: 1500
                        });
                        loadData(); 
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'Gagal menghapus data dari server.', 'error');
                    }
                });
            }
        });
    });
});
</script>
</body>
</html>