<x-backend>
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Edit Data Berita</h3>
                    </div>

                    <form action="{{ url('backend/berita', $berita->id) }}" method="POST" enctype="multipart/form-data"
                        class="form-horizontal">
                        @csrf
                        @method("PUT")
                        <div class="card-body">
                            <!-- judul_berita -->
                            <div class="form-group row">
                                <label for="judul_berita" class="col-sm-2 col-form-label">Judu Berita</label>
                                <div class="col-sm-10">
                                    <input type="text" id="judul_berita" class="form-control" name="judul_berita" value="{{$berita->judul_berita}}">
                                </div>
                            </div>


                            <!-- Isi Berita -->
                            <div class="form-group row">
                                <label for="isi" class="col-sm-2 col-form-label">Isi Berita</label>
                                <div class="col-sm-10">
                                    <textarea id="isi" class="form-control" name="isi_berita" rows="5">{{$berita->isi_berita}}</textarea>
                                </div>
                            </div>

                            <!-- Tanggal -->
                            <div class="form-group row">
                                <label for="tanggal_publish" class="col-sm-2 col-form-label">Tanggal publish</label>
                                <div class="col-sm-10">
                                    <input type="date" id="tanggal_publish" class="form-control" name="tanggal_publish" value="{{$berita->tanggal_publish}}">
                                </div>
                            </div>

                            <!-- Status -->
                           <div class="form-group row">
                                <label for="status" class="col-sm-2 col-form-label">Status</label>
                                <div class="col-sm-10">
                                    <select id="status" name="status" class="form-control">
                                        <option value="draft" {{ $berita->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="publish" {{ $berita->status == 'publish' ? 'selected' : '' }}>publish</option>
                                    </select>
                                </div>
                            </div>
                             <!-- Judul Berita -->
                            <div class="form-group row">
                                <label for="penulis" class="col-sm-2 col-form-label">penulis</label>
                                <div class="col-sm-10">
                                    <input type="text" id="penulis" class="form-control" name="penulis" value="{{$berita->penulis}}">
                                </div>
                            </div>

                            <!-- Foto -->
                           <div class="form-group row">
                                <label for="foto" class="col-sm-2 col-form-label">Foto</label>
                                <div class="col-sm-5">
                                    <img src="{{ url("public/$berita->poto")}}" 
                                    style="width: 30%; heigt: 100%; border-radius: 20px;">
                                </div>
                                <div class="col-sm-5">
                                    <input type="file" id="foto" class="form-control" name="poto"
                                        accept=".jpg, .png, .jpeg" value="{{$berita->poto}}">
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
