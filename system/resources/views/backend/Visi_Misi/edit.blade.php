<x-backend>
    <div class="container-fluid mt-5">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Edit Data Visi Misi Dan Tujuan</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form action="{{ url('backend/visi_misi', $visi_misi->id) }}" method="POST" enctype="multipart/form-data"
                        class="form-horizontal">
                        @csrf
                        @method("PUT")
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="status" class="col-sm-2 col-form-label">Nama</label>
                                <div class="col-sm-10">
                                    <select id="status" name="status" class="form-control">
                                        <option value="Visi"{{ $visi_misi->status == 'visi' ? 'selected' : '' }}>Visi</option>
                                        <option value="Misi"{{ $visi_misi->status == 'misi' ? 'selected' : '' }}>Misi</option>
                                        <option value="tujuan"{{ $visi_misi->status == 'tujuan' ? 'selected' : '' }}>tujuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="isi" class="col-sm-2 col-form-label">isi</label>
                                <div class="col-sm-10">
                                    <textarea id="isi" class="form-control" name="isi" rows="5" placeholder="Masukan visi atau misi" required>{{$visi_misi->isi}}</textarea>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">Simpan</button>
                                {{-- cancel --}}
                                <a href="{{ url('backend/visi_misi') }}"
                                    class="btn btn-default float-right"><span>Cancel</span></a>
                            </div>
                            <!-- /.card-footer -->
                    </form>
                </div>
            </div>
        </div>
    </div>
   
</x-backend>
