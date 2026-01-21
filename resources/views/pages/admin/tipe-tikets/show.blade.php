<x-layouts.admin title="Detail Tipe Tiket">

    <div class="container mx-auto p-10">
        <div class="mb-6">
            <h1 class="text-3xl font-semibold">Detail Tipe Tiket</h1>
        </div>

        <div class="rounded-box bg-white p-8 shadow-md max-w-md">
            <div class="form-control w-full mb-6">
                <label class="label mb-2">
                    <span class="label-text font-semibold">Nama Tipe Tiket</span>
                </label>
                <div class="p-3 bg-gray-100 rounded">
                    {{ $tipeTiket->nama }}
                </div>
            </div>

            <div class="form-control w-full mb-6">
                <label class="label mb-2">
                    <span class="label-text font-semibold">Dibuat pada</span>
                </label>
                <div class="p-3 bg-gray-100 rounded">
                    {{ $tipeTiket->created_at->format('d-m-Y H:i') }}
                </div>
            </div>

            <div class="flex gap-4">
                <a href="{{ route('admin.tipe-tikets.edit', $tipeTiket) }}" class="btn btn-primary flex-1">Edit</a>
                <a href="{{ route('admin.tipe-tikets.index') }}" class="btn btn-outline flex-1">Kembali</a>
            </div>
        </div>
    </div>

</x-layouts.admin>
