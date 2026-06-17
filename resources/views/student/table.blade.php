<div class="page-heading">
    <h1 class="h3 mb-0 text-gray-800">Data Siswa</h1>
    <a href="{{ url('/student/add') }}" class="btn btn-primary shadow-sm">Tambah</a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tabel Data Siswa</h6>
    </div>

    <div class="card-body">
        @if(session('notifikasi'))
            <div class="alert alert-{{ session('type') }}" role="alert">
                {{ session('notifikasi') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Prodi</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($students as $index => $data)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $data->nim }}</td>
                            <td>{{ $data->nama }}</td>
                            <td>{{ $data->email }}</td>
                            <td>{{ $data->prodi }}</td>
                            <td class="text-center">
                                @if(!empty($data->foto))
                                    <img class="img-fluid img-thumbnail"
                                         src="{{ asset('storage/' . $data->foto) }}"
                                         alt="Foto {{ $data->nama }}"
                                         style="max-width: 130px;">
                                @else
                                    <span class="text-muted">Tidak ada foto</span>
                                @endif
                            </td>
                            <td class="text-center" style="min-width: 140px;">
                                <a href="{{ url('/student/edit/' . $data->nim) }}" class="btn btn-sm btn-warning mb-1">Edit</a>

                                <form action="{{ url('/student/delete/' . $data->nim) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Yakin mau hapus data ini?')">Hapus</button>
                                </form>

                                @if(!empty($data->foto))
                                    <br>
                                    <a href="{{ url('/student/download/' . $data->nim) }}" class="btn btn-sm btn-primary mb-1">Download</a>
                                    <a href="{{ url('/student/preview/' . $data->nim) }}" target="_blank" class="btn btn-sm btn-info mb-1">Preview</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data untuk ditampilkan!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
