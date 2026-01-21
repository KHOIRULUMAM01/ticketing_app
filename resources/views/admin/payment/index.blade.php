<x-layouts.admin title="Manajemen Tipe Pembayaran">

    @if (session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

    <div class="container mx-auto p-8">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-semibold">Tipe Pembayaran</h1>
            <button class="btn btn-primary" onclick="add_modal.showModal()">Tambah Tipe</button>
        </div>

        <div class="bg-white shadow p-6 rounded-lg">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Tipe Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($paymentTypes as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $p->name }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning"
                                    data-id="{{ $p->id }}"
                                    data-name="{{ $p->name }}"
                                    onclick="openEditModal(this)">Edit</button>

                                <button class="btn btn-sm btn-error text-white"
                                    data-id="{{ $p->id }}"
                                    onclick="openDeleteModal(this)">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH -->
    <dialog id="add_modal" class="modal">
        <div class="modal-box">
            <h3 class="font-bold mb-4">Tambah Tipe Pembayaran</h3>
            <form method="POST" action="{{ route('admin.payment-types.store') }}">
                @csrf
                <input type="text" name="name" class="input input-bordered w-full mb-4"
                       placeholder="Contoh: QRIS, Transfer Bank, E-Wallet" required>
                <div class="modal-action">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                    <button class="btn" onclick="add_modal.close()">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    <!-- MODAL EDIT -->
    <dialog id="edit_modal" class="modal">
        <div class="modal-box">
            <h3 class="font-bold mb-4">Edit Tipe Pembayaran</h3>
            <form id="edit_form" method="POST">
                @csrf @method('PUT')
                <input type="text" name="name" id="edit_name" class="input input-bordered w-full mb-4" required>
                <div class="modal-action">
                    <button class="btn btn-primary">Update</button>
                    <button class="btn" onclick="edit_modal.close()">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    <!-- MODAL HAPUS -->
    <dialog id="delete_modal" class="modal">
        <div class="modal-box">
            <h3 class="font-bold text-red-600 mb-4">Hapus Tipe Pembayaran</h3>
            <p>Yakin ingin menghapus tipe pembayaran ini?</p>
            <form id="delete_form" method="POST">
                @csrf @method('DELETE')
                <div class="modal-action">
                    <button class="btn btn-error text-white">Hapus</button>
                    <button class="btn" onclick="delete_modal.close()">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    <script>
        function openEditModal(btn) {
            document.getElementById("edit_name").value = btn.dataset.name;
            document.getElementById("edit_form").action = `/admin/payment-types/${btn.dataset.id}`;
            edit_modal.showModal();
        }

        function openDeleteModal(btn) {
            document.getElementById("delete_form").action = `/admin/payment-types/${btn.dataset.id}`;
            delete_modal.showModal();
        }
    </script>

</x-layouts.admin>
