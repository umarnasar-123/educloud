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


                    <li class="breadcrumb-item "><a href="{{route('ad-product-list')}}">Wearhouse Product List</a> </li>
                    <li class="breadcrumb-item active">Admin Add Product</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form class="form pt-3" action="{{route('product.update',$product)}}" method="POST" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <h6 class="card-subtitle">Product Code :: <span class="badge badge-success">{{$product_code}}</span></h6>
                        <input type="hidden" value="{{$product_code}}" name="product_code">
                        <div class="row">
                            <div class="col-md-6" >
                                <div class="form-group">
                                    <label>Product Name</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon120"><i class="ti-arrow-right"></i></span>
                                        </div>
                                            <input type="text" class="form-control" name="product_name" placeholder="Product Name" value="{{$product->product_name}}" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Category</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon22"><i class="ti-arrow-right"></i></span>
                                        </div>
                                        <select class="form-control form-select select2" name="category_id" id="category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach($products_categories as $key => $category)
                                                <option value="{{$category->id}}" {{($product->category_id ==$category->id)? "selected='true'":"" }}>{{$category->category_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Quantity</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon22"><i class="ti-arrow-right"></i></span>
                                        </div>
                                        <input type="number" class="form-control" name="qty" id="qty" value="{{$stock}}" placeholder="Quantity" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" >
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Unit</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon22"><i class="ti-arrow-right"></i></span>
                                        </div>
                                        <select class="form-control form-select select2" name="unit_id" id="unit_id" required>
                                            <option value="">Select Unit</option>
                                            @foreach($products_units as $key => $unit)
                                                <option value="{{$unit->id}}"  {{($product->unit ==$unit->id)? "selected='true'":"" }}>{{$unit->unit_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Sub Category</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon22"><i class="ti-arrow-right"></i></span>
                                        </div>
                                        <select class="form-control form-select select2" name="sub_category_id" id="sub_category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach($products_sub_categories as $key => $sub_category)
                                                <option value="{{$sub_category->id}}"   {{($product->sub_category_id ==$sub_category->id)? "selected='true'":"" }}>{{$sub_category->sub_category_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Purchase Price</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon22"><i class="ti-arrow-right"></i></span>
                                        </div>
                                        <input type="number" class="form-control" name="purchase_price" id="purchase_price" value="{{$product->purchase_price}}" placeholder="Quantity" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12">
                            <h4 class="card-title">Product Image</h4>
                            <input type="file" name="product_image" id="product_image" class="dropify" />
                        </div>
                        <textarea id="mymce" name="product_desc"></textarea>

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
