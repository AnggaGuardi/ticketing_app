<x-layouts.admin title="Edit Tipe Tiket">

    <div class="container mx-auto p-10">
        <div class="mb-6">
            <h1 class="text-3xl font-semibold">Edit Tipe Tiket</h1>
        </div>

        <div class="rounded-box bg-white p-8 shadow-md max-w-md">
            <form method="POST" action="{{ route('admin.tipe-tikets.update', $tipeTiket) }}">
                @csrf
                @method('PUT')

                <div class="form-control w-full mb-6">
                    <label class="label mb-2">
                        <span class="label-text font-semibold">Nama Tipe Tiket</span>
                    </label>
                    <input 
                        type="text" 
                        placeholder="Contoh: Reguler, VIP, Early Bird" 
                        class="input input-bordered w-full @error('nama') input-error @enderror" 
                        name="nama" 
                        value="{{ old('nama', $tipeTiket->nama) }}"
                        required 
                    />
                    @error('nama')
                        <span class="text-red-500 text-sm mt-2">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="btn btn-primary flex-1">Simpan</button>
                    <a href="{{ route('admin.tipe-tikets.index') }}" class="btn btn-outline flex-1">Batal</a>
                </div>
            </form>
        </div>
    </div>

</x-layouts.admin>
