@extends('layout.main')
@section('title', 'Department Wise Employees')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    table thead {
        background: #00c282;
        color: #fff;
    }

    table thead tr th {
        text-transform: capitalize;
    }
</style>

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@yield('title')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                    <li class="breadcrumb-item active">@yield('title')</li>

                </ol>

            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">@yield('title')</h4>
            <div class="table-responsive m-t-40">
                <table id="myTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>S.NO</th>
                            <th>Emp Code</th>
                            <th>Name</th>
                            <th>Date Of Joining</th>
                            {{-- <th>Designation</th> --}}
                            <th>Salary</th>
                            <th>View</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $amount = 0;
                        ?>
                        @foreach ($dept_emp as $key => $val)
                            <?php
                            $amount += $val->gross_salary;
                            ?>
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td><span class="badge badge-cyan">{{ $val->emp_id }}</span></td>
                                <td>{{ $val->emp_name }}</td>
                                <td>{{ date('d M Y', strtotime(explode(' ', $val->initial_joining_date)[0])) }}</td>
                                {{--                            <td>{{$val->designation}}</td> --}}
                                <td>{{ number_format(round($val->gross_salary)) }}</td>
                                <td>
                                    <a href="{{ route('dashboard') }}?id={{ base64_encode($val->emp_id) }}"
                                        class="btn btn-sm btn-info">View</a>
                                    <a href="{{ url('/hr/all/dept/wise/emp/leaves/' . $val->emp_id) }}"
                                        class="btn btn-sm btn-warning">Leave Balance</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tr>
                        <td></td>
                        {{--                        <td></td> --}}
                        <td></td>
                        <td></td>
                        <td style="background-color: lightgreen; font-weight: bold">Total Department Salary</td>
                        <td style="background-color: yellow; font-weight: bold">{{ number_format(round($amount)) }}</td>
                        <td></td>

                    </tr>
                </table>
            </div>
        </div>
    </div>

@endsection

@section('script')

    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script>
        $(function() {
            $('#myTable').DataTable({
                responsive: true
            });
        });
    </script>
@endsection
