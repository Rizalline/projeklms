@extends('admin.layouts.app')
@section('title', 'Data Siswa')
@section('breadcrumb-parent', 'Tables')
@section('breadcrumb', 'Data Siswa')
@section('header-title', 'Data Siswa')

@section('content')
<div class="main-content"><div class="page-content">
@include('admin.datatable-content')
</div></div>
@endsection

@section('styles')
<link href="{{ asset('admin-assets/plugins/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin-assets/plugins/datatables/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin-assets/plugins/datatables/buttons.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin-assets/plugins/datatables/select.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('admin-assets/plugins/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
<style>
    .student-delete-modal .swal2-actions {
        gap: 0.75rem;
    }

    .student-delete-modal .swal2-actions .swal2-styled {
        margin: 0;
    }

    @media (max-width: 480px) {
        .student-delete-modal .swal2-actions {
            flex-direction: column-reverse;
        }

        .student-delete-modal .swal2-actions .swal2-styled {
            width: 100%;
        }
    }
</style>
@endsection

@section('plugin-scripts')
<script src="{{ asset('admin-assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/datatables/dataTables.bootstrap4.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/datatables/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/datatables/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/datatables/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/datatables/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/datatables/buttons.html5.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/datatables/buttons.flash.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/datatables/pdfmake.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/datatables/vfs_fonts.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/datatables/buttons.print.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/datatables/dataTables.select.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/datatables/dataTables.keyTable.min.js') }}"></script>
@endsection

@section('scripts')
<script>
    window.exportStudentPdf = @json($exportPdf ?? false);
    window.exportTarget = @json($exportTarget ?? 'enrollments');

    document.addEventListener('submit', function (event) {
        var form = event.target;

        if (!(form instanceof HTMLFormElement) || !form.classList.contains('student-delete-form')) {
            return;
        }

        event.preventDefault();

        Swal.fire({
            title: 'Hapus data siswa?',
            text: 'Data siswa ' + form.dataset.studentName + ' akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            reverseButtons: true,
            focusCancel: true,
            confirmButtonText: 'Ya, hapus siswa',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            customClass: {
                popup: 'student-delete-modal',
                confirmButton: 'btn btn-danger px-3',
                cancelButton: 'btn btn-secondary px-3'
            },
            buttonsStyling: false
        }).then(function (result) {
            if (result.value) {
                form.submit();
            }
        });
    });

    $(document).ready(function () {
        // teks tabel dalam bahasa Indonesia, ikon pagination sama seperti template
        var language = {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            emptyTable: 'Belum ada data',
            zeroRecords: 'Data tidak ditemukan',
            paginate: {
                previous: "<i class='mdi mdi-chevron-left'>",
                next: "<i class='mdi mdi-chevron-right'>"
            }
        };

        // Default Datatable
        var usersTable = $('#basic-datatable').DataTable({
            lengthChange: false,
            buttons: [{
                extend: 'pdfHtml5',
                title: 'Data Siswa EnglishPath',
                filename: 'data-siswa-englishpath',
                text: 'PDF',
                exportOptions: {
                    columns: ':not(:last-child)'
                }
            }],
            language: language,
            drawCallback: function () {
                $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
            }
        });

        usersTable.buttons().container()
            .appendTo('#basic-datatable_wrapper .col-md-6:eq(0)');

        // Buttons examples
        var table = $('#datatable-buttons').DataTable({
            lengthChange: false,
            buttons: [
                'copy',
                'print',
                {
                    extend: 'pdfHtml5',
                    title: 'Data Siswa EnglishPath',
                    filename: 'data-siswa-englishpath',
                    text: 'PDF'
                }
            ],
            language: language,
            drawCallback: function () {
                $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
            }
        });

        // Multi Selection Datatable
        $('#selection-datatable').DataTable({
            select: {
                style: 'multi'
            },
            language: language,
            drawCallback: function () {
                $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
            }
        });

        // Key Datatable
        $('#key-datatable').DataTable({
            keys: true,
            language: language,
            drawCallback: function () {
                $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
            }
        });

        table.buttons().container()
            .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');

        if (window.exportStudentPdf) {
            (window.exportTarget === 'users' ? usersTable : table).button('.buttons-pdf').trigger();
        }

        // Complex headers with column visibility Datatable
        $('#complex-header-datatable').DataTable({
            language: language,
            drawCallback: function () {
                $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
            },
            columnDefs: [{
                visible: false,
                targets: -1
            }]
        });

        // State Datatable
        $('#state-saving-datatable').DataTable({
            stateSave: true,
            language: language,
            drawCallback: function () {
                $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
            }
        });
    });
</script>
@endsection
