@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="row">
    <div class="col-md-3">
        <div class="card p-3 shadow-sm">
            <h5>Total Posts</h5>
            <h3>10</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 shadow-sm">
            <h5>Total Services</h5>
            <h3>5</h3>
        </div>
    </div>
</div>

@endsection