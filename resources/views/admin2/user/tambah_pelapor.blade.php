<!-- Modal -->
<div class="modal fade" id="modalPelapor">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pelapor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>
            </div>
            <form action="{{Route('admin2.pelapor.store')}}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Nama </label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Lokasi</label>
                        <select class="form-select " id="id_lokasi" name="id_lokasi" required>
                            <option value="" selected disabled>---Pilih Lokasi---</option>
                            @foreach ($lokasi as $l )
                                <option value="{{$l->id_lokasi}}">{{$l->nama_lokasi}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label class="form-label">No Telp</label>
                        <input type="number" name="no_hp" class="form-control" placeholder="Masukkan No Telp" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Password</label>
                        <input type="text" name="password" class="form-control" placeholder="Masukkan password" required>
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