@extends('Admin.Adminbase')

@section('content')
<main>
    <div class="row">
        <div class="col-sm-6 mx-auto">
            @if(session('msg'))
                <div class="alert alert-warning alert-dismissible fade show ms-5 mx-auto" style="width: 500px;" role="alert">
                    <span>{{ session('msg') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <div class="card">
                <div class="card-header bg-success p-0 text-light">
                    <h3 class="fw-bold text-center">Add Category</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ url('/Admin/ProductCategory') }}">
                        @csrf
                        <div class="col-sm-6 mb-4 mx-auto">
                            <input type="text" placeholder="Product Name" name="categoryName"
                                required class="form-control p-4" style="height: 60px;" />
                        </div>
                        <div class="col-sm-6 mx-auto mb-4">
                            <button type="submit" class="form-control mt-3 bg-success text-light fw-bold">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
