@extends('admin.layouts.app')

@section('title', 'Settings')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between">
        <h5>Settings</h5>

        @if($setting)
            <a href="{{ route('admin.settings.edit', $setting->id) }}" class="btn btn-primary btn-sm">Edit</a>
        @else
            <a href="{{ route('admin.settings.create') }}" class="btn btn-success btn-sm">Create</a>
        @endif
    </div>

    <div class="card-body">

        @if($setting)

            @if($setting->logo)
                <img src="{{ asset($setting->logo) }}" width="80" class="mb-3">
            @endif

            <p><b>Site Name:</b> {{ $setting->site_name }}</p>
            <p><b>Email:</b> {{ $setting->email }}</p>
            <p><b>Phone:</b> {{ $setting->phone }}</p>
            <p><b>Address:</b> {{ $setting->address }}</p>
            <p><b>Working Days:</b> {{ $setting->starting_day }} - {{ $setting->ending_day }}</p>
            <p><b>Time:</b> {{ $setting->on_timing }} - {{ $setting->off_timing }}</p>
            <p><b>Footer:</b> {{ $setting->footer_text }}</p>

        @else
            <p>No settings found.</p>
        @endif

    </div>

</div>

@endsection