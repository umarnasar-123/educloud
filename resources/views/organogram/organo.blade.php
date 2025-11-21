@extends('layout.main')
@section('title','Employee Organogram')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Employee Organogram</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Employee Organogram</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
<input type="text" id="orgId" value="{{request('id')}}">
            <div class="card">

                <div class="card-body">
                    <h4 class="card-title"></h4>
                    <h6 class="card-subtitle"></h6>
                    <div style="width:100%; height:700px;" id="tree"/>
                </div>

            </div>




        </div>

    </div>


@endsection


@section('script')
    <script src="{{asset('public/assets/dist/js/organogram/orgchart.js')}}"></script>

    <script>
        $(document).ready(function (){

            var orgId = $("#orgId").val();
            var _token = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('ajax-organogram') }}",
                type: "POST",
                data: {_token:_token,
                    orgId:orgId},
                success: function (response) {
                    //console.log(response);
                    //var jsonData = JSON.parse(response);

                    //console.log(jsonData);

                    $.each(response,function(key,value){

                    })


                    //Organogram Code
                    var chart = new OrgChart(document.getElementById("tree"), {
                        nodeBinding: {
                            field_0: "name"
                        },
                        nodes: [
                            { id: 1, name: "Amber McKenzie" },
                            { id: 2, pid: 1, name: "Ava Field" },
                            { id: 3, pid: 1, name: "Peter Stevens" }
                        ]
                    });
                    //Organogram Code
                }
            });



        });
    </script>
@endsection
