@extends('user.layouts.master')

@section('title','Dashboard')

@section('main-content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">User Dashboard</h1>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Welcome, {{ auth()->user()->name }}!</h6>
                </div>
                <div class="card-body">
                    <p>Welcome to your dashboard. From here you can:</p>
                    <ul>
                        <li>View your orders</li>
                        <li>Update your profile</li>
                        <li>Write product reviews</li>
                        <li>Change your password</li>
                    </ul>
                    
                    <div class="mt-4">
                        <a href="{{ route('user.order.index') }}" class="btn btn-primary mr-2">
                            <i class="fas fa-shopping-cart"></i> My Orders
                        </a>
                        <a href="{{ route('user-profile') }}" class="btn btn-success mr-2">
                            <i class="fas fa-user"></i> My Profile
                        </a>
                        <a href="{{ route('product-grids') }}" class="btn btn-info">
                            <i class="fas fa-shopping-bag"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection