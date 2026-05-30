@extends('admin.layouts.app')

@section('title', 'Create Settings')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <h5>Create Settings</h5>
    </div>

    <div class="card-body">

        <form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label>Site Name</label>
                    <input type="text" name="site_name" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Logo</label>
                    <input type="file" name="logo" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>

                <div class="col-12">
                    <label>Address</label>
                    <textarea name="address" class="form-control"></textarea>
                </div>

                <div class="col-md-6">
                    <label>Starting Day</label>
                    <input type="text" name="starting_day" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Ending Day</label>
                    <input type="text" name="ending_day" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Open Time</label>
                    <input type="time" name="on_timing" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Close Time</label>
                    <input type="time" name="off_timing" class="form-control">
                </div>

                <div class="col-12">
                    <label>Footer Text</label>
                    <textarea name="footer_text" class="form-control"></textarea>
                </div>

                <div class="col-md-6">
                    <label>Facebook</label>
                    <input type="text" name="facebook" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>LinkedIn</label>
                    <input type="text" name="linkedin" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Twitter</label>
                    <input type="text" name="twitter" class="form-control">
                </div>

                <div class="col-md-6">
                    <label>Instagram</label>
                    <input type="text" name="instagram" class="form-control">
                </div>

                <div class="col-12 mt-3">
                    <button class="btn btn-success">Save</button>
                </div>

            </div>

        </form>

    </div>
</div>

@endsection