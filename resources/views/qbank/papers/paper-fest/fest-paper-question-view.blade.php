@extends('layout.main')
@section('title', 'Questions Management Approval')

@section('script')
    <style>
        .custom-card {
            transition: transform 0.3s, box-shadow 0.3s ease-in-out;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2), 0px 6px 12px rgba(0, 0, 0, 0.1);
            border: none;
            /* Optional: removes card borders */
        }

        .custom-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0px 12px 24px rgba(0, 0, 0, 0.3), 0px 16px 32px rgba(0, 0, 0, 0.2);
        }

        .custom-card.new {
            border-left: 5px solid #f5f6f7;
            /* Optional: adds a left border for 'new' cards */
        }
    </style>
@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Questions List By this Offer No {{ $data[0]->offer_no }}
                {{ $data[0]->program_short_name ?? '' }}
                {{ $data[0]->faculty_short_name ?? '' }}

                {{ $data[0]->course_title ?? '' }} Teacher : ({{ $data[0]->emp_name ?? '' }})</h4>
        </div>

    </div>
    

    <div class="card">
        <div class="card-body">
            {{--            <ol style="text-justify: auto;font-weight: 600;color: #800000"> --}}
            {{--                <li>This page is used to define Courses, its Prerequisite, Course Outlines, Course Learning Outcomes and CLO to PLO Mapping.</li> --}}
            {{--                <li>Every Faculty has their own Courses mapped to Faculty Programs.</li> --}}
            {{--            </ol> --}}
            {{--            <h4 class="card-title">Courses List</h4> --}}
            <div class="table-responsive">

                <table id="example23" class="display  table table-hover table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                           

                            <th>S.No</th>
                            <th>Question & Options</th>

                         
                            <th>
                                ClOs
                            </th>
                      
                            <th>Q-Marks</th>
                    


                            {{-- <th>Difficulty</th> --}}
                          
                           
                            {{-- <th>Mid/Final Term</th> --}}
                        

                            <th>Status</th>
                         




                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($data as $key => $item)
                            <tr>
                          

                                <td>{{ ++$key }}</td>


                                <td>{{ $item->question ?? '' }}
                                    {{-- @if (isset($item->imagename))
                                        <a target="_blank"
                                            href="{{ url('image/f-questions/' . bin2hex(base64_encode($item->imageid))) }}">Click
                                            Me to Show Image</a>
                                    @endif --}}
                                    @if (isset($item->imagename))
                                        <img src="{{ url('public/qbank/fest_image_upload/' . $item->imagename) }}"
                                            alt="Image" class="img-fluid img-thumbnail"
                                            style="max-width: 20%; max-height: 20%; cursor: pointer;"
                                            onclick="showImageModal('{{ url('public/qbank/fest_image_upload/' . $item->imagename) }}')">
                                    @endif

                                    <!-- Modal -->
                                    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog"
                                        aria-labelledby="imageModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="imageModalLabel">Image Preview</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body text-center">
                                                    <img id="modalImage" src="" alt="Image" class="img-fluid"
                                                        style="max-width: 100%; height: auto;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <p></p>
                                    <p style="text-decoration: underline">
                                        <b> Options </b>
                                    </p>
                                    <p style="{{ $item->optionstatus1 == 1 ? 'color: blue;' : '' }}">
                                        {{ $item->answeroption1 }}
                                    </p>
                                    <p style="{{ $item->optionstatus2 == 1 ? 'color: blue;' : '' }}">
                                        {{ $item->answeroption2 }}
                                    </p>
                                    <p style="{{ $item->optionstatus3 == 1 ? 'color: blue;' : '' }}">
                                        {{ $item->answeroption3 }}
                                    </p>
                                    <p style="{{ $item->optionstatus4 == 1 ? 'color: blue;' : '' }}">
                                        {{ $item->answeroption4 }}
                                    </p>
                                    <p style="{{ $item->optionstatus5 == 1 ? 'color: blue;' : '' }}">
                                        {{ $item->answeroption5 }}
                                    </p>
                                </td>
                           

                                <td>{{
                                     isset($item->q_clo_column)
                                     ? $item->q_clo_column . ' & ' . $item->q_plo_column : ''
                                            }}
                                </td>
                         
                                    <td>{{ $item->q_marks ?? 'N/A' }}</td>
                             

                             
                                {{-- <td>{{ $item->q_type_term ?? 'N/A' }}</td> --}}

                                <td>
                                    <span
                                        class=" {{ $item->status == 'Approved' ? 'btn-success' : ($item->status == 'New' ? 'btn-info' : ($item->status == 'Reverted' ? 'btn-primary' : '')) }} ">{{ strtoupper($item->status) ?? '' }}</span>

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
 


    <script>
        $(document).ready(function() {

            $('#example23').DataTable({

                dom: 'Bfrtip',
                order: [
                    [0, 'asc']
                ],
                responsive: false,
                paging: false,
                scrollX: true,
                buttons: [

                ]
            });
            $('#top-scroll').on('scroll', function() {
                $('#example_wrapper .dataTables_scrollBody').scrollLeft($(this).scrollLeft());
            });



        });
        // $('#myTable').DataTable({
        //     responsive: true
        // });
    </script>

    {{-- delete ajax --}}
    <script>
        function showImageModal(imageUrl) {
            // Set the modal image src dynamically
            document.getElementById('modalImage').src = imageUrl;
            // Show the modal
            $('#imageModal').modal('show');
        }

       
    </script>

@endsection
