@extends('Admin.Adminbase')

@section('content')
<main>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header bg-success p-0 text-light">
                    <h3 class="fw-bold text-center">Manage Enquiry</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Sender Name</th>
                                    <th>Email</th>
                                    <th>Contact Number</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Enquiry Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enquiryList as $index => $e)
                                <tr>
                                    <td>#{{ $index + 1 }}</td>
                                    <td>{{ $e->name }}</td>
                                    <td>{{ $e->email }}</td>
                                    <td>{{ $e->contact_no }}</td>
                                    <td>{{ $e->subject }}</td>
                                    <td>{{ $e->message }}</td>
                                    <td>{{ $e->enquiry_date ? $e->enquiry_date->format('d/m/Y') : '' }}</td>
                                    <td>
                                        <button class="btn btn-danger btn-sm">Delete</button>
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
