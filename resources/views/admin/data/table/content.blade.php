
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Data Siswa</h4>
                                    <p class="card-subtitle mb-4">
                                        Lihat, ubah, dan kelola akun siswa yang terdaftar di EnglishPath.
                                    </p>

                                    @if (session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            {{ session('success') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif
                                    @if (session('error'))
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            {{ session('error') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif

                                    <table id="basic-datatable" class="table dt-responsive nowrap">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>Email</th>
                                                <th>Nomor HP/WhatsApp</th>
                                                <th>Tanggal Daftar Akun</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($users ?? [] as $user)
                                            <tr>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $user->phone ?: '-' }}</td>
                                                <td>{{ $user->created_at->format('Y/m/d') }}</td>
                                                <td>
                                                    <a href="{{ route('admin.students.show', $user) }}" class="btn btn-sm btn-info">
                                                        <i class="mdi mdi-eye"></i> Lihat
                                                    </a>
                                                    <a href="{{ route('admin.students.edit', $user) }}" class="btn btn-sm btn-primary">
                                                        <i class="mdi mdi-pencil"></i> Edit
                                                    </a>
                                                    <form action="{{ route('admin.students.destroy', $user) }}" method="POST" class="d-inline student-delete-form" data-student-name="{{ $user->name }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="mdi mdi-delete"></i> Hapus
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                </div> <!-- end card body-->
                            </div> <!-- end card -->
                        </div><!-- end col-->
                    </div>
                    <!-- end row-->

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Pendaftaran Kursus</h4>
                                    <p class="card-subtitle mb-4">
                                        Salin, unduh CSV, atau cetak daftar siswa dan kursus yang diikuti.
                                    </p>

                                    <table id="datatable-buttons" class="table table-striped dt-responsive nowrap">
                                        <thead>
                                            <tr>
                                                <th>Siswa</th>
                                                <th>Email</th>
                                                <th>Kursus</th>
                                                <th>Level</th>
                                                <th>Kategori</th>
                                                <th>Tanggal Daftar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($enrollments ?? [] as $enrollment)
                                            <tr>
                                                <td>{{ $enrollment->user->name }}</td>
                                                <td>{{ $enrollment->user->email }}</td>
                                                <td>{{ $enrollment->course->title }}</td>
                                                <td>{{ $enrollment->course->level }}</td>
                                                <td>{{ $enrollment->course->category->name }}</td>
                                                <td>{{ $enrollment->enrolled_at->format('Y/m/d') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                </div> <!-- end card body-->
                            </div> <!-- end card -->
                        </div><!-- end col-->
                    </div>
                    <!-- end row-->

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Simpan Status Tabel</h4>
                                    <p class="card-subtitle mb-4">
                                        Halaman, urutan, dan pencarian terakhir akan diingat saat halaman dimuat ulang.
                                    </p>

                                    <table id="state-saving-datatable" class="table activate-select dt-responsive nowrap">
                                        <thead>
                                            <tr>
                                                <th>Siswa</th>
                                                <th>Email</th>
                                                <th>Kursus</th>
                                                <th>Level</th>
                                                <th>Kategori</th>
                                                <th>Tanggal Daftar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($enrollments ?? [] as $enrollment)
                                            <tr>
                                                <td>{{ $enrollment->user->name }}</td>
                                                <td>{{ $enrollment->user->email }}</td>
                                                <td>{{ $enrollment->course->title }}</td>
                                                <td>{{ $enrollment->course->level }}</td>
                                                <td>{{ $enrollment->course->category->name }}</td>
                                                <td>{{ $enrollment->enrolled_at->format('Y/m/d') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                </div> <!-- end card body-->
                            </div> <!-- end card -->
                        </div><!-- end col-->
                    </div>
                    <!-- end row-->

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Pilih Banyak Baris</h4>
                                    <p class="card-subtitle mb-4">
                                        Klik beberapa baris untuk memilih lebih dari satu data sekaligus.
                                    </p>

                                    <table id="selection-datatable" class="table dt-responsive nowrap">
                                        <thead>
                                            <tr>
                                                <th>Siswa</th>
                                                <th>Email</th>
                                                <th>Kursus</th>
                                                <th>Level</th>
                                                <th>Kategori</th>
                                                <th>Tanggal Daftar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($enrollments ?? [] as $enrollment)
                                            <tr>
                                                <td>{{ $enrollment->user->name }}</td>
                                                <td>{{ $enrollment->user->email }}</td>
                                                <td>{{ $enrollment->course->title }}</td>
                                                <td>{{ $enrollment->course->level }}</td>
                                                <td>{{ $enrollment->course->category->name }}</td>
                                                <td>{{ $enrollment->enrolled_at->format('Y/m/d') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                </div> <!-- end card body-->
                            </div> <!-- end card -->
                        </div><!-- end col-->
                    </div>
                    <!-- end row-->

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Navigasi Keyboard</h4>
                                    <p class="card-subtitle mb-4">
                                        Gunakan tombol panah pada keyboard untuk berpindah antar sel, seperti di Excel.
                                    </p>

                                    <table id="key-datatable" class="table dt-responsive nowrap">
                                        <thead>
                                            <tr>
                                                <th>Siswa</th>
                                                <th>Email</th>
                                                <th>Kursus</th>
                                                <th>Level</th>
                                                <th>Kategori</th>
                                                <th>Tanggal Daftar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($enrollments ?? [] as $enrollment)
                                            <tr>
                                                <td>{{ $enrollment->user->name }}</td>
                                                <td>{{ $enrollment->user->email }}</td>
                                                <td>{{ $enrollment->course->title }}</td>
                                                <td>{{ $enrollment->course->level }}</td>
                                                <td>{{ $enrollment->course->category->name }}</td>
                                                <td>{{ $enrollment->enrolled_at->format('Y/m/d') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                </div> <!-- end card body-->
                            </div> <!-- end card -->
                        </div><!-- end col-->
                    </div>
                    <!-- end row-->

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Header Berkelompok</h4>
                                    <p class="card-subtitle mb-4">
                                        Kolom dikelompokkan berdasarkan jenis informasi menggunakan <code>colspan</code> / <code>rowspan</code>.
                                    </p>

                                    <table id="complex-header-datatable" class="table dt-responsive nowrap">
                                        <thead class="thead-light">
                                            <tr>
                                                <th rowspan="2" class="align-middle">Siswa</th>
                                                <th colspan="2">Informasi Kursus</th>
                                                <th colspan="3">Informasi Siswa</th>
                                            </tr>
                                            <tr>
                                                <th>Kursus</th>
                                                <th>Level</th>
                                                <th>Kategori</th>
                                                <th>Tanggal Daftar</th>
                                                <th>Email</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($enrollments ?? [] as $enrollment)
                                            <tr>
                                                <td>{{ $enrollment->user->name }}</td>
                                                <td>{{ $enrollment->course->title }}</td>
                                                <td>{{ $enrollment->course->level }}</td>
                                                <td>{{ $enrollment->course->category->name }}</td>
                                                <td>{{ $enrollment->enrolled_at->format('Y/m/d') }}</td>
                                                <td>{{ $enrollment->user->email }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>Siswa</th>
                                                <th>Kursus</th>
                                                <th>Level</th>
                                                <th>Kategori</th>
                                                <th>Tanggal Daftar</th>
                                                <th>Email</th>
                                            </tr>
                                        </tfoot>
                                    </table>

                                </div> <!-- end card body-->
                            </div> <!-- end card -->
                        </div><!-- end col-->
                    </div>
                    <!-- end row-->

                </div> <!-- container-fluid -->
