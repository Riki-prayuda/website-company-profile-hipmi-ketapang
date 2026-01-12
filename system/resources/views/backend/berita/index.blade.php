<x-backend>
    @include('section.notif')
    <section class="content">
        <div class="container-fluid mt-5">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            {{-- component untuk button tambah --}}
                            <x-button.create-button url="backend/berita/create" />
                            <h3 class="card-title">Data Berita</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example2" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 5px">No</th>
                                        <th style="width: 90px">Aksi</th>
                                        <th style="width: 5px">Status</th>
                                        <th>Judul</th>
                                        <th>Tanggal Publish</th>
                                        <th>Penulis</th>

                                        <th>Foto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($berita as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                {{-- component untuk button edit --}}
                                                <x-button.edit-button url="backend/berita" id="{{ $item->id }}" />
                                                {{-- component untuk button hapus --}}
                                                <x-button.delete-button url="backend/berita" id="{{ $item->id }}" />
                                                {{-- component untuk button lihat --}}
                                                <x-button.info-button url="backend/berita" id="{{ $item->id }}" />
                                            </td>
                                            <td>
                                                {{-- Tombol untuk mem-post berita yang masih draft --}}
                                                @if ($item->status == 'draft')
                                                    <form action="{{ url('backend/post-berita', $item->id) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('PUT')
                                                        <button class="btn btn-success">
                                                            <span class="fa fa-globe"></span>
                                                        </button>
                                                    </form>
                                                @else
                                                    {{-- Tombol untuk mengarsipkan berita yang sudah publish --}}
                                                    <form action="{{ url('backend/draft-berita', $item->id) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('PUT')
                                                        <button class="btn btn-secondary">
                                                            <span class="fa fa-archive"></span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                            <td>{{ $item->judul_berita }}</td>
                                            <td>{{ $item->tanggal_publish }}</td>
                                            <td>{{ $item->penulis }}</td>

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
