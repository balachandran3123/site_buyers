@extends('admin.layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <!-- Card -->
    <div class="p-6 bg-white shadow rounded">
        <h3 class="text-lg font-semibold">Total Products</h3>
        <p class="text-3xl font-bold mt-2">120</p>
    </div>

    <div class="p-6 bg-white shadow rounded">
        <h3 class="text-lg font-semibold">Orders Today</h3>
        <p class="text-3xl font-bold mt-2">45</p>
    </div>

    <div class="p-6 bg-white shadow rounded">
        <h3 class="text-lg font-semibold">Total Users</h3>
        <p class="text-3xl font-bold mt-2">1,025</p>
    </div>

    <div class="p-6 bg-white shadow rounded">
        <h3 class="text-lg font-semibold">Revenue</h3>
        <p class="text-3xl font-bold mt-2">$12,450</p>
    </div>
</div>
@endsection
