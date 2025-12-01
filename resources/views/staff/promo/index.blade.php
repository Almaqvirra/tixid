@extends ('template.app')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-end">
        <a href="{{ route('staff.promos.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
        <a href="{{ route('staff.promos.create') }}" class="btn btn-success">Tambah Promo</a>
    </div>

    @if (Session::get('success'))
        <div class="alert alert-success ">{{ Session::get('success') }}</div>
    @endif

    <h5 class="mb-3">Data Promo</h5>
    <table class="table table-bordered" id="promosTable">
        <tr>
            <th>#</th>
            <th>Kode Promo</th>
            <th>Potongan</th>
            <th>Aksi</th>
        </tr>
    </table>

    <!-- Modal -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Promo</h1>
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
        $(function(){
            $('#promosTable').DataTable({
           processing: true,
    serverSide: true,
    ajax: "{{ route('staff.promos.datatables') }}",
    columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'promo_code', name: 'promo_code' },
        { data: 'discount', name: 'discount' },
        { data: 'action', name: 'action', orderable: false, searchable: false },
    ]
});
    });
        function showModal (item){
            let content = `
                <ul>
                    <li>Kode Promo : ${item.promo_code}</li>
                    <li>Tipe : ${item.type}</li>
                    <li>Potongan : ${item.discount_formatted}</li>
                    <li>Status : ${item.actived ? 'Aktif' : 'Tidak Aktif'}</li>
                </ul>
            `;

            let modalDetailBody = document.querySelector("#modalDetailBody");
            modalDetailBody.innerHTML = content;
            let modalDetail = document.querySelector("#modalDetail");
            new bootstrap.Modal(modalDetail).show();
        }
        </script>
        @endpush
