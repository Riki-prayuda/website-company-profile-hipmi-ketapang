<x-backend>
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-md-12">

                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Tambah Data Struktur Organisasi</h3>
                    </div>

                    <form action="{{ url('backend/struktur_organisasi') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">

                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Nama</label>
                                <div class="col-sm-10">
                                    <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama"
                                        required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Jabatan</label>
                                <div class="col-sm-10">
                                    <input type="text" name="jabatan" class="form-control"
                                        placeholder="Masukkan Jabatan" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Deskripsi</label>
                                <div class="col-sm-10">
                                    <textarea name="deskripsi" id="deskripsi" cols="104" rows="5" placeholder="Masukkan Deskripsi Jabatan Jika Ada"
                                        required></textarea>
                                </div>
                            </div>



                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Foto</label>
                                <div class="col-sm-10">
                                    <input type="file" name="poto" class="form-control" accept=".jpg,.jpeg,.png">
                                </div>
                            </div>

                        </div>

                        <div class="card-footer">
                            <button class="btn btn-success">Simpan</button>
                            <a href="{{ url('backend/struktur_organisasi') }}"
                                class="btn btn-default float-right">Cancel</a>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</x-backend>
