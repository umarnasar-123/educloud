@extends('layout.main')
@section('title','Family Details List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Family Details List</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item">Family Details List</li>

                    @if($details ==null)
               <a href="{{route('family-details-list-form')}}" class="btn btn-info d-none d-lg-block m-l-15"><i class="fa fa-plus-circle"></i>Add Family Details</a>

                    @elseif($details !=null)
                        <li class="breadcrumb-item">Information Already Added</li>

                    @endif
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Family Details Insurance</h4>
            {{--            <h6 class="card-subtitle">Last 4 Months</h6>--}}
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped color-table warning-table">
                    <thead>
                    <tr>
                        <th>S.NO</th>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Relation</th>
                        <th>DOB</th>
{{--                        <th>CNIC/B-Form</th>--}}
                        <th>Created Date</th>


                    </tr>
                    </thead>
                    <tbody>
                    @foreach($details as $key => $val)
                        <tr>
                            <td>{{++$key}}</td>
                             <td>{{$val->emp_id}}</td>
                            <td>{{$val->name}}</td>
                            <td>{{$val->relation}}</td>
                            <td>{{date('d-M-Y',strtotime($val->dob))}}</td>
{{--                            <td>{{$val->cnic_b_form}}</td>--}}
                            <td>{{date('d-M-Y H:i:s A',strtotime($val->created_at))}}</td>


                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>








@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/wizard/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>

    <script src="{{ asset('public/assets/node_modules/inputmask/dist/min/jquery.inputmask.bundle.min.js') }}"></script>
    <script>
        $(function () {
            $('#myTable').DataTable();
            var table = $('#example').DataTable({
                "columnDefs": [{
                    "visible": false,
                    "targets": 2
                }],
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25
            });
        });

    </script>

@endsection
