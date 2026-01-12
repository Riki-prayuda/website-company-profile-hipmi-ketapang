<x-backend>
    <div class="container-fluid mt-5">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Edit Data Agenda</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form action="{{ url('backend/agenda', $agenda->id) }}" method="POST" enctype="multipart/form-data"
                        class="form-horizontal">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="judul_agenda" class="col-sm-2 col-form-label">Judul agenda</label>
                                <div class="col-sm-10">
                                    <input type="text" id="judul_agenda" class="form-control" name="judul_agenda"
                                        placeholder="Masukan Judul Agenda" value="{{ $agenda->judul_agenda }}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="deskripsi" class="col-sm-2 col-form-label">Deskripsi</label>
                                <div class="col-sm-10">
                                    
                                    <textarea name="deskripsi" id="deskripsi" cols="104" rows="5" placeholder="Masukan Deskripsi Agenda" required>{{ $agenda->deskripsi }}</textarea>
                                    
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="tanggal" class="col-sm-2 col-form-label">Tanggal</label>
                                <div class="col-sm-10">
                                    <input type="date" id="tanggal" class="form-control" name="tanggal"
                                        value="{{ $agenda->tanggal }}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="jam_mulai" class="col-sm-2 col-form-label">Jam Mulai</label>
                                <div class="col-sm-10">
                                    <input type="time" id="jam_mulai" class="form-control" name="jam_dimulai"
                                        value="{{ $agenda->jam_dimulai }}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="jam_selesai" class="col-sm-2 col-form-label">Jam Selesai</label>
                                <div class="col-sm-10">
                                    <input type="time" id="jam_selesai" class="form-control" name="jam_selesai"
                                        value="{{ $agenda->jam_selesai }}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="lokasi" class="col-sm-2 col-form-label">Lokasi</label>
                                <div class="col-sm-10">
                                    <input type="text" id="lokasi" class="form-control" name="lokasi"
                                        value="{{ $agenda->lokasi }}">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="status" class="col-sm-2 col-form-label">Status</label>
                                <div class="col-sm-10">
                                    <select id="status" name="status" class="form-control">
                                        <option value="draft" {{ $agenda->status == 'draft' ? 'selected' : '' }}>Draft
                                        </option>
                                        <option value="publish" {{ $agenda->status == 'publish' ? 'selected' : '' }}>
                                            publish</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="foto" class="col-sm-2 col-form-label">Foto</label>
                                <div class="col-sm-5">
                                    <img src="{{ url("public/$agenda->poto") }}"
                                        style="width: 30%; heigt: 100%; border-radius: 20px;">
                                </div>
                                <div class="col-sm-5">
                                    <input type="file" id="foto" class="form-control" name="poto"
                                        accept=".jpg, .png, .jpeg" value="{{ $agenda->poto }}">
                                </div>

                            </div>


                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">Simpan</button>
                                <a href="{{ url('backend/agenda') }}"
                                    class="btn btn-default float-right"><span>Cancel</span></a>
                            </div>
                            <!-- /.card-footer -->
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-backend>
