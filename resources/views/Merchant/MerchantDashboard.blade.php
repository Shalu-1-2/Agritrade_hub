@extends('Merchant.Merchantbase')

@section('content')
    <main>
        <div class="row">
            <div class="col-md-2 p-1">
                <div class="card p-2">
                    <h5>📁 Categories</h5>
                    <ul class="list-group">
                        <li class="list-item">
                            <a href="{{ url('/Merchant/MerchantDashboard') }}"
                                class="border border-success p-2 px-3 d-block fw-bold {{ !request()->query('category') ? 'bg-success text-light' : '' }}">All</a>
                        </li>
                        @foreach($categories as $cate)
                            <li class="list-item">
                                <a href="{{ url('/Merchant/MerchantDashboard?category=' . urlencode($cate->category_name)) }}"
                                    class="border border-success p-2 px-3 d-block fw-bold {{ request()->query('category') == $cate->category_name ? 'bg-success text-light' : '' }}">
                                    {{ $cate->category_name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-md-10">
                <div class="row">
                    @forelse($productList as $product)
                        <div class="col-md-3 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-header p-0">
                                    @if($product->product_image)
                                        <img alt="{{ $product->product_name }}"
                                            src="{{ asset('ProductImage/' . $product->product_image) }}" class="w-100"
                                            style="height: 180px; object-fit: cover;">
                                    @else
                                        <div class="bg-light text-center py-5">No Image</div>
                                    @endif
                                </div>
                                <div class="card-body">
                                    <h6><b>Product :</b> <span>{{ $product->product_name }}</span></h6>
                                    <p class="mb-1"><b>Seller :</b> <span>{{ $product->farmer->name ?? 'N/A' }}</span></p>
                                    <p class="mb-1"><b>Contact :</b>
                                        <span>{{ $product->farmer->contact_number ?? 'N/A' }}</span>
                                    </p>
                                    <p class="mb-1"><b>Price :</b> ₹<span>{{ $product->price_per_unit }}</span>/kg</p>
                                    <p class="mb-1"><b>Available :</b> <span>{{ $product->quantity }}</span> kg</p>
                                    <p class="mb-2"><b>Location :</b> <span>{{ $product->farmer->address ?? 'N/A' }}</span></p>
                                    <a href="{{ url('/Merchant/BuyProduct?id=' . $product->id) }}"
                                        class="btn btn-warning text-light w-100 fw-bold">Buy Now</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <h4>No products found in this category.</h4>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>
@endsection