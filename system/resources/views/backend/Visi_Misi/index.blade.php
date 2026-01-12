<x-backend>
    @include('section.notif')
    <section class="content">
        <div class="container-fluid mt-5">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            {{-- component untuk button tambah --}}
                            <x-button.create-button url="backend/visi_misi/create" />
                            <h3 class="card-title">Data Visi Misi Dan Tujuan</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example2" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 5px ">No</th>
                                        <th style="width: 90px">Aksi</th>
                                        <th style="width: 50px">Nama</th>
                                        <th>Isi</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($visi_misi as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                {{-- component untuk button edit --}}
                                                <x-button.edit-button url="backend/visi_misi"
                                                    id="{{ $item->id }}" />
                                                {{-- component untuk button hapus --}}
                                                <x-button.delete-button url="backend/visi_misi"
                                                    id="{{ $item->id }}" />
                                                {{-- component untuk button lihat --}}
                                                <x-button.info-button url="backend/visi_misi"
                                                    id="{{ $item->id }}" />
                                            </td>

                                            <td>{{ $item->status }}</td>
                                            <td>{{ $item->isi }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-backend>
