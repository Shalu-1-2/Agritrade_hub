@extends('Admin.Adminbase')

@section('content')
<main>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header bg-success p-0 text-light">
                    <h3 class="fw-bold text-center">Manage Orders</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Seller Name</th>
                                    <th>Seller Contact</th>
                                    <th>Buyer Name</th>
                                    <th>Address</th>
                                    <th>Product Name</th>
                                    <th>Product Price</th>
                                    <th>Total Payment</th>
                                    <th>Quantity</th>
                                    <th>Order Id</th>
                                    <th>Order Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ordList as $index => $o)
                                <tr>
                                    <td class="text-center">#{{ $index + 1 }}</td>
                                    <td>{{ $o->order->farmer->name ?? 'N/A' }}</td>
                                    <td>{{ $o->order->farmer->contact_number ?? 'N/A' }}</td>
                                    <td>{{ $o->order->merchant->name ?? 'N/A' }}</td>
                                    <td>{{ $o->order->farmer->address ?? 'N/A' }}</td>
                                    <td>{{ $o->order->product_name ?? 'N/A' }}</td>
                                    <td>₹{{ $o->order->price_per_unit ?? 0 }}</td>
                                    <td>₹{{ $o->amount }}</td>
                                    <td>{{ $o->order->quantity ?? 1 }}</td>
                                    <td>{{ $o->order_id }}</td>
                                    <td>{{ $o->payment_date ? $o->payment_date->format('d/m/Y') : '' }}</td>
                                    <td><span class="badge badge-success">{{ $o->order->oder_status ?? 'CONFIRMED' }}</span></td>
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
