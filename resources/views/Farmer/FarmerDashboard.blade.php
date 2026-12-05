@extends('Farmer.Farmerbase')

@section('content')
<main>
    <h1>Welcome, <span>{{ session('loggedInFarmer')->name ?? 'Farmer' }}</span></h1>
    <div class="row my-4">
        <div class="col-sm-3">
            <div class="card shadow bg-success py-2">
                <h5 class="text-light text-center">₹</h5>
                <h4 class="text-center text-light">Sold Product Revenue</h4>
                <h5 class="text-light text-center">₹<span>2500.00</span></h5>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card shadow bg-primary py-2">
                <h5 class="text-light text-center">📆</h5>
                <h4 class="text-center text-light">Revenue This Month</h4>
                <h5 class="text-warning text-center">₹<span>1200.00</span></h5>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card bg-warning py-2">
                <h5 class="text-light text-center">📦</h5>
                <h4 class="text-center text-light">In Stock Revenue</h4>
                <h5 class="text-light text-center">₹<span>5000.00</span></h5>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card bg-secondary py-2">
                <h5 class="text-light text-center">☆</h5>
                <h4 class="text-center text-light">Top Selling Product</h4>
                <h5 class="text-light text-center"><span>Basmati Rice</span></h5>
            </div>
        </div>
    </div>
    <div class="row my-4">
        <div class="col-sm-3">
            <div class="card py-2">
                <h5 class="text-primary text-center">📦</h5>
                <h4 class="text-center">My Products</h4>
                <p class="text-center">Total uploaded by you</p>
                <h5 class="text-success text-center"><span>{{ \App\Models\AddProduct::where('farmer_id', session('loggedInFarmer')->id ?? 0)->count() }}</span></h5>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card py-2">
                <h5 class="text-success text-center">✅</h5>
                <h4 class="text-center">Total Orders</h4>
                <p class="text-center">All received orders</p>
                <h5 class="text-primary text-center"><span>{{ \App\Models\Orders::where('farmer_id', session('loggedInFarmer')->id ?? 0)->count() }}</span></h5>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card py-2">
                <h5 class="text-info text-center">✔️</h5>
                <h4 class="text-center">Completed Orders</h4>
                <p class="text-center">Successfully delivered</p>
                <h5 class="text-info text-center"><span>{{ \App\Models\Orders::where('farmer_id', session('loggedInFarmer')->id ?? 0)->where('oder_status', 'DELIVERED')->count() }}</span></h5>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card py-2">
                <h5 class="text-danger text-center">❌</h5>
                <h4 class="text-center">Cancelled Orders</h4>
                <p class="text-center">Orders not completed</p>
                <h5 class="text-danger text-center"><span>{{ \App\Models\Orders::where('farmer_id', session('loggedInFarmer')->id ?? 0)->where('oder_status', 'CANCELLED')->count() }}</span></h5>
            </div>
        </div>
    </div>
</main>
@endsection
