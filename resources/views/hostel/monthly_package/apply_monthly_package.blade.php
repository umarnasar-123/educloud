@extends('layout.main')
@section('title', 'Apply Hostel Monthly Fee')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    table thead {
        background: #00c282;
        color: #fff;
    }

    table thead tr th {
        text-transform: capitalize;
    }
</style>

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="container-fluid" style="background-color: white;margin-top: -10px;">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Apply New Package</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">@yield('title')</li>


                    </ol>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        @if (session()->has('success'))
                            <div class="alert alert-success">
                                {{ session()->get('success') }}
                            </div>
                        @endif

                        @if (session()->has('errors'))
                            <div class="alert alert-danger">
                                {{ session()->get('errors') }}
                            </div>
                        @endif
                        <h4 class="card-title">@yield('title')</h4>
                        <form action="{{ url('/hostel/hostel_packge') }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-2">
                                    <label>For Month:</label>
                                    <div class='input-group mb-3'>
                                        <input type="month" class="form-control" name="searchmonth" required
                                            id="searchmonth">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class='input-group' style="margin-top: 30px;">
                                        <button type="submit" id="btn_loading" name="submit"
                                            class="btn btn-clr mb-2 d-lg-block m-l-15">
                                            Apply Package
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
