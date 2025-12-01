@extends('template.app')

@section('content')
        <div class="card p-4 m-4">
            <h5 class="text-center my-3"> Tambah Data Petugas</h5>
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label"> Nama Lengkap</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                        name="name">
                    @error('name')
                        <small class ="text-danger">{{ $message }}
                        @enderror
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label"> Email</label>
                    <input type="email" class="form-control @error('name') is-invalid @enderror" id="email"
                        name="email">
                    @error('name')
                        <small class ="text-danger">{{ $message }}
                        @enderror
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label"> Password</label>
                    <input type="password" class="form-control @error('name') is-invalid @enderror" id="password"
                        name="password">
                    @error('name')
                        <small class ="text-danger">{{ $message }}
                        @enderror
                </div>
                <button type="submit" class="btn btn-primary"> Tambah Data</button>
            </form>
        </div>
    </div>
@endsection