<?php
use Carbon\Carbon;
?>
@extends('layout.main')
@section('title', 'Wifi Registration')

<style>
    .card {
        border: 1px solid #00c282;
        font: message-box;
        box-shadow: 0 0 5px #00c282;
    }
</style>
@section('main')


    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
        </div>
        <div class="col-md-6 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">@yield('title')</li>

                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">

            @if (session()->has('success'))
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <svg class="bi flex-shrink-0 me-2" style="width: 30px; height: 19px;" role="img"
                        aria-label="Success:">
                        <use xlink:href="#check-circle-fill" />
                    </svg>
                    {{ session()->get('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li><svg class="bi flex-shrink-0 me-2" style="margin-top: -2px;" width="23px" height="16px"
                                    role="img" aria-label="Danger:">
                                    <use xlink:href="#exclamation-triangle-fill" />
                                </svg>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div id="duplicateError" class="text-danger"></div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            <div class="card wizard-content">
                <div class="card-body " style="background: #dee2e6;">

                    <form id="empForm" class="validation-wizard wizard-circle" enctype="multipart/form-data">
                        @csrf()
                        <section>
                            <!-- **************************************************************** -->

                            <h1 class="heading-blue" style="margin-top:-10px;color: green;font-size: 24px;">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    style="margin-top: -4px;font-size: 1em;height: 38px;width: 38px;" fill="currentColor"
                                    class="bi bi-wifi" viewBox="0 0 16 16">
                                    <path
                                        d="M15.384 6.115a.485.485 0 0 0-.047-.736A12.444 12.444 0 0 0 8 3C5.259 3 2.723 3.882.663 5.379a.485.485 0 0 0-.048.736.518.518 0 0 0 .668.05A11.448 11.448 0 0 1 8 4c2.507 0 4.827.802 6.716 2.164.205.148.49.13.668-.049z" />
                                    <path
                                        d="M13.229 8.271a.482.482 0 0 0-.063-.745A9.455 9.455 0 0 0 8 6c-1.905 0-3.68.56-5.166 1.526a.48.48 0 0 0-.063.745.525.525 0 0 0 .652.065A8.46 8.46 0 0 1 8 7a8.46 8.46 0 0 1 4.576 1.336c.206.132.48.108.653-.065zm-2.183 2.183c.226-.226.185-.605-.1-.75A6.473 6.473 0 0 0 8 9c-1.06 0-2.062.254-2.946.704-.285.145-.326.524-.1.75l.015.015c.16.16.407.19.611.09A5.478 5.478 0 0 1 8 10c.868 0 1.69.201 2.42.56.203.1.45.07.61-.091l.016-.015zM9.06 12.44c.196-.196.198-.52-.04-.66A1.99 1.99 0 0 0 8 11.5a1.99 1.99 0 0 0-1.02.28c-.238.14-.236.464-.04.66l.706.706a.5.5 0 0 0 .707 0l.707-.707z" />
                                </svg>
                                Wifi Registration
                            </h1>
                            <div style="text-align:justify;color:black;margin-top:-5px;">
                                <b> This page is used to register two devices for wifi access. Delete the previous device
                                    and
                                    register new one if you have changed one of your device. Select device and enter a valid
                                    mac address then you can register your device.</b>
                            </div>

                            <!-- ****************************************************************** -->
                            <div class="row" style="margin-top: 13px">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="floatingSelect">Select Device :</label>

                                        <select type="text" required id="device_id" name="device_id"
                                            class="formbold-form-input custom-select select2">
                                            <option value="">--- Select ---</option>
                                            @if ($check_for_lpc == null)
                                                <option value="1">Laptop</option>
                                                <option value="4">Desktop PC</option>
                                            @endif

                                            @if ($check_for_tsp == null)
                                                <option value="2">Tablet iPad</option>
                                                <option value="3">Smart Phone</option>
                                            @endif
                                        </select>

                                        @if ($errors->first('device_id'))
                                            <div class="text-danger">
                                                {{ $errors->first('device_id') }}
                                            </div>
                                        @endif
                                        </select>

                                        @if ($errors->first('ip'))
                                            <div class="text-danger">
                                                {{ $errors->first('ip') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="floatingSelect">Mac Address :</label>
                                        <input type="text" name="mac" class="form-control" id="macAddressInput"
                                            placeholder="00:00:XX:XX:YY:YY" required>
                                        @if ($errors->first('mac'))
                                            <div class="text-danger">
                                                {{ $errors->first('mac') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                            </div>
                            <center>
                                <div class="col-md-3">
                                    <button type="button" id="reg-button" class="btn btn-success d-lg-block m-l-15">
                                        <i class="fa fa-plus-circle" style="margin-right: 3px;"></i>Add Device</button>
                                </div>
                            </center>
                        </section>

                    </form>

                    <div class="row" style="margin-top: 25px;">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive ">
                                        <h4 class="card-title">Registered Devices</h4>
                                        <table
                                            class="table color-table dark-table display nowrap table table-hover table-striped table-bordered"
                                            id="wifiTable">
                                            <thead>
                                                <tr class="text-center">
                                                    <th> <input type="checkbox" id="selectAllCheckbox"></th>
                                                    <th>MAC</th>
                                                    <th>Device Name</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                @if (count($already_registered_devices_list) === 0)
                                                    <tr>
                                                        <td class="text-center" style="background: #edf1f5;" colspan="3">
                                                            <b>No WIFI Registration Found.</b>
                                                        </td>
                                                    </tr>
                                                @else
                                                    @forelse ($already_registered_devices_list as $item)
                                                        <tr data-row-id="{{ $item->rd_id }}" class="text-center">
                                                            <td>
                                                                <input type="checkbox" class="row-checkbox">
                                                            </td>
                                                            <td>{{ $item->mac }}</td>
                                                            <td>{{ $item->device_name }}</td>

                                                        </tr>
                                                    @empty
                                                    @endforelse
                                                @endif
                                            </tbody>
                                        </table>

                                        <button type="button" id="deleteSelected" class="btn btn-danger check-mac"><svg
                                                xmlns="http://www.w3.org/2000/svg" style="margin-right: 3px;" width="16"
                                                height="16" fill="currentColor" class="bi bi-trash"
                                                viewBox="0 0 16 16">
                                                <path
                                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                                <path
                                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                            </svg>Delete
                                        </button>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>


@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/imask"></script>

    <script>
        var macAddressInput = document.getElementById('macAddressInput');

        macAddressInput.addEventListener('input', function() {
            var formattedValue = this.value.replace(/[^0-9A-Fa-f]/g, '');

            if (formattedValue.length > 2) {
                formattedValue = formattedValue.match(/.{1,2}/g).join(':');
            }

            this.value = formattedValue.toUpperCase().slice(0, 17);
        });
    </script>

    <script>
        document.getElementById('selectAllCheckbox').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.row-checkbox');
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = document.getElementById('selectAllCheckbox').checked;
            });
        });

        document.getElementById('deleteSelected').addEventListener('click', function() {
            const selectedRows = document.querySelectorAll('input.row-checkbox:checked');

            if (confirm) {
                const selectedIds = Array.from(selectedRows).map(input => input.value);
            }
        });
    </script>

    <script>
        $(document).ready(function() {

            $('#reg-button').prop('disabled', true);

            $('#device_id, #macAddressInput').on('change input', function() {
                const deviceValue = $('#device_id').val();
                const macValue = $('#macAddressInput').val();

                function isValidMacAddress(mac) {
                    const macRegex = /^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$/;
                    return macRegex.test(mac);
                }

                if (deviceValue && macValue && isValidMacAddress(macValue)) {
                    $('#reg-button').prop('disabled', false);
                } else {
                    $('#reg-button').prop('disabled', true);
                }
            });


            $('#deleteSelected').on('click', function() {
                const selectedRows = [];

                $('.row-checkbox:checked').each(function() {
                    selectedRows.push($(this).closest('tr').data('row-id'));
                });

                if (selectedRows.length === 0) {
                    swal("Please Select Rows To Delete!", {
                        icon: "info",
                        timer: 1400,
                    });
                } else {
                    $.ajax({

                        url: '{{ route('delete.selected.rows') }}',
                        type: 'get',
                        data: {
                            selectedRows: selectedRows
                        },
                        success: function(response) {
                            if (response.success) {
                                location.reload();
                            } else {
                                alert('Failed to delete selected rows.');
                            }
                        }
                    });
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#reg-button').on('click', function(e) {
                e.preventDefault();

                const macAddress = $('#macAddressInput').val();
                const device_id = $('#device_id').val();

                $.ajax({
                    url: '{{ route('wifi.reg.post') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        mac: macAddress,
                        device_id: device_id
                    },
                    success: function(response) {
                        if (response == 0) {
                            swal("MAC Address Already Registered. Try Another!", {
                                icon: "warning",
                                timer: 1500,
                            });
                        } else {
                            location.reload();
                        }
                    },
                    error: function() {
                        alert('An error occurred while checking the MAC address.');

                    }
                });
            });
        });
    </script>


@endsection
