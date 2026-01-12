<x-backend>
    @include('section.notif')
    <section class="content">
        <div class="container-fluid mt-5">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            {{-- component untuk button tambah --}}
                            <x-button.create-button url="backend/struktur_organisasi/create" />
                            <h3 class="card-title">Data Struktur Organisasi</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example2" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 5px ">No</th>
                                        <th style="width: 90px">Aksi</th>
                                        <th>Nama</th>
                                        <th>Jabatan</th>
                                        <th>Deskripsi</th>
                                        <th>Foto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($organisasi as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                {{-- component untuk button edit --}}
                                                <x-button.edit-button url="backend/struktur_organisasi"
                                                    id="{{ $item->id }}" />
                                                {{-- component untuk button hapus --}}
                                                <x-button.delete-button url="backend/struktur_organisasi"
                                                    id="{{ $item->id }}" />
                                                {{-- component untuk button lihat --}}
                                                <x-button.info-button url="backend/struktur_organisasi"
                                                    id="{{ $item->id }}" />
                                            </td>

                                            <td>{{ $item->nama }}</td>
                                            <td>{{ $item->jabatan }}</td>
                                            <td>{{ $item->deskripsi }}</td>
                                            <td class="text-center">
                                                <img src="{{ url("public/$item->poto") }}"
                                                    style="max-width: 50px; height: 50  px; border-radius: 5px;">
                                            </td>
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
