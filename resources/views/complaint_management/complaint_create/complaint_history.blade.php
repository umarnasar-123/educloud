@extends('layout.main')
@section('title','Complain History')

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
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Ticket History</a>
                    <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false">Ticket Activity/Reply</a>
                </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <h3 class="mt-3">
                        Ticket History
                    </h3>
                    @foreach($ticket_history as $item)
                    <div class="row mt-3" style="border-bottom: 2px solid #d8d8d8;">
                        <div class="col-md-10">
                            <div class="d-flex">
                                <i class="ti-user" style="height: 35px; width: 35px;background-color: #00A6C4;padding: 10px;border-radius: 20px;color: white;"></i>
                                <div class="ml-2 mt-2">
                                    <p style="line-height: 0;">{{$item->description}}</p>
                                    <p style="line-height: 0;">{{$item->processing_type}}</p>
                                    <p style="line-height: 0;">{{$item->emp_name}}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div style="text-align: center;background: #cecdcd;display: inline-block;padding: 0px 10px;color: #848484;">
                                <div>{{date("Y-m-d",strtotime($item->processing_date))}}</div>
                                <div>{{$item->processing_time}}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                    <h3 class="mt-3">Ticket History/Reply</h3>
                    <div class="row">
                        <div class="col-md-12">
                            <form action="{{route('userMesg')}}" method="POST">
                                @csrf
                                <label for="description" class="form-control-label mt-2">Description</label>
                                <input type="hidden" name="ticket_no" value="{{$tickets[0]->ticket_no}}">
                                <textarea class="form-control" name="description" id="description"  rows="6"></textarea>
                                <button class="btn btn-success float-right mt-2" type="Submit">Approve</button>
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
