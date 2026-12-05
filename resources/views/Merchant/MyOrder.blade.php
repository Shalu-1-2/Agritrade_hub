@extends('Merchant.Merchantbase')

@section('content')
    <main>
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header bg-success p-0 text-light">
                        <h3 class="fw-bold text-center">My Orders</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Product Name</th>
                                        <th>Price/Unit</th>
                                        <th>Quantity</th>
                                        <th>Seller (Farmer)</th>
                                        <th>Order Date</th>
                                        <th>Delivery Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orderList as $index => $o)
                                        <tr>
                                            <td>#{{ $index + 1 }}</td>
                                            <td>{{ $o->product_name }}</td>
                                            <td>₹{{ $o->price_per_unit }}</td>
                                            <td>{{ $o->quantity }} kg</td>
                                            <td>{{ $o->farmer->name ?? 'N/A' }}</td>
                                            <td>{{ $o->order_date ? $o->order_date->format('d/m/Y') : '' }}</td>
                                            <td>{{ $o->delivery_date ? $o->delivery_date->format('d/m/Y') : 'Pending' }}</td>
                                            <td>
                                                <span class="badge badge-success">{{ $o->oder_status }}</span>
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