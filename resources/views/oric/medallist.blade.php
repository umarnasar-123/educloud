@extends('layout.main')
@section('title', 'Downloadable Forms')

@section('main')

<link href="
https://cdn.jsdelivr.net/npm/sweetalert2@11.15.10/dist/sweetalert2.min.css
" rel="stylesheet">
<div class="container-fluid" style="background-color: white; padding: 20px;">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Gold Medal Award</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <div class="col-md-4"></div>
                </ol>
            </div>
        </div>
    </div>
    <!-- row tab1 -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Shaheed Hakim Said Gold Medal Award</h4>
                    <hr>
                  
                </div>
            </div>

            <div class="card-body">
                <h4 class="card-title">Submission List</h4>
                <div class="table-responsive m-t-40">
                    <table id="myTable" class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>Sno</th>
                            <th>Form ID</th>
                            <th>Student ID</th>
                            <th>Student name</th>
                            <th>Project</th>
                            <th>Faculty</th>
                            <th>Program</th>
                            <th>CGPA</th>
                            <th>Academic score (10)</th>
                            <th>Achievement score (50)</th>
                            <th>Form Status</th>
                            <th>Submitted at</th>
                            <th>Action</th>
                            {{-- <th>Award status</th> --}}
                        </tr>
                        </thead>
                        <tbody>
                            @foreach($list as $key => $value)
                            <tr>
                                
                                <td>{{$key + 1}}</td>
                                <td>{{$value->id}}</td>
                                <td>{{$value->student_id}}</td>
                                <td>{{$value->student_name}}</td>
                                <td>{{$value->project}}</td>
                                <td>{{$value->faculty}}</td>
                                <td>{{$value->program}}</td>

                                <td>{{$value->cgpa}}</td>

                            
                            <th>{{$value->academic_marks}}</th>
                            <th>{{$value->achievement_marks}} </th>

                            <td><button class="@if ($value->approval_status =='approved')
                                btn btn-primary
                           @else
                               btn btn-warning
                           @endif">{{  $value->approval_status}}</button></td>
                           <td>{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $value->created_at)->format('j-M-Y')}}</td>

     {{-- <td><button class="@if ($value->award_status =='awarded')
        btn btn-primary
    @else
       btn btn-warning
    @endif">{{  $value->approval_status}}</button></td> --}}
         <td><a target="_blank" href="{{url('/medalaward/form/'.$value->id)}}" class="btn btn-primary" >Open Document</a></td>
                                   
    </tr>
                            @endforeach
                        
    
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Add New Achievement Section -->
           
        </div>
    </div>
</div>
@endsection
@section('script')
<script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
<script>
       $(document).ready(function() {

$('#myTable').DataTable({
    dom: 'Bfrtip',
    order: [[0, 'asc']],
    responsive: true,

    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ]
});
$('.buttons-copy, .buttons-csv, .buttons-print, .buttons-pdf, .buttons-excel').addClass('btn btn-primary mr-1');
});
</script>
@endsection

