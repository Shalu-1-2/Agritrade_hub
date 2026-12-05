@extends('Merchant.Merchantbase')

@section('content')
    <main>
        <div class="row">
            <div class="col-sm-6 mx-auto">
                <div class="card">
                    <div class="card-header bg-success">
                        <h4 class="text-center fw-bold text-light">Change your Password</h4>
                    </div>
                    <div class="card-body">
                        @if(session('msg'))
                            <div class="alert alert-warning alert-dismissible fade show ms-5" style="width: 500px;"
                                role="alert">
                                <span>{{ session('msg') }}</span>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        <form method="post" action="{{ url('/Merchant/ChangePassword') }}">
                            @csrf
                            <div class="row">
                                <div class="col-sm-12 mt-3">
                                    <input name="oldPassword" type="password" placeholder="Enter Old Password"
                                        class="form-control" required />
                                </div>
                                <div class="col-sm-12 mt-3">
                                    <input name="newPassword" type="password" placeholder="Enter New Password"
                                        class="form-control" required />
                                </div>
                                <div class="col-sm-12 mt-3">
                                    <input name="confirmPassword" type="password" placeholder="Enter Confirm Password"
                                        class="form-control" required />
                                </div>
                                <div class="col-sm-12 my-3 text-center">
                                    <button type="submit" class="btn btn-success">Change Password</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection