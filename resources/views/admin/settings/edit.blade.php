@extends('admin.layouts.app')

@section('title', 'Edit Settings')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <h5>Edit Settings</h5>
    </div>

    <div class="card-body">

        <form action="{{ route('admin.settings.update', $setting->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label>Site Name</label>
                    <input type="text" name="site_name" value="{{ $setting->site_name }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Logo</label><br>

                    @if($setting->logo)
                        <img src="{{ asset($setting->logo) }}" width="70" class="mb-2">
                    @endif

                    <input type="file" name="logo" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ $setting->email }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Phone</label>
                    <input type="text" name="phone" value="{{ $setting->phone }}" class="form-control">
                </div>

                <div class="col-12">
                    <label>Address</label>
                    <textarea name="address" class="form-control">{{ $setting->address }}</textarea>
                </div>

                <div class="col-md-6">
                    <label>Starting Day</label>
                    <input type="text" name="starting_day" value="{{ $setting->starting_day }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Ending Day</label>
                    <input type="text" name="ending_day" value="{{ $setting->ending_day }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Open Time</label>
                    <input type="time" name="on_timing" value="{{ $setting->on_timing }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Close Time</label>
                    <input type="time" name="off_timing" value="{{ $setting->off_timing }}" class="form-control">
                </div>

                <div class="col-12">
                    <label>Footer Text</label>
                    <textarea name="footer_text" class="form-control">{{ $setting->footer_text }}</textarea>
                </div>

                <div class="col-md-6">
                    <label>Facebook</label>
                    <input type="text" name="facebook" value="{{ $setting->facebook }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>LinkedIn</label>
                    <input type="text" name="linkedin" value="{{ $setting->linkedin }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Twitter</label>
                    <input type="text" name="twitter" value="{{ $setting->twitter }}" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Instagram</label>
                    <input type="text" name="instagram" value="{{ $setting->instagram }}" class="form-control">
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-success">Update</button>
                </div>

            </div>

        </form>

    </div>
</div>

@endsection