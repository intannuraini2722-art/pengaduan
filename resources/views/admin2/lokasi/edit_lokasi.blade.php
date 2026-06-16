<!-- Modal -->
<div class="modal fade" id="editLokasi{{ $item->id_lokasi }}">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Lokasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>
            <form action="{{ route('admin2.lokasi.update', $item->id_lokasi)}}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Nama Sekolah/B3</label>
                        <input type="text" name="nama_lokasi" value="{{ $item->nama_lokasi}}" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat" value="{{ $item->alamat}}" class="form-control" required>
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