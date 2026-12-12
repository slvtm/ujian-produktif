<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Profil Saya</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium">Nama</label>
                            <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" class="w-full border rounded px-3 py-2" required>
                            @error('nama') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Username</label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}" class="w-full border rounded px-3 py-2" required>
                            @error('username') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium">NIS/NIP</label>
                            <input type="text" name="nis_nip" value="{{ old('nis_nip', $user->nis_nip) }}" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Telepon</label>
                            <input type="text" name="telepon" value="{{ old('telepon', $user->telepon) }}" class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Alamat</label>
                            <textarea name="alamat" class="w-full border rounded px-3 py-2">{{ old('alamat', $user->alamat) }}</textarea>
                        </div>
                    </div>
                    <div class="mt-6">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>