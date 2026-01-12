<x-backend>
    <div class="container-fluid mt-5">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Edit Slide foto</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form action="{{ url('backend/slide_foto',$poto->id) }}" method="POST" enctype="multipart/form-data"
                        class="form-horizontal">
                        @csrf
                        @method("PUT")
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="nama" class="col-sm-2 col-form-label">Nama</label>
                                <div class="col-sm-10">
                                    <input type="text" id="nama" class="form-control" name="nama"
                                        value="{{$poto->nama}}" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="deskripsi" class="col-sm-2 col-form-label">Deskripsi</label>
                                <div class="col-sm-10">
                                   <textarea id="deskripsi" class="form-control" name="deskripsi" rows="5" >{{$poto->deskripsi}}</textarea>
                            
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="foto" class="col-sm-2 col-form-label">Foto</label>
                                <div class="col-sm-5">
                                    <img src="{{ url("public/$poto->poto")}}" 
                                    style="width: 30%; heigt: 100%; border-radius: 20px;">
                                </div>
                                <div class="col-sm-5">
                                    <input type="file" id="foto" class="form-control" name="poto"
                                        accept=".jpg, .png, .jpeg" value="{{$poto->poto}}">
                                </div>
                                
                            </div>


                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">Simpan</button>
                                <a href="{{ url('backend/slide_foto') }}"
                                    class="btn btn-default float-right"><span>Cancel</span></a>
                            </div>
                            <!-- /.card-footer -->
                    </form>
                </div>
            </div>
        </div>
    </div>
    
</x-backend>
