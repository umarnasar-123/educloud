@extends('layout.main')
@section('title','Required Attainment Per')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Required Attainment Per</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Required Attainment Per</li>


                </ol>
            </div>
        </div>
    </div>
    <div class="col-12">
        @if(session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif

        @if(session()->has('errors'))
            <div class="alert alert-danger">
                {{ session()->get('errors') }}
            </div>
        @endif
    </div>
    <div class="row">
        <div class="col-lg-6 ">
            <div class="card" >
                <div class="card-body">
                    <h2 class="card-title">Required Attainment Per</h2>
                    <h4 class="card-title" style="color: maroon;">Attainment Per is used to highlight the threshold during CLOs and PLOs Attainment.
                    </h4>
                    <form class="form pt-3" method="POST" action="{{route('req-attainment-per-post')}}">
                        @CSRF

                        <input type="hidden" name="attainment_per_id"  value="{{$req_attainment[0]->id}}" >

                        <div class="form-group">
                            <label>Attainment Per</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon11"><i class="ti-pencil"></i></span>
                                </div>
                                <input type="number" name="attainment_per" value="{{$req_attainment[0]->attainment_per}}"  minlength="1" maxlength="2" required class="form-control" placeholder="Attainment Per">
                                <span class="validity"></span>
                            </div>
                        </div>
                        @if( $errors->first('attainment_per') )
                            <div class="text-danger">
                                {{ $errors->first('attainment_per') }}
                            </div>
                        @endif

                        <button type="submit" class="btn btn-success mr-2">Apply Changes</button>

                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection

