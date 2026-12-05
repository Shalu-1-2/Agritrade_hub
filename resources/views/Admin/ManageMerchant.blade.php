@extends('Admin.Adminbase')

@section('content')
<main>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header bg-success p-0 text-light">
                    <h3 class="fw-bold text-center">Manage Merchants</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Profile Pic</th>
                                    <th>Merchant Name</th>
                                    <th>Email</th>
                                    <th>Contact Number</th>
                                    <th>Aadhar number</th>
                                    <th>PanCard Number</th>
                                    <th>Address</th>
                                    <th>Reg. Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($merchantList as $index => $f)
                                <tr>
                                    <td class="text-center">#{{ $index + 1 }}</td>
                                    <td>
                                        @if($f->profile_pic)
                                            <img src="{{ asset('ProfilePic/' . $f->profile_pic) }}" alt="img" width="35" class="rounded-circle profile-img">
                                        @else
                                            <img src="{{ asset('assets/img/profile.jpg') }}" alt="img" width="35" class="rounded-circle">
                                        @endif
                                    </td>
                                    <td>{{ $f->name }}</td>
                                    <td>{{ $f->email }}</td>
                                    <td>{{ $f->contact_number }}</td>
                                    <td>{{ $f->aadhar_number }}</td>
                                    <td>{{ $f->pan_card }}</td>
                                    <td>{{ $f->address ?? 'Unknown Address' }}</td>
                                    <td>{{ $f->reg_date ? \Carbon\Carbon::parse($f->reg_date)->format('d/m/Y') : '' }}</td>
                                    <td>
                                        <a href="{{ url('/Admin/MerchantStatus?id=' . $f->id) }}" class="btn btn-warning btn-sm">{{ $f->status }}</a>
                                    </td>
                                    <td>
                                        <a href="{{ url('/Admin/DeleteMerchant?id=' . $f->id) }}" onclick="return confirm('Are you sure want to delete?')" class="btn btn-danger btn-sm">Delete</a>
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

    @if(session('msg'))
    <input type="hidden" id="msg" value="{{ session('msg') }}" />
    <script type="text/javascript">
        var msg = document.getElementById("msg");
        if(msg && msg.value != ""){
            alert(msg.value);
        }
    </script>
    @endif
</main>
@endsection
