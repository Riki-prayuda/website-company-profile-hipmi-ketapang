@php use Carbon\Carbon; @endphp
<x-backend>
    @include('section.notif')
    <section class="content">
        <div class="container-fluid mt-5">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            {{-- component untuk button tambah --}}
                            <x-button.create-button url="backend/galeri/create" />
                            <h3 class="card-title">Data Galeri</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example2" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 5px ">No</th>
                                        <th style="width: 90px">Aksi</th>
                                        <th>Status</th>
                                        <th>Judul Galeri</th>
                                        <th>Deskripsi</th>
                                        <th>Tanggal Di Publish</th>
                                        <th>Foto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($galeri as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                {{-- component untuk button edit --}}
                                                <x-button.edit-button url="backend/galeri" id="{{ $item->id }}" />
                                                {{-- component untuk button hapus --}}
                                                <x-button.delete-button url="backend/galeri" id="{{ $item->id }}" />
                                                {{-- component untuk button lihat --}}
                                                <x-button.info-button url="backend/galeri" id="{{ $item->id }}" />
                                            </td>
                                            <td>
                                                {{-- Tombol untuk mem-post galeri yang masih draft --}}
                                                @if ($item->status == 'draft')
                                                    <form action="{{ url('backend/post-galeri', $item->id) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('PUT')
                                                        <button class="btn btn-success">
                                                            <span class="fa fa-globe"></span>
                                                        </button>
                                                    </form>
                                                @else
                                                    {{-- Tombol untuk mengarsipkan galeri yang sudah publish --}}
                                                    <form action="{{ url('backend/draft-galeri', $item->id) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('PUT')
                                                        <button class="btn btn-secondary">
                                                            <span class="fa fa-archive"></span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>

                                            <td>{{ $item->judul_galeri }}</td>
                                            <td>{{ $item->deskripsi }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}</td>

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
