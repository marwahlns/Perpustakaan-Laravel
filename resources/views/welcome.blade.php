@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard">
    <h1>Hello Devs!</h1>
    <p>We are on a mission to help developers like you build successful projects for FREE.</p>
    <div class="stats">
        <div class="stat-item">
            <h3>Total Sales</h3>
            <p>$560K</p>
        </div>
        <div class="stat-item">
            <h3>Total Profit</h3>
            <p>$185K</p>
        </div>
        <div class="stat-item">
            <h3>Total Cost</h3>
            <p>$375K</p>
        </div>
        <div class="stat-item">
            <h3>Revenue</h3>
            <p>$742K</p>
        </div>
    </div>
    <div class="chart">
        <canvas id="salesChart"></canvas>
    </div>
</div>
@endsection
