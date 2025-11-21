@extends('layout.main')
@section('title','Admin Add Product Form')

@section('main')

    <link href="{{asset('public/assets/node_modules/dropify/dist/css/dropify.min.css')}}" rel="stylesheet">
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Admin Edit Product Form</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>


                    <li class="breadcrumb-item "><a href="{{route('vendor-list')}}">Vendor Product List</a> </li>
                    <li class="breadcrumb-item active">Admin Add Product</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form class="form pt-3" action="{{route('vendor.update',$vendor)}}" method="POST" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <div class="row">
                            <div class="col-md-6" >
                                <div class="form-group required">
                                    <label>Vendor Name</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon120"><i class="ti-arrow-right"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="vendor_name" placeholder="Vendor Name" value="{{$vendor->vendor_name}}" required>
                                        @if ($errors->has('vendor_name'))
                                            <div class="alert alert-danger" role="vendor_name">
                                                <h4 class="alert-heading"> {{ $errors->first('vendor_name') }}</h4>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Address</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon120"><i class="ti-arrow-right"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="address" value="{{$vendor->address}}" placeholder="Vendor Address" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" >
                                <div class="form-group required">
                                    <label>Phone</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon120"><i class="ti-arrow-right"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="phone" value="{{$vendor->phone}}" placeholder="Vendor Phone" required>
                                        @if ($errors->has('phone'))
                                            <div class="alert alert-danger" role="phone">
                                                <h4 class="alert-heading"> {{ $errors->first('phone') }}</h4>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Vendor Email</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon120"><i class="ti-arrow-right"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="email" value="{{$vendor->email}}" placeholder="Vendor Email" >
                                    </div>
                                </div>

                            </div>
                        </div>

                        <button type="submit" class="btn btn-success mr-2 mt-3">Submit</button>
                        <button type="submit" class="btn btn-dark mt-3">Cancel</button>
                    </form>
                </div>
            </div>
        </div>

    </div>


@endsection


@section('script')
    <script src="{{asset('public/assets/node_modules/tinymce/tinymce.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/dropify/dist/js/dropify.min.js')}}"></script>
    <script>
        $(document).ready(function() {
            $('.dropify').dropify();
            if ($("#mymce").length > 0) {
                tinymce.init({
                    selector: "textarea#mymce",
                    theme: "modern",
                    height: 300,
                    plugins: [
                        "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                        "save table contextmenu directionality emoticons template paste textcolor"
                    ],
                    toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | l      ink image | print preview media fullpage | forecolor backcolor emoticons",

                });
            }
        });
    </script>
@endsection
