@extends('Admin.Adminbase')

@section('content')
<main>
    <!-- Dashboard Widgets -->
    <div class="p-4">
        <div class="row text-center">
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="card-icon text-warning">👤</div>
                        <h4>2500</h4>
                        <p>Welcome</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="card-icon text-primary">⏱</div>
                        <h4>123.50</h4>
                        <p>Average Time</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="card-icon text-success">⬇</div>
                        <h4>1,805</h4>
                        <p>Collections</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="card-icon text-danger">💬</div>
                        <h4>54</h4>
                        <p>Comments</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Cards -->
        <div class="row text-white mb-4">
            <div class="col-md-3 mb-2">
                <div class="card bg-primary social-card">
                    <div class="card-body d-flex align-items-center">
                        <i class="la la-facebook" style="font-size: 24px;"></i>
                        <div class="ml-3">
                            <p class="mb-0">35k Friends</p>
                            <small>128 Feeds</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card bg-info social-card">
                    <div class="card-body d-flex align-items-center">
                        <i class="la la-twitter" style="font-size: 24px;"></i>
                        <div class="ml-3">
                            <p class="mb-0">584k Followers</p>
                            <small>978 Tweets</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card bg-secondary social-card">
                    <div class="card-body d-flex align-items-center">
                        <i class="la la-linkedin" style="font-size: 24px;"></i>
                        <div class="ml-3">
                            <p class="mb-0">758+ Contacts</p>
                            <small>365 Feeds</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card bg-danger social-card">
                    <div class="card-body d-flex align-items-center">
                        <i class="la la-google" style="font-size: 24px;"></i>
                        <div class="ml-3">
                            <p class="mb-0">450 Followers</p>
                            <small>57 Circles</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
