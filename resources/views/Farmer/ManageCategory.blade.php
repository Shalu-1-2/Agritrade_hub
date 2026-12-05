@extends('Farmer.Farmerbase')

@section('content')
    <main>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header bg-success p-0 text-light">
                        <h3 class="fw-bold text-center">Manage Product</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Product Name</th>
                                        <th>Product Price/Unit</th>
                                        <th>Quantity</th>
                                        <th>Offer Price</th>
                                        <th>Category</th>
                                        <th>Product Image</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($productList as $index => $p)
                                        <tr>
                                            <td>#{{ $index + 1 }}</td>
                                            <td>{{ $p->product_name }}</td>
                                            <td>₹{{ $p->price_per_unit }}</td>
                                            <td>{{ $p->quantity }} kg</td>
                                            <td>{{ $p->offer_price }}%</td>
                                            <td>{{ $p->category }}</td>
                                            <td>
                                                @if($p->product_image)
                                                    <img src="{{ asset('ProductImage/' . $p->product_image) }}" alt="img" width="50"
                                                        height="50" style="object-fit: cover;">
                                                @else
                                                    No Image
                                                @endif
                                            </td>
                                            <td>
                                                <span
                                                    class="badge {{ $p->status == 'AVAILABLE' ? 'badge-success' : 'badge-danger' }}">{{ $p->status }}</span>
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
    </main>
@endsection