@extends('layouts.user-template')

@section('title','Dashboard')

@section('content')
<h2 class="fw-bold mb-4">Welcome, {{ auth()->user()->name }}</h2>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-box p-3 text-center">
            <h6>Total Orders</h6>
            <h3>12</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-box p-3 text-center">
            <h6>Pending Payments</h6>
            <h3>3</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-box p-3 text-center">
            <h6>Completed Projects</h6>
            <h3>5</h3>
        </div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="card card-box p-4 mt-4">
    <h5 class="mb-3">Recent Orders</h5>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Order ID</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>#ORD-1023</td>
                <td><span class="badge bg-success">Completed</span></td>
                <td>12 Aug 2025</td>
            </tr>
            <tr>
                <td>2</td>
                <td>#ORD-1024</td>
                <td><span class="badge bg-warning">Pending</span></td>
                <td>15 Aug 2025</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
