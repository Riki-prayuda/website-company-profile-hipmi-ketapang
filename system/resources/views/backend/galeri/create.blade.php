<x-backend>
    <div class="container-fluid mt-5">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Tambah Data Galeri</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form action="{{ url('backend/galeri') }}" method="POST" enctype="multipart/form-data"
                        class="form-horizontal">
                        @csrf
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="judul_galeri" class="col-sm-2 col-form-label">Judul Galeri</label>
                                <div class="col-sm-10">
                                    <input type="text" id="judul_galeri" class="form-control" name="judul_galeri"
                                        placeholder="Masukkan judul galeri" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="deskripsi" class="col-sm-2 col-form-label">Deskripsi</label>
                                <div class="col-sm-10">
                                    <textarea id="deskripsi" class="form-control" name="deskripsi" rows="5" placeholder="Masukkan deskripsi " required></textarea>

                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="status" class="col-sm-2 col-form-label">Status</label>
                                <div class="col-sm-10">
                                    <select id="status" name="status" class="form-control">
                                        <option value="draft">Draft</option>
                                        <option value="publish">Publish</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="kategori" class="col-sm-2 col-form-label">Kategori</label>
                                <div class="col-sm-10">
                                    <select id="kategori" name="kategori" class="form-control" required>
                                        <option value="Desain">Desain</option>
                                        <option value="Web">Web</option>
                                        <option value="Branding">Branding</option>
                                        <option value="Cetak">Cetak</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="foto" class="col-sm-2 col-form-label">Foto</label>
                                <div class="col-sm-10">
                                    <input type="file" id="foto" class="form-control" name="poto"
                                        accept=".jpg, .png, .jpeg">
                                </div>
                            </div>


                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">Simpan</button>
                                <a href="{{ url('backend/galeri') }}"
                                    class="btn btn-default float-right"><span>Cancel</span></a>
                            </div>
                            <!-- /.card-footer -->
                    </form>
                </div>
            </div>
        </div>
    </div>
    
</x-backend>
