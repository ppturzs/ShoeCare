<x-admin-layout header="Edit Pelanggan">

    <div class="max-w-2xl mx-auto">
        <div class="rounded-xl bg-white p-8 shadow">

            @if($errors->any())
                <div class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700 border border-red-200">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pelanggan.update', $pelanggan) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')
                @include('pelanggan._form')

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="rounded-md bg-[#0f2d52] px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800 transition">
                        Perbarui
                    </button>
                    <a href="{{ route('pelanggan.index') }}"
                       class="rounded-md bg-gray-100 px-5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-admin-layout>