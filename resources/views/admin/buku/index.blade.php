@extends('layouts.admin')
@section('title', 'Kelola Buku')

@section('content')
    <div class="card">
        {{-- Header + Tombol Tambah (Sejajar: Judul di Kiri, Tombol di Kanan) --}}
        <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 class="card-title" style="margin: 0;">📚 Daftar Buku</h3>
            <a href="{{ route('admin.buku.create') }}" class="btn-primary">+ Tambah Buku</a>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buku as $i => $b)
                        <tr>
                            <td>{{ $buku->firstItem() + $i }}</td>
                            <td><code>{{ $b->kode_buku }}</code></td>
                            <td><strong>{{ $b->judul }}</strong></td>
                            <td>{{ $b->pengarang }}</td>
                            <td>{{ $b->penerbit }}</td>
                            <td>{{ $b->tahun_terbit }}</td>
                            <td>
                                <span class="badge {{ $b->stok > 0 ? 'badge-green' : 'badge-red' }}">
                                    {{ $b->stok }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.buku.edit', $b) }}" class="btn-edit">Edit</a>
                                    <form action="{{ route('admin.buku.destroy', $b) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus buku ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" style="text-align:center; padding:30px; color:#9ca3af;">Belum ada buku</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">{{ $buku->links() }}</div>
    </div>
@endsection