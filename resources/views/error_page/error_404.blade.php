@extends('layout.main')
@section('title','error')

@section('main')






    <div class="error-body text-center">
        <h1>404</h1>
        <h3 class="text-uppercase">Page Not Found !</h3>
        <p class="text-muted m-t-30 m-b-30">YOU SEEM TO BE TRYING TO FIND HIS WAY HOME</p>
        <a href="{{route('dashboard')}}" class="btn btn-info btn-rounded waves-effect waves-light m-b-40">Back to home</a> </div>






@endsection
@section('script')
    <script src="{{asset('/public/assets/node_modules/jquery/jquery-3.2.1.min.js')}}"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{asset('/public/assets/node_modules/popper/popper.min.js')}}"></script>
    <script src="{{asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <!--Wave Effects -->
    <script src="{{asset('/public/assets/dist/js/waves.js')}}"></script>
@endsection
