<form method="post" action="" enctype="multipart/form-data">
    <div class="form-group row">
        <label for="nama_tamu" class="col-sm-3 col-form-label">Nama Tamu</label>
        <div class="col-sm-8">
            <input type="text" class="form-control" id="nama_tamu" name="nama_tamu" required>
        </div>
    </div>

    <div class="form-group row">
        <label for="alamat" class="col-sm-3 col-form-label">Alamat</label>
        <div class="col-sm-8">
            <input type="text" class="form-control" id="alamat" name="alamat" required>
        </div>
    </div>

    <div class="form-group row">
        <label for="no_hp" class="col-sm-3 col-form-label">No. Telp/HP</label>
        <div class="col-sm-8">
            <input type="text" class="form-control" id="no_hp" name="no_hp" required>
        </div>
    </div>

    <div class="form-group row">
        <label for="bertemu" class="col-sm-3 col-form-label">Bertemu</label>
        <div class="col-sm-8">
            <input type="text" class="form-control" id="bertemu" name="bertemu" required>
        </div>
    </div>

    <div class="form-group row">
        <label for="kepentingan" class="col-sm-3 col-form-label">Kepentingan</label>
        <div class="col-sm-8">
            <input type="text" class="form-control" id="kepentingan" name="kepentingan" required>
        </div>
    </div>

    <div class="form-group row">
        <label for="gambar" class="col-sm-3 col-form-label">Unggah Foto</label>
        <div class="col-sm-8">
            <div class="custom-file">
                <input type="file" class="custom-file-input" id="gambar" name="gambar">
                <label class="custom-file-label" for="gambar">Choose file</label>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    </div>
</form>
