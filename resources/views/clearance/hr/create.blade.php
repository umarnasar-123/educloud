@extends('layout.main')
@section('title', 'Clearance Form')


@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">HR Clearance Level Form</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('clearance.hr.list') }}">HR Clearance Level Listing</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0);">HR Clearance Level</a></li>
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

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" role="tabpanel">
                            <div class="p-20"  x-data="addRemove()">
                                <form id="helpdeskform" action="{{ route('clearance.hr.store') }}" method="POST">
                                    @CSRF
                                    <div class="row">
                                        <div class="col-sm-4 nopadding">
                                            <div class="form-group">
                                                <select class="select2 custom-select form-control select2-hidden-adccessible required"  data-select2-id="emp_id" tabindex="-1" aria-hidden="true" id="emp_id" name="emp_id">
                                                    <option value="">--- Choose Employee ---</option>
                                                    @if(count($employees) > 0)
                                                        @foreach($employees as $key => $item)
                                                        <option value="{{$item->emp_id}}">{{$item->emp_name}} - {{$item->emp_id}}</option>  
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                     <div class="row">
                                        <div class="col-sm-4 nopadding">
                                            <div class="form-group">
                                                <select class="select2 custom-select form-control required department" id="department_id" name="hierarchy[0][department_id]">
                                                    <option value="">--- Choose Department Name ---</option>
                                                     @if(count($departments) > 0)
                                                        @foreach($departments as $key => $item)
                                                        <option value="{{$item->department_id}}">{{$item->department_name}}</option>  
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 nopadding">
                                            <div class="form-group">
                                                <select class="select2 custom-select form-control required levels" id="level_id" name="hierarchy[0][level_id]">
                                                    <option value="">--- Choose Employee of Department ---</option>
                                                    
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 nopadding">
                                            <div class="form-group">
                                                <div class="input-group">
                                                    <select class="select2 custom-select form-control required" id="level_no" name="hierarchy[0][level_no]">
                                                        <option value="">--- Choose Hierarchy Level ---</option>
                                                        <option value="1" selected>1</option>
                                                    </select>
                                                    <div class="input-group-append">
                                                        <button class="btn btn-success btn-more" @click="addNewField()" id="btn_more" type="button"><i class="fa fa-plus"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                      
                                    <div class="hooks">
                                        <template x-for="(field, index) in fields" :key="field.id">
                                            <div class="row">
                                                <div class="col-sm-4 nopadding">
                                                    <div class="form-group">
                                                        <select class="select2 custom-select form-control required department" data-id="department_id" :name="'hierarchy[' + (++index) + '][department_id]'">
                                                            <option value="">--- Choose Department Name ---</option>
                                                             @if(count($departments) > 0)
                                                                @foreach($departments as $key => $item)
                                                                <option value="{{$item->department_id}}">{{$item->department_name}}</option>  
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 nopadding">
                                                    <div class="form-group">
                                                        <select class="select2 custom-select form-control required levels" id="level_id" :name="'hierarchy[' + (index) + '][level_id]'">
                                                            <option value="">--- Choose Employee of Department  ---</option>
                                                            
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 nopadding">
                                                    <div class="form-group">
                                                        <div class="input-group">
                                                            <select class="select2 custom-select form-control required" id="level_no" :name="'hierarchy[' + (index) + '][level_no]'">
                                                                   <option :value="+1+index" x-text="+1+index"></option>
                                                            </select>
                                                            <div class="input-group-append">
                                                                <button class="btn btn-danger" @click="removeField(field)" type="button"><i class="fa fa-minus"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                      <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
    @section('script')
  
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script>
            $(document).ready(function () {

                let segment = '@if(!empty( Request::get("uuid")))  {{Request::get("uuid")}} @endif';
              
                if(segment != ''){
                    
                    setTimeout(() => {
                        $("#emp_id").select2();
                        $('#emp_id').val(Number(segment.trim())).trigger('change.select2');
                    } ,1000);
                }else{
                   
                    $("#emp_id").select2();
                }
                $(document).on('change','.department',function(e){

                    let dept_id = $(this).val(),
                        _this = $(this),
                        _options = ``;
                        $.ajax({
                            type: "POST",
                            url: '{{route("clearance.employee")}}',
                            data: {'dept_id' : dept_id, '_token' : '{{csrf_token()}}'},
                            dataType: 'json',
                            success: function (response) {
                               
                                $.each(response.data,function(i,e){
                                    _options += `<option value="${e.emp_id}">${e.emp_name}</option>`;
                                });
                                _this.parents().eq(2).find('.levels').html(_options);
                            }
                        });
                });
                
            });
           
        function addRemove() {
             
            return {
                fields: [],
                addNewField(field) {
                    this.fields.push({id: new Date().getTime() + this.fields.length,depart_id: '', level_id: '', level_no: '',});
                    if(this.fields.length >= 10){
                        toastr.warning('You cannot add more levels maximum limit is 10')
                        this.fields.splice(this.fields.indexOf(field), 1);
                    }
                    setTimeout(() => { $(document).find('.custom-select').select2(); },100)
                    // $(document).find('.custom-select').select2();
                },
                removeField(field) {
                    this.fields.splice(this.fields.indexOf(field), 1);
                    setTimeout(() => { $(document).find('.custom-select').select2(); },100)
                    // $(document).find('.custom-select').select2();
                }
                
            }
              
        }
        </script>


    @endsection