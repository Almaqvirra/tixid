@extends('template.app')


@section('content')
<div class="container my-5">
     <div class="d-flex justify-content-end">
        <a href="{{ route('admin.cinemas.export') }}"class="btn btn-secondary me-2">Export (.xlsx)</a>
        <a href="{{ route('admin.cinemas.create') }}"class="btn btn-success me-2">Tambah Data</a>
        <a href="{{ route('admin.cinemas.trash') }}" class="btn btn-secondary me-2">Data sampah</a>


    </div>
    @if (Session::get('success'))
        <div class="alert alert-success mt-2">{{Session::get('success') }}</div>
    @endif
    @if (Session::get('error'))
        <div class="alert alert-danger mt-2">{{ Session::get('error') }}</div>
    @endif
    <h5 class="mb-3">Data Bioskop</h5>
    <table class="table table-bordered" id="cinemasTable">
        <tr>
            <th>#</th>
            <th>Nama Bioskop</th>
            <th>Lokasi</th>
            <th>Aksi</th>
        </tr>
    </table>

    <!-- Modal -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Bioskop</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="modalDetailBody">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
</div>


@endsection

    @push ('script')
    <script>
        // $(function) (){
        // });

        $(function(){
            $('#cinemasTable').DataTable({
            processing: true,
            // data untuk datatable diproses secara serverside
            serverSide: true,
            // reouting menuju fungsi yang memproses data untuk datatable
            ajax: "{{ route('admin.cinemas.datatables') }}",
            // urutan column (td),, pastikan urutan sesuai th
            // data: 'nama'-> nama diambil dari rawColumns jika addColumns, atau field dari model fillable
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                { data: 'name', name: 'name', orderable: true, searchable: true},
                { data: 'location', name: 'location', orderable: true, searchable: true},
                { data: 'action', name: 'action', orderable: false, searchable: false},

            ]
        });
    });
        function showModal (item){
            // console.log(item)
            // membuat konten yang akan ditambahkan
            // backtip (diatas tab) : menulis sting lebih dari 1 baris
            let content = `
                <ul>
                    <li>Nama Bioskop : ${item.name}</li>
                    <li>Lokasi : ${item.location}</li>
                </ul>
            `;

            let modalDetailBody = document.querySelector("#modalDetailBody");
            modalDetailBody.innerHTML = content;
            let modalDetail = document.querySelector("#modalDetail");
            new bootstrap.Modal(modalDetail).show();
        }
        </script>
        @endpush
