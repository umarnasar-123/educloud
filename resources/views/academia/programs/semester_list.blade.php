@extends('layout.main')
@section('title','Semester List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Semester List</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>

                    <li class="breadcrumb-item active">Semester List</li>
                </ol>
                <a type="button" href="{{route('semester-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Create Semester</a>
            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-body">

            <div class="table-responsive m-t-40">
                <table id="config-table" class="table display table-bordered table-striped no-wrap">
                    <thead>
                    <tr>
                        <th>Semester ID</th>
                        <th>Semester Name</th>
                        <th>S.No</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php
                    $key = 1;
                    @endphp
                    @foreach($semesters as $item)
                       <tr>
                           <td>{{$item->semester_id}}</td>
                           <td>{{$item->semester_name}}</td>
                           <td>{{$item->sno}}</td>
                           <td>
                               <a href="{{route('semester-edit',$item->semester_id)}}" class="btn btn-primary">Edit</a>
                           </td>
                       </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
@section('script')


    <script>
        $('#config-table').DataTable({
            responsive: true,
            'lengthMenu': [[10, 25, 50,100, -1], [10, 25, 50,100, "All"]],
        });
        // Handle click on "Expand All" button
        $('#btn-show-all-children').on('click', function(){
            // Expand row details
            table.rows(':not(.parent)').nodes().to$().find('td:first-child').trigger('click');
        });

        // Handle click on "Collapse All" button
        $('#btn-hide-all-children').on('click', function(){
            // Collapse row details
            table.rows('.parent').nodes().to$().find('td:first-child').trigger('click');
        });

    </script>
@endsection
