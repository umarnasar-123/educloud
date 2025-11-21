@extends('layout.main')
@section('title','Edit Tax Record')

@section('main')



        <div class="row">
            <div class="col-md-12">
                @if(session()->has('status'))
                    <div class="alert alert-success">
                        {{ session()->get('status') }}
                    </div>
                @endif

                @if(session()->has('errors'))
                    <div class="alert alert-danger">
                        {{ session()->get('errors') }}
                    </div>
                @endif
                <div class="card bg-light mt-3">
                    <div class="card-header">
                        Edit Tax Record
                    </div>
                    <div class="card-body">
                        <form action="{{route('import-tax-update')}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Employee Code</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="emp_code" placeholder="Employee Code" value="{{$record->emp_code}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Employee Name</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="employee_name" placeholder="Employee Name" value="{{$record->employee_name}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Designation</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="designation" placeholder="Designation" value="{{$record->designation}}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>CNIC</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="cnic" placeholder="CNIC" value="{{$record->cnic}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-5" >
                                    <div class="form-group" id="">
                                        <label>Address</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="address" placeholder="Address" value="{{$record->address}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3" >
                                    <div class="form-group" id="">
                                        <label>City</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="city" placeholder="City" value="{{$record->city}}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Project</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="project" placeholder="Project" value="{{$record->project}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Faculty</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="faculty" placeholder="Faculty" value="{{$record->faculty}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Department</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="department" placeholder="Department" value="{{$record->department}}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>NTN</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="ntn" placeholder="NTN" value="{{$record->ntn}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Section</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="section" placeholder="Section" value="{{$record->section}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Tax Code</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="tax_code" placeholder="Tax Code" value="{{$record->tax_code}}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Years</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="years" placeholder="Years" value="{{$record->years}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>On Account of</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="on_account" placeholder="On Account of" value="{{$record->on_account}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Tax Salary</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="tax_salary" placeholder="Tax Salary" value="{{$record->tax_salary}}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Deposit Date</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="deposit Date" placeholder="Deposit Date" value="{{$record->deposit_date}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Cheque</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="cheque" placeholder="Cheque" value="{{$record->cheque}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Bank</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="bank" placeholder="Bank" value="{{$record->bank}}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>Tax Amount</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="tax_amount" placeholder="Tax Amount" value="{{$record->tax_amount}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>CPR</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="cpr" placeholder="CPR" value="{{$record->cpr}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4" >
                                    <div class="form-group" id="">
                                        <label>PSID</label>
                                        <div class="input-group mb-3">

                                            <input type="text" class="form-control" name="psid" placeholder="PSID" value="{{$record->psid}}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="id" value="{{request('id')}}">
                            <button id="submitBtn" type="submit" class="btn btn-success mr-2">Update</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>


@endsection


@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>

    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->

    <script>
        $(document).ready(function () {
            // responsive table
            $('#example23').DataTable({

                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
            $('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');

        });


    </script>
@endsection
