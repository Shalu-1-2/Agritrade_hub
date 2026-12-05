@extends('Farmer.Farmerbase')

@section('content')
    <main>
        <div class="row">
            <div class="col-sm-8 mx-auto">
                @if(session('msg'))
                    <div class="alert alert-warning alert-dismissible fade show ms-5 mx-auto" style="width: 500px;"
                        role="alert">
                        <span>{{ session('msg') }}</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header bg-success p-0 text-light">
                        <h3 class="fw-bold text-center">Add Product</h3>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ url('/Farmer/AddProduct') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6 mb-3 mx-auto">
                                    <label class="fw-bold">Product Name</label>
                                    <input type="text" placeholder="Product Name" name="productName" required
                                        class="form-control p-4" style="height: 60px;" />
                                </div>
                                <div class="col-sm-6 mb-3 mx-auto">
                                    <label class="fw-bold">Category</label>
                                    <select class="form-control" required name="category" style="height: 60px;">
                                        <option value="">--Select Category--</option>
                                        @foreach($categories as $cate)
                                            <option value="{{ $cate->category_name }}">{{ $cate->category_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-6 mb-3 mx-auto">
                                    <label class="fw-bold">Quantity (in kg)</label>
                                    <input type="number" placeholder="Product Quantity (in kg)" name="quantity" required
                                        class="form-control p-4" style="height: 60px;" />
                                </div>
                                <div class="col-sm-6 mb-3 mx-auto">
                                    <label class="fw-bold">Price per Unit (₹)</label>
                                    <input type="number" step="any" placeholder="Product Price (price/unit)"
                                        name="pricePerUnit" required class="form-control p-4" style="height: 60px;" />
                                </div>
                                <div class="col-sm-6 mb-3 mx-auto">
                                    <label class="fw-bold">Offer in Percentage</label>
                                    <input type="number" step="any" placeholder="Offer in Percentage (Ex : 2, 5, 10...)"
                                        name="offerPrice" required class="form-control p-4" style="height: 60px;" />
                                </div>
                                <div class="col-sm-6 mb-3 mx-auto">
                                    <label class="fw-bold">Product Image</label>
                                    <input type="file" name="Image" required class="form-control p-3"
                                        style="height: 60px;" />
                                </div>
                                <div class="col-sm-12 my-3 text-center">
                                    <button type="submit" class="form-control mt-3 bg-success text-light fw-bold"
                                        style="height: 50px;">Add Product</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection