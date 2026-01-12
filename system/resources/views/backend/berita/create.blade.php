<x-backend>
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Tambah Data Berita</h3>
                    </div>

                    <form action="{{ url('backend/berita') }}" method="POST" enctype="multipart/form-data" class="form-horizontal">
                        @csrf
                        <div class="card-body">
                            <!-- judul_berita -->
                            <div class="form-group row">
                                <label for="judul_berita" class="col-sm-2 col-form-label">Judul Berita</label>
                                <div class="col-sm-10">
                                    <input type="text" id="judul_berita" class="form-control" name="judul_berita" placeholder="Masukkan judul_berita" required>
                                </div>
                            </div>


                            <!-- Isi Berita -->
                            <div class="form-group row">
                                <label for="isi" class="col-sm-2 col-form-label">Isi Berita</label>
                                <div class="col-sm-10">
                                    <textarea id="isi" class="form-control" name="isi_berita" rows="5" placeholder="Masukkan Isi Berita" required></textarea>
                                </div>
                            </div>

                            <!-- Tanggal -->
                            <div class="form-group row">
                                <label for="tanggal_publish" class="col-sm-2 col-form-label">Tanggal publish</label>
                                <div class="col-sm-10">
                                    <input type="date" id="tanggal_publish" class="form-control" name="tanggal_publish" required>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="form-group row">
                                <label for="status" class="col-sm-2 col-form-label">Status</label>
                                <div class="col-sm-10">
                                    <select id="status" name="status" class="form-control">
                                        <option value="draft">Draft</option>
                                        <option value="publish">Publish</option>
                                    </select>
                                </div>
                            </div>
                             <!-- Judul Berita -->
                            <div class="form-group row">
                                <label for="penulis" class="col-sm-2 col-form-label">penulis</label>
                                <div class="col-sm-10">
                                    <input type="text" id="penulis" class="form-control" name="penulis" placeholder="Masukkan penulis" required>
                                </div>
                            </div>

                            <!-- Foto -->
                            <div class="form-group row">
                                <label for="foto" class="col-sm-2 col-form-label">Foto</label>
                                <div class="col-sm-10">
                                    <input type="file" id="foto" class="form-control" name="poto" accept=".jpg, .png, .jpeg">
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-success">Simpan</button>
                            <a href="{{ url('backend/berita') }}" class="btn btn-default float-right">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-backend>
