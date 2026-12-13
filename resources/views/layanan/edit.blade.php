<x-admin-layout header="Manajemen Layanan">
    <div class="py-8">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl bg-white p-8 shadow">

                <form action="{{ route('layanan.update', $layanan) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    @include('layanan._form')

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit"
                                class="rounded-md bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-500 transition">
                            Perbarui
                        </button>
                        <a href="{{ route('layanan.index') }}"
                           class="rounded-md bg-gray-100 px-5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200 transition">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-admin-layout>