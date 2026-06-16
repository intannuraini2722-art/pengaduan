<!-- Modal -->
<div class="modal fade" id="editPelapor{{ $item->id_pelapor }}">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Pelapor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>
            <form action="{{ route('admin2.pelapor.update', $item->id_pelapor) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Nama </label>
                        <input type="text" name="nama" class="form-control" value="{{ $item->nama }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Lokasi </label>
                        <input type="text" class="form-control" id="nama_lokasi"  value="{{$item->nama_lokasi}}" readonly>
                        <input type="hidden" name="id_lokasi" id="id_lokasi" value="{{ $item->id_lokasi }}">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">No Telp</label>
                        <input type="number" name="no_hp" class="form-control" value="{{ $item->no_hp }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="{{ $item->username }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Password <small class="text-muted">(Kosongkan jika tidak ingin diubah)</small></label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password baru jika ingin mengubah">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>