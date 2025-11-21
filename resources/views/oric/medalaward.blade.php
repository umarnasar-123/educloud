@extends('layout.main')
@section('title', 'Downloadable Forms')

@section('main')
    <style>
        /* Gold Card Design */
        .gold-card {
            background-image: url(https://img.freepik.com/free-vector/abstract-wave-lines-gold-color-isolated-white-background_433751-314.jpg);
            /* background: linear-gradient(192deg, #fbe362, #c89617);
        border: 2px solid #daa520; */
            /* width: 35%; */
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(192, 146, 30, 0.5);
            position: relative;
            overflow: hidden;
            height: 236px;
        }
        .loader {
            display: none;
            position: fixed;
            /* or 'absolute' depending on your layout needs */
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 16px solid #f3f3f3;
            border-top: 16px solid #3498db;
            border-radius: 50%;
            width: 120px;
            height: 120px;
            animation: spin 2s linear infinite;
            z-index: 9999;
            /* Adjust this value based on your needs */
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
        .gold-card::before {
            content: '';

            position: absolute;
            top: -50%;
            left: -50%;
            /* width: 200%; */
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.1));
            transform: rotate(45deg);
            pointer-events: none;
        }

        .shaheed {
            padding: 2px;
            background-color: #f1eecb47;
        }

        .profile-image {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-size: cover;
            background-position: center;
            margin: 0 auto 20px;
            border: 4px solid #8e610c;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .detail-item {
            margin-bottom: 15px;
            font-size: 10px;
            background: rgba(255, 215, 0, 0.1);
            padding: 5px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(218, 165, 32, 0.3);
        }

        .detail-item b {
            display: block;
            font-weight: 700;
            color: #333;
        }

        .detail-item span {
            display: block;
            color: #0c0b0b;
            font-weight: 500;

        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.15.10/dist/sweetalert2.min.css" rel="stylesheet">
    <div class="container-fluid" style="background-color: white; padding: 20px;">
        <div class="loader"></div>
        <div class="row mt-3">
            <div class="col-12">
                <div class="row">
                    <div class="card gold-card col-md-4">
                        <div class="card-body">
                            <h6 class="card-title shaheed">Shaheed Hakim Said Gold Medal Award</h6>
                            {{-- <hr> --}}
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    @php
                                        $student = DB::table('students_enrollment')
                                            ->leftjoin(
                                                'students_pictures',
                                                'students_pictures.student_id',
                                                '=',
                                                'students_enrollment.student_id',
                                            )
                                            ->where('students_enrollment.student_id', $data->student_id)
                                            ->first();
                                        $imageData =
                                            $student && $student->pic
                                                ? 'data:image/jpeg;base64,' . base64_encode($student->pic)
                                                : '';
                                    @endphp
                                    <div class="profile-image" style="background-image: url({{ $imageData }});"></div>
                                </div>
                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="detail-item">
                                                <b>Student ID:</b>
                                                <span>{{ $data->student_id }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <b>Father Name:</b>
                                                <span>{{ $data->father_name }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <b>CGPA:</b>
                                                <span>{{ $data->cgpa }}</span>
                                            </div>
                                            
                                           
                                        </div>
                                        <div class="col-md-6">
                                            <div class="detail-item">
                                                <b>Student Name:</b>
                                                <span>{{ $data->student_name }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <b>Academic Score:</b>
                                                <span>{{ $data->academic_marks }}</span>
                                            </div>
                                            <div class="detail-item">
                                                <b>Achievement Score:</b>
                                                <span>{{ $data->achievement_marks }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card col-md-8">
                        <div class="card-body">
                            <h4 class="card-title">Document list</h4>
                            <div class="table-responsive m-t-40">
                                <table id="myTable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Sno</th>
                                            <th>Award type</th>
                                            <th>Achievement type </th>

                                            <th>Docs</th>

                                            {{-- <th>Award status</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($list as $key => $value)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $value->award_type }}</td>
                                                <th>{{ $value->domain_title }}</th>
                                                <th><a target="_blank"
                                                        href="{{ url('https://sp.hamdard.edu.pk/public/medalawards/docs/' . $value->docs) }}">{{ $value->docs }}</a>
                                                </th>


                                            </tr>
                                        @endforeach


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                 
                </div>
                <div class="card col-md-12">
                    <div class="card-body">
                        <h4 class="card-title">Description</h4>

                         <span>
                            {{ $data->description}}
                         </span>
                    </div>
                </div>
                <div class="row">
                    
                    
                    <div class="card col-md-6">
                        <div class="card-body">
                            <h4 class="card-title">Add Mark</h4>
                            <div class="row">
                                 <input type="hidden" name="award_id" id="award_id" value="{{$data->id}}">
                                <div class="col-md-5">
                                    <label for="">Skills & Proficiency(30)</label> <br>
                                    <input type="number" id="skills" name="skills" min="0" max="10" value="0" class="form-control">
                                </div>
                                <div class="col-md-5">
                                    <label for="">Interview(10)</label> <br>
                                    <input type="number" id="interview" name="interview" min="0" max="10" value="0" class="form-control">
                                </div>
                                <hr>
                                <div class="col-md-2">
                                    <label for=""></label> <br>
                                   <button type="button" id="add_marks" class="btn btn-primary"> Upload</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card col-md-12">
                        <div class="card-body">
                            <h4 class="card-title">Marks list</h4>
                            @php
                                $marks = DB::table('medal_award_scores')
                                ->join('employees','employees.emp_id','=','medal_award_scores.marks_by')
                                ->where('award_id', $data->id)
                                ->get();
                            @endphp
                            <div class="table-responsive m-t-40">
                                <table id="myTable1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Sno</th>
                                            <th>Skills Marks</th>
                                            <th>Interview Marks </th>

                                            <th>Entry By</th>

                                            {{-- <th>Award status</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($marks as $key => $value)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $value->skill_marks }}</td>
                                                <th>{{ $value->interview_marks }}</th>
                                                <th>{{ $value->emp_name }}
                                                </th>


                                            </tr>
                                        @endforeach


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
     $('#add_marks').on('click', function(e) {
              alert('hi')
              $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{ route('submit.achievement') }}", // Route to handle form submission
                type: "POST",
                data: {
                    award_id:  $('#award_id').val(),
                    skills: $('#skills').val(),
                    interview: $('#interview').val(),

                },
                beforeSend: function() {
                            $('.loader').show();
                    $('#add_marks').prop('disabled',true)

                        },
                        complete: function() {
                    $('#add_marks').prop('disabled',false)

                            $('.loader').hide();
                        },
                success: function(response) {
                   
                    // $('#achievement-form')[0].reset(); // Reset the form

                    if(response.status == false)
                {
                    swal.fire('error',
                    response.msg, "error");
                }
                else{
                    // $('#add_marks').prop('disabled',true)
                    swal.fire('Operation Successful',
                    response.msg, "success");
                    var newRow = `
                    <tr>
                        <td>${$('#myTable tbody tr').length + 1}</td>
                        <td>${$('#skills').val()}</td>
                        <td>${$('#interview').val()}</td>
                        <td>${response.data}</td>
                    </tr>
                `;

                $('#myTable1 tbody').append(newRow);

                // Reset form values
                $('#skills').val(0);
                $('#interview').val(0);

                    // $('#achievement-form')[0].reset();
                }
                },
                
            });
        });
</script>
    <script>
        $(document).ready(function() {
            $('#myTable').DataTable({
                order: [
                    [0, 'asc']
                ],
                responsive: true,
             
            });

           
        });
    </script>
@endsection
