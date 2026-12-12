@extends('layouts.admin')
@section('title', 'Kelola Anggota')

@section('content')
    <div class="card">
        {{-- Header + Tombol Tambah Anggota (Sejajar di Kanan Atas) --}}
        <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 class="card-title" style="margin: 0;">👥 Daftar Anggota</h3>
            <a href="{{ route('admin.anggota.create') }}" class="btn-primary">+ Tambah Anggota</a>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NISN</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($anggota as $i => $a)
                        <tr>
                            <td>{{ $anggota->firstItem() + $i }}</td>
                            <td><strong>{{ $a->nama }}</strong></td>
                            <td>{{ $a->nisn ?? '-' }}</td>
                            <td>{{ $a->email ?? '-' }}</td>
                            <td>{{ $a->telepon ?? '-' }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.anggota.edit', $a) }}" class="btn-edit">Edit</a>
                                    <form action="{{ route('admin.anggota.destroy', $a) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus anggota ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center; padding:30px; color:#9ca3af;">Belum ada anggota</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">{{ $anggota->links() }}</div>
    </div>
@endsection