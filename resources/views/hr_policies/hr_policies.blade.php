@extends('layout.main')
@section('title','Hr Policies')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Hr Policies</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item active">Hr Policies</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">HR Policies</h4>
            {{--            <h6 class="card-subtitle">Last 4 Months</h6>--}}
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped full-color-table full-warning-table hover-table ">
                    <thead>
                    <tr>
                        <th>S.NO</th>
                        <th>Policy</th>
                        <th>View</th>


                    </tr>
                    </thead>
                    <tbody>
{{--                    <?php--}}
{{--                    $array=[2,3,4,5,7,17,22,24,28,31,32,33];--}}
{{--                    $i=1;--}}
{{--                    $j=1;--}}

{{--                    ?>--}}
{{--                    @foreach($policies as $key => $val)--}}
{{--                        <?php--}}

{{--                        if(!in_array($i,$array)){--}}
{{--                        ?>--}}

{{--                        <tr>--}}
{{--                            <td>{{$j}}</td>--}}
{{--                            <td>{{$val->doc_name}}</td>--}}
{{--                            <td><a href="<?=url('/public/privacy_policy')?>{{explode('DOC',$val->doc_file_loc)[1]}}" target="_blank">View</a></td>--}}
{{--                        </tr>--}}

{{--                        <?php--}}
{{--                        $j++;--}}
{{--                        }--}}
{{--                        $i++;--}}
{{--                        ?>--}}
{{--                    @endforeach--}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@section('script')

    <script src="{{asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js')}}"></script>
    <script>
        $(function () {
            $('#myTable').DataTable({
                responsive: true
            });

        });

    </script>
@endsection

