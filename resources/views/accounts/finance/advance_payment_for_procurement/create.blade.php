@extends('layout.finance_main')
@section('title', 'REQUEST FOR ADVANCE FOR PROCUREMENT')

@section('main')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
  <style>
   .form-control {
  
    border: 1px solid black;
}
  </style>
    <div class="row">
        <div class="col-md-12">
            @if (session()->has('status'))
                <div class="alert alert-success">
                    {{ session()->get('status') }}
                </div>
            @endif

            @if (session()->has('errors'))
                <div class="alert alert-danger">
                    {{ session()->get('errors') }}
                </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div>
                <div class="form-head mb-2 text-center">
                    <div class="white-box p-1">
                        <h4>Accounting Management System</h4>
                        <h4>Hamdard University</h4>
                        <h4>@yield('title')</h4>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <a  href="{{ route('advance_payment.create') }}" class="btn btn-primary">Create New</a>

                <button id="save" class="btn btn-primary" @if (isset($data->id))
                    style="display:none;"
                @endif>Save</button>
                <button id="update" class="btn btn-primary" @if (!isset($data->id))
                    style="display:none;"
                @endif>Update</button>
            </div>

            <form id="advance_payment_form">
                @csrf
                <input type="hidden" id="id" name="id" value="{{ isset($data->id) ? $data->id : '' }}">
                <div class="row">
                    <div class="col-md-6">
                        <label>RFAP NO:</label>
                        <input type="text" id="rfap_no" name="rfap_no" 
                               value="{{ isset($data->rfap_no) ? $data->rfap_no : 'AUTO GENERATED ID' }}" 
                               placeholder="AUTO GENERATED ID" 
                               class="form-control" disabled>
                    </div>
                
                    <!-- Date -->
                    <div class="col-md-6">
                        <label>Date:</label>
                        @php
                        if (isset($data->rfap_date)) {
                            $Date = $data->rfap_date
                                                ? \DateTime::createFromFormat(
                                                    'Y-m-d H:i:s',
                                                    $data->rfap_date,
                                                )
                                                : null;

                                                $Date = $Date ? $Date->format('Y-m-d') : '';
                        }
                            
                        @endphp
                        <input type="date" id="date" name="date" 
                               value="{{ isset( $Date) ?  $Date : '' }}" 
                               class="form-control">
                    </div>
                
                    <!-- Company -->
                    <div class="col-md-6">
                        <label>Company:</label>
                        <select id="company_code" name="company_code" class="form-control select2">
                            <option value="">--- Select ---</option>
                            @foreach ($company as $comp)
                                <option value="{{ $comp->company_code }}" 
                                   @if(isset($data->company_code))
                                   {{ (isset($data->company_code) && $data->company_code == $comp->company_code) ? 'selected' : '' }}
                                   @endif >
                                    {{ $comp->company_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                
                    <!-- Employee -->
                    <div class="col-md-6">
                        <label>Emp Code:</label>
                        <select id="emp_code" name="emp_code" class="form-control select2">
                            <option value="">--- Select ---</option>
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->emp_id }}"
                                    @if(isset($data->emp_id))
                                    {{ (isset($data) && $data->emp_id == $emp->emp_id) ? 'selected' : '' }}
                                   @endif 
                                   >
                                    {{ $emp->emp_name }} - {{ $emp->emp_id }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                
                    <!-- Advance Account -->
                    <div class="col-md-6">
                        <label>Advance Account:</label>
                        <select id="advance_account" name="advance_account" class="form-control select2">
                            <option value="">--- Select ---</option>
                            @foreach ($sub_gl as $gl)
                                <option value="{{ $gl->sub_gl_acc_code }}" 
                                    @if(isset($data->sub_gl_acc_code))
                                    {{ (isset($data) && $data->sub_gl_acc_code == $gl->sub_gl_acc_code) ? 'selected' : '' }}
                                   @endif 
                                    >
                                    {{ $gl->sub_gl_acc }} - {{ $gl->sub_gl_acc_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                
                    <!-- Advance Amount -->
                    <div class="col-md-6">
                        <label>Advance Amount:</label>
                        <input type="number" id="advance_amount" name="advance_amount" 
                               value="{{isset($data->advance_amount) ? $data->advance_amount : 0 }}" 
                               class="form-control">
                          
                    </div>
                    {{-- <div class="col-md-6">
                        <label>Expensed Amount:</label>
                        <input type="number" id="expensed_amount" name="expensed_amount" 
                               value="{{isset($data->advance_amount) ? $data->advance_amount : 0 }}" 
                               class="form-control">
                    </div>
                 --}}
                    <!-- Description -->
                    <div class="col-md-12">
                        <label>Description of Work:</label>
                        <textarea id="description" name="description" class="form-control" rows="3">{{ isset($data->description) ?  $data->description : '' }}</textarea>
                    </div>
                
                </div>
            </form>

            <hr>
            <br>
            

            <h4><b>Lisitng:</b></h4>
            <table id="advance_payment_table" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>RFAP No</th>
                        <th>Date</th>
                        <th>Company</th>
                        <th>Employee</th>
                        <th>Amount</th>
                        <th>Description</th>
                        <th>Level 1</th>
                        <th>Level 2</th>
                        <th>Level 3</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

@endsection

@section('script')
    <script>
        $(document).ready(function() {
            let table = $('#advance_payment_table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('advance_payment.list') }}',
                columns: [{
                        data: 'rfap_no'
                    },
                    {
                        data: 'rfap_date'
                    },
                    {
                        data: 'company_code'
                    },
                    {
                        data: 'emp_id'
                    },
                    {
                        data: 'advance_amount'
                    },
                    {
                        data: 'description'
                    },
                    {
                        data: 'level0'
                    },
                    {
                        data: 'level1'
                    },
                    {
                        data: 'level2'
                    },
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            $('#save').click(function() {
                let formData = $('#advance_payment_form').serialize();
                $.post('{{ route('advance_payment.store') }}', formData, function(response) {
                    alert('Saved successfully!');
                    table.ajax.reload();
                    $('#advance_payment_form')[0].reset();
                });
            });

            $('body').on('click', '.edit', function () {
    let id = $(this).data('id'); // Get ID from button data

    // AJAX call to fetch data
    $.get('{{ route('advance_payment.edit', ':id') }}'.replace(':id', id), function (response) {
        let data = response.data;

        // Populate fields with the fetched data
        $('#id').val(data.id);
        $('#rfap_no').val(data.rfap_no); // Auto-generated ID
        $('#date').val(data.rfap_date); // Date
        $('#company_code').val(data.company_code).trigger('change'); // Company dropdown
        $('#emp_code').val(data.emp_id).trigger('change'); // Employee dropdown
        $('#advance_account').val(data.sub_gl_acc_code).trigger('change'); // Account dropdown
        $('#advance_amount').val(data.advance_amount); // Amount
        $('#description').val(data.description); // Description

        // Show Update button, hide Save button
        $('#save').hide();
        $('#update').show();
    }).fail(function (xhr) {
        alert('Failed to fetch data. Try again later!');
        console.error(xhr.responseText);
    });
});

           

            $('#update').click(function() {
                alert('hhi')
                let id = $('#id').val();
    let formData = $('#advance_payment_form').serialize();

    $.post('{{ route('advance_payment.update', ':id') }}'.replace(':id', id), formData + '&_method=POST&_token={{ csrf_token() }}', function(response) {
        alert('Update successfully!');
        table.ajax.reload();
        $('#advance_payment_form')[0].reset();
    });
            });
        });
    </script>
@endsection
