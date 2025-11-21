@extends('layout.main')
@section('title', 'Clearance Form')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Resignation Form</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('resign.show') }}">Resign Listing</a></li>
                    <li class="breadcrumb-item active"><a href="">Resignation Form</a></li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" role="tabpanel">
                            <div class="p-20">
                                <form id="heform" action="{{ route('resign.store') }}" enctype="multipart/form-data" method="POST">
                                    @CSRF
                                        <div class="row justify-content-around text-left">
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label>Name of Employee:</label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" id="emp_name" value="{{ auth()->user()->emp_name }}" name="emp_name"
                                                            class="form-control" readonly="readonly">
                                                        <input type="hidden" value="{{ auth()->user()->emp_id }}" name="emp_id" />
                                                    </div>
                                                </div>
                                            </div>
    
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label>Father's Name:</label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" value="{{ auth()->user()->father_name }}" id="father_name" name="father_name"
                                                            class="form-control" readonly="readonly">
                                                    </div>
                                                </div>
                                            </div>
    
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label>Designation:</label>
                                                    <div class="input-group mb-3">
                                                        <input type="text" name="designation"  value="{{ !empty(auth()->user()->designation) ? auth()->user()->designation->designation : '' }}" name=""
                                                            class="form-control" readonly="readonly">
                                                        @if( !empty(auth()->user()->designation)) 
                                                        <input type="hidden" value="{{ auth()->user()->designation->designation_id }}" name="designation_id" />
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
    
                                            
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label>Mobile No:</label>
                                                    <div class="input-group mb-3">
                                                        <input type="number" id="cell_no" name="cell_no" value="{{ auth()->user()->cell_no }}"
                                                            class="form-control" readonly="readonly">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-11">
                                                <div class="form-group">
                                                    <label>Reason:</label>
                                                    <div class="input-group mb-3">
                                                        <textarea   required class="form-control text-resign-reason border-dark" rows="6" name="reason"></textarea>
                                                    </div>
                                                 
                                                </div>
                                                <p class="reason-count text-right">Characters 750</p>
                                            </div>

                                            <div class="col-md-11">
                                                <div class="form-group">
                                                    <label>Upload Document:(Optional)</label>
                                                    <div class="input-group mb-3">
                                                        <label for="fileUpload" class="file-upload btn btn-secondary btn-block label-file rounded-pill"><i class="fa fa-upload mr-2"></i>Browse for file ...
                                                        </label>
                                                        <input id="fileUpload" class="d-none" name="doc_file" type="file">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>

                                        <div class="col-md-12 text-center">
                                            @if(auth()->user()->resign_status)
                                                <button type="button" disabled="true" class="w-25 p-2 btn btn-success">Submitted</button>

                                            @else
                                                <button type="submit" class="w-25 p-2 btn btn-success">Submit</button>
                                            @endif
                                        </div>
                                           
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endsection
    @section('script')
    
        <script>
            
            $(document).ready(function () {
               
                $('.text-resign-reason').on('keyup', function (e) {
                    
                    let _this = $(this);
                    if(_this.val().length >= 750){ $(_this).prop('maxlength', '750'); $('.reason-count').css('color','red'); $('.reason-count').text('Maximum characters is 750'); }
                    else if(_this.val().length <= 750){ $('.reason-count').text('Characters 750'); $('.reason-count').css('color','#333'); }
                });

                $(document).on('change','#fileUpload',function() {
                   
                    $('.file-upload').text($(this)[0].files[0].name);
                    // $('.label-file').parent().find('#fileUpload').remove();
                    // $('.label-file').after(`<input id="fileUpload" class="d-none" name="doc_file" type="file">`);
                });
               
            });
        </script>


    @endsection