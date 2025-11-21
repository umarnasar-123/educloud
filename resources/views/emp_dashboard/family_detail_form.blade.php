@extends('layout.main')
@section('title', 'Add Family Details Insurance')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }

    .expened-text {
        /*min-width: 200px;*/
        display: block;
        width: 100%;
        padding: 8px 8px;
        font-size: 12px;
        line-height: 1.5;
        color: #495057;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .expened-text:focus {
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    #myTable tbody tr:not(:first-child) select option:nth-child(2) {
        display: none;
    }
</style>

@section('main')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Add Family Details</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('family-details-list') }}">Family Details List</a></li>
                    <li class="breadcrumb-item active">Add Family Details</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">@yield('title')</h4>
            <div class="nav nav-tabs" id="nav-tab" role="tablist"
                style="gap: 3px; display: grid !important;grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr !important;  border-block-start: 2px solid #343a40;
                        padding-top: 10px;padding-bottom: 2%;">
                <a href="{{ route('family-details-list-form') }}" type="button" class="btn btn-dropbox Btn"
                    id="create_form">Create New</a>
            </div>

            <form id="family_detail_form">
                @csrf
                <div align="right">
                    <button id="add_new_row" type="button" class="btn btn-primary submitted">
                        <i class="fa fa-plus"></i> Add Row
                    </button>

                    <button type="button" id="deleteSelected" class="btn btn-dribbble submitted"><svg
                            xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16" height="16"
                            fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                            <path
                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                            <path
                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                        </svg>Delete
                    </button>
                </div>

                <table id="myTable" border="1" class="display nowrap table table-hover table-striped table-bordered">
                    <thead class="bg-success text-white">
                        <tr>
                            <th style="text-align:center;"> <input type="checkbox" id="SelectAllRow"></th>
                            <th>Relation</th>
                            <th>Name</th>
                            <th>DOB</th>
                            {{-- <th>CNIC/B-Form1</th> --}}
                            <th>AGE</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{--                    <tr> --}}
                        {{--                        <td> --}}
                        {{--                            <select name="adv[0][relation]" class="last_textbox"> --}}
                        {{--                                <option value="">-Select-</option> --}}
                        {{--                                <option value="Husband">Husband</option> --}}
                        {{--                                <option value="Wife">Wife</option> --}}
                        {{--                                <option value="Son">Son</option> --}}
                        {{--                                <option value="Daughter">Daughter</option> --}}
                        {{--                            </select> --}}
                        {{--                            <input type="hidden" id="counter" value="1"> --}}
                        {{--                        </td> --}}
                        {{--                           <td> <input type="text" name="adv[0][name]" class="textbox name" ></td> --}}
                        {{--                        <td><input type="text" name="adv[0][dob_date]" class="textbox dobDate" ></td> --}}
                        {{--                        <td><input type="text" name="adv[0][cnic]" class="textbox cnic" ></td> --}}
                        {{--                    </tr> --}}
                    </tbody>
                </table>
                <br>
                <br>
                <button type="button" id="save" class="btn btn-clr save">Save</button>
            </form>
        </div>
    </div>

    @php
        $user = Session::get('userinfo');
        $firstName = $user->emp_name;
    @endphp

@endsection

