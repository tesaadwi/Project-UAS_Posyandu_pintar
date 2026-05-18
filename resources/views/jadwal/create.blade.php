<x-app-layout>

<div class="p-6">

    <div class="bg-white p-6 rounded-2xl shadow-md">

        <form action="{{ route('kader.jadwal.store') }}"
              method="POST"
              class="space-y-4">

            @csrf

            <!-- BALITA -->
            <div>
                <label class="block font-medium mb-1">Pilih Balita</label>

                <select name="balita_id"
                        class="w-full border rounded-lg p-2">

                    @foreach($balitas as $b)
                        <option value="{{ $b->id }}">{{ $b->nama }}</option>
                    @endforeach

                </select>
            </div>

            <!-- JENIS -->
            <div>
                <label class="block font-medium mb-1">Jenis Imunisasi</label>
                <input type="text" name="jenis_imunisasi"
                       class="w-full border p-2 rounded-lg">
            </div>

            <!-- TANGGAL -->
            <div>
                <label class="block font-medium mb-1">Tanggal</label>
                <input type="date" name="tanggal_jadwal"
                       class="w-full border p-2 rounded-lg">
            </div>

            <button class="bg-green-600 text-white px-4 py-2 rounded-lg">
                Simpan
            </button>

        </form>

    </div>

</div>

</x-app-layout>