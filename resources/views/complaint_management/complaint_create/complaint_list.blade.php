@extends('layout.main')
@section('title','Complain List')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Complain List</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>


                    <li class="breadcrumb-item active">Complain List</li>
                </ol>
                <a type="button" href="{{route('complaint-create')}}" class="btn btn-info m-l-15"><i class="fa fa-plus-circle"></i>Create New Ticket</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive m-t-40">
                <table id="config-table" class="table display table-bordered table-striped no-wrap">
                    <thead>
                    <tr>
                        <th>Ticket No</th>
                        <th>Ticket Date</th>
                        <th>Subject</th>
                        <th>Description</th>
                        <th>Ticket Process</th>
                        <th>Ticket Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($tickets as $item)
                       <tr>
                           <td>{{$item->ticket_no}}</td>
                           <td>{{date('d-m-Y', strtotime($item->ticket_date))}}</td>
                           <td>{{$item->subject}}</td>
                           <td>{{$item->description}}</td>
                           <td>{{$item->ticket_process}}</td>
                           <td>{{$item->ticket_status}}</td>
                           <td>
                               <a href="{{route('user-complain-history', $item->ticket_no)}}" style="{{ ($item->ticket_process) == 'Resolved' ? 'pointer-events: none;default;': '' }}"  class="btn btn-primary btn-sm">
                                   <i class="icon-pencil"></i>
                               </a>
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
            "order": [[ 0, "desc" ]]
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