@section('script')

    <script>
        var userFirstName = "<?php echo $firstName; ?>"; // JavaScript variable for the first name
    </script>
    <script src="{{ asset('public/assets/node_modules/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('/public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/popper/popper.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/icheck/icheck.init.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/moment/moment.js') }}"></script>
    <script
        src="{{ asset('public/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}">
    </script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{ asset('public/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('public/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script>
        // MAterial Date picker
        $('#mdate').bootstrapMaterialDatePicker({
            weekStart: 0,
            time: false
        });

        $('#date-format').bootstrapMaterialDatePicker({
            format: 'dddd DD MMMM YYYY - HH:mm'
        });

        $('#min-date').bootstrapMaterialDatePicker({
            format: 'DD/MM/YYYY HH:mm',
            minDate: new Date()
        });

        $("#save").click(function() {
            // $('#saved_as').val('active');
            var formData = new FormData($("#family_detail_form")[0]);
            var url =
                "{{ route('family-details-list-form-submit') }}"; // the script where you handle the form input.

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: url,
                data: formData,
                processData: false, // Important! Prevent jQuery from automatically processing the data
                contentType: false,

                beforeSend: function() {
                    $('.loader').show();
                },

                complete: function() {
                    $('.loader').hide();
                }, // serializes the form's elements.

                success: function(data) {
                    if (!data.status) {
                        if (Array.isArray(data.message)) {
                            var string = data.message.join('\n');

                        } else {
                            var string = data.message
                        }
                        swal.fire('error',
                            string, "error");
                    }

                    if (data.status) {
                        swal.fire('Data Saved Successful',
                            data.message, "success");
                        $('#save').prop('disabled', true);
                        $('#print').prop('disabled', false);
                        $('.submitted').prop('disabled', true);
                        window.location.href = '{{ url('/family/details/list') }}';
                    }
                }
            });

            return false; // avoid to execute the actual submit of the form.
        });

        $(document).ready(function() {
            {{-- $(".singledate1").datepicker({ --}}
            {{--    dateFormat: 'dd-mm-yy', --}}

            {{-- }).datepicker("setDate", '<?= $prevous ?>'); --}}

            {{-- $( ".singledate2" ).datepicker({ dateFormat: 'dd-mm-yy' }).datepicker("setDate", '<?= date('m-d-Y') ?>'); --}}

            $('.singledate1').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                dateFormat: 'dd-mm-yy'
            });

            $('.singledate2').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true
            });

            $('.clockpicker').clockpicker({
                donetext: 'Done',
            }).find('input').change(function() {
                console.log(this.value);
            });

            $('.cnic').mask('00000-0000000-0');

            var rowIndex = 0;
            addNewRow();

            async function addNewRow() {

                try {

                    //                     var newRow = `
                //                                 <tr>
                //                                 <td style="text-align:center;padding: 18px;">
                //                                     <input type="checkbox" class="deleteRowbyCheckbox">
                //                                 </td>
                //                                 <td align="center">
                //                                      <select name="adv[${rowIndex}][relation]" class="custom-select submitted last_textbox">
                //                                 <option value="">-Select-</option>
                //                                 <option value="Husband">Husband</option>
                //                                 <option value="Wife">Wife</option>
                //                                 <option value="Son">Son</option>
                //                                 <option value="Daughter">Daughter</option>

                //                             </select>
                //                             <input type="hidden" id="counter" value="1">

                //                                 </td>
                //                                   <td> <input type="text" name="adv[${rowIndex}][name]" class="expened-text submitted textbox name" ></td>
                //                         <td><input type="date" name="adv[${rowIndex}][dob_date]" class="expened-text submitted textbox dobDate" ></td>
                //                       <td>
                //     <input type="text" name="adv[${rowIndex}][cnic]" class="expened-text submitted textbox cnic" >
                // </td>

                //                             </tr>
                //                          `;

                    //                     rowIndex++;

                    //                     $('#myTable tbody').append(newRow);
                    //                     $('.select2').select2();
                    var newRow = `
                    <tr>
                        <td style="text-align:center;padding: 18px;">
                            <input type="checkbox" class="deleteRowbyCheckbox">
                        </td>
                        <td align="center">
                           <select name="adv[${rowIndex}][relation]" class="custom-select submitted last_textbox relation">
                            <option value="">-Select-</option>
                                <option value="Self">Self</option>
                            <option value="Spouse">Spouse</option>
                            <option value="Son">Son</option>
                            <option value="Daughter">Daughter</option>
                        </select>



                            <input type="hidden" id="counter" value="1">
                        </td>
                        <td><input type="text" name="adv[${rowIndex}][name]" class="expened-text submitted textbox name"></td>
                        <td><input type="date" name="adv[${rowIndex}][dob_date]" class="expened-text submitted textbox dobDate"></td>

                        <td>
                            <input type="text" name="adv[${rowIndex}][age]" class="expened-text submitted textbox age" readonly>
                        </td>
                    </tr>
                    `;

                    rowIndex++;

                    $('#myTable tbody').append(newRow);
                    $('.select2').select2();

                } catch (error) {
                    console.error('Error adding new row:', error);
                }
            }

            $(document).on('click', '#add_new_row', async function() {
                await addNewRow();
            });

            $('#SelectAllRow').change(function() {
                $('.deleteRowbyCheckbox').prop('checked', $(this).prop('checked'));
            });

            $('#deleteSelected').on('click', function() {
                const selectedRows = $('.deleteRowbyCheckbox:checked');

                selectedRows.closest('tr').remove();
                $('#SelectAllRow').prop('checked', false);

                if ($('#myTable tbody tr').length === 0) {
                    addNewRow();
                }
            });

            function calculateAge(dob) {
                var dobDate = new Date(dob);
                var diff = Date.now() - dobDate.getTime();
                var ageDate = new Date(diff);
                return Math.abs(ageDate.getUTCFullYear() - 1970);
            }

            // Event listener for date change to calculate age
            $(document).on('change', '.dobDate', function() {
                var dob = $(this).val();
                if (dob) {
                    var age = calculateAge(dob);
                    $(this).closest('tr').find('.age').val(age);
                } else {
                    $(this).closest('tr').find('.age').val('');
                }
            });

            $(document).on('input', '.cnic', function() {
                var inputVal = $(this).val();

                // Remove all non-digit characters
                inputVal = inputVal.replace(/\D/g, '');

                // Format input to CNIC format xxxxx-xxxxxxx-x
                if (inputVal.length > 5 && inputVal.length <= 12) {
                    inputVal = inputVal.replace(/(\d{5})(\d+)/, '$1-$2');
                } else if (inputVal.length > 12) {
                    inputVal = inputVal.replace(/(\d{5})(\d{7})(\d+)/, '$1-$2-$3');
                }

                // Set the formatted value back to the input field
                $(this).val(inputVal);
            });

            $(document).on('change', '.relation', function() {
                var selectedValue = $(this).val();
                if (selectedValue === 'Self') {
                    // 'Self' select hone par user ka first name set kare
                    $(this).closest('tr').find('.name').val(userFirstName);
                } else {
                    // Agar 'Self' select nahi hai toh input ko clear kar de
                    $(this).closest('tr').find('.name').val('');
                }
            });

            $('#myTable tbody tr:first-child .name').val(userFirstName);

            $('#myTable tbody tr:first-child select option:nth-child(2)').prop('selected', true);

        });
    </script>

@endsection
