@extends('layout.main')
@section('title','ACL Check')

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">ACL Check</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active"><a href="{{route('dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item">ACL Check</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- Basic example section start -->
    <section id="basic-examples">
        <div class="card">
            <div class="card-content">
                <div class="card-body">
                    <div class="form-group">

                        <div class="row">
                            <div class="col-md-6">
                                <label class="control-label text-end col-md-3">Project Assigned</label>
                                <select class="form-control form-select select2" id="projects_check">
                                    <option value="">Projects</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="control-label text-end col-md-3">Faculties Assigned</label>
                                <select class="form-control form-select select2" id="faculties_check">
                                    <option value="">Faculties</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="control-label text-end col-md-3">Programs Assigned</label>
                                <select class="form-control form-select select2" id="programs_check">
                                    <option value="">Programs</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- // Basic example section end -->

@endsection

@section('script')
    <script>
        getACLProjects();
        getACLFacluties();
        getACLPrograms();
    </script>

@endsection

