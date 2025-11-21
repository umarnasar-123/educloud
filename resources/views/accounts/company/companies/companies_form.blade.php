@extends('layout.finance_main')
@section('title','Create Company')

@section('main')

    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">Create Company</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('companies-list')}}">Company Listing</a></li>
                    <li class="breadcrumb-item active">Create Company</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="card">

                <div class="card-body p-b-0">
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="home7" role="tabpanel">
                            <div class="p-20">

                            <form class="form pt-3" method="post" enctype="multipart/form-data" action="{{route('create-companies')}}">
                                @CSRF
                                <div class="row">

                                    <div class="col-md-3" >
                                        <div class="form-group" id="">
                                            <label>Company Code</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="company_code" id="company_code" placeholder="Company Code">
                                            </div>
                                        </div>
                                        @if( $errors->first('company_code') )
                                            <div class="text-danger">
                                                {{ $errors->first('company_code') }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-md-3" >
                                        <div class="form-group">
                                            <label>Company Name</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="company_name" id="company_name" placeholder="Company Name">
                                            </div>
                                        </div>
                                        @if( $errors->first('company_name') )
                                            <div class="text-danger">
                                                {{ $errors->first('company_name') }}
                                            </div>
                                        @endif
                                    </div>


                                    {{-- <select name="company" id="check_company_code" class="form-control select2" required>
                                        <option value="" disabled selected>Select</option>
                                        <option value="">abc</option>
                                        <option value="">abcdef</option>
                                    </select> --}}

                                </div>

                                <button id="submitBtn" type="submit" class="btn btn-success mr-2">Submit</button>
                            </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>


@endsection


{{-- @section('script')

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const copiedRowData = JSON.parse(localStorage.getItem('copiedRow'));
        $('#company_code').val(copiedRowData.company_code);
        $('#company_name').val(copiedRowData.company_name);
        if (copiedRowData) {
            // Find the target select element
            const companySelect = document.getElementById('check_company_code');
            
            // Create a new option element
            const newOption = document.createElement('option');
            newOption.value = copiedRowData.company_code;
            newOption.textContent = copiedRowData.company_name + ' (' + copiedRowData.company_code + ')';
            
            // Add the new option to the select element
            companySelect.appendChild(newOption);
            
            // Pre-select the new option
            newOption.selected = true;

            // Clear the copiedRow from localStorage
            localStorage.removeItem('copiedRow');
        }
    });
</script>
@endsection --}}
