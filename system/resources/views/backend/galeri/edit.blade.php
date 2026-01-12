<x-backend>
    <div class="container-fluid mt-5">
        <div class="row">

            <div class="col-md-12">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Edit Data Galeri</h3>
                    </div>

                    <form action="{{ url('backend/galeri', $galeri->id) }}" method="POST" enctype="multipart/form-data"
                        class="form-horizontal">
                        @csrf
                        @method('PUT')

                        <div class="card-body">

                            <div class="form-group row">
                                <label for="judul_galeri" class="col-sm-2 col-form-label">Judul Galeri</label>
                                <div class="col-sm-10">
                                    <input type="text" id="judul_galeri" class="form-control" name="judul_galeri"
                                        value="{{ $galeri->judul_galeri }}" required>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="deskripsi" class="col-sm-2 col-form-label">Deskripsi</label>
                                <div class="col-sm-10">
                                    <textarea id="deskripsi" class="form-control" name="deskripsi" rows="5">{{ $galeri->deskripsi }}</textarea>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="status" class="col-sm-2 col-form-label">Status</label>
                                <div class="col-sm-10">
                                    <select id="status" name="status" class="form-control">
                                        <option value="draft" {{ $galeri->status == 'draft' ? 'selected' : '' }}>Draft
                                        </option>
                                        <option value="publish" {{ $galeri->status == 'publish' ? 'selected' : '' }}>
                                            Publish</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="kategori" class="col-sm-2 col-form-label">Kategori</label>
                                <div class="col-sm-10">
                                    <select id="kategori" name="kategori" class="form-control" required>
                                        <option value="Desain" {{ $galeri->kategori == 'Desain' ? 'selected' : '' }}>
                                            Desain</option>
                                        <option value="Web" {{ $galeri->kategori == 'Web' ? 'selected' : '' }}>Web
                                        </option>
                                        <option value="Branding"
                                            {{ $galeri->kategori == 'Branding' ? 'selected' : '' }}>Branding</option>
                                        <option value="Cetak" {{ $galeri->kategori == 'Cetak' ? 'selected' : '' }}>
                                            Cetak</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="foto" class="col-sm-2 col-form-label">Foto</label>

                                <div class="col-sm-5">
                                    <img src="{{ url("public/$galeri->poto") }}"
                                        style="width: 30%; height: auto; border-radius: 20px;">
                                </div>

                                <div class="col-sm-5">
                                    <input type="file" id="foto" class="form-control" name="poto"
                                        accept=".jpg, .png, .jpeg">
                                </div>
                            </div>

                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-success">Simpan</button>
                            <a href="{{ url('backend/galeri') }}" class="btn btn-default float-right">Cancel</a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</x-backend>
