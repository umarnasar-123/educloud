
@extends('layout.main')
@section('title','Fee Voucher')

@section('main')

    <!-- // Basic multiple Column Form section start -->
    <section id="multiple-column-form">
        <div class="row match-height">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-sm-3">
                                <h4 style="text-align:right;">Bank Copy</h4>
                                <img class="img-fluid" src="{{asset('public/assets/images/clg.png')}}" alt="Login V2"/>
                                <strong><p>Acc #</p></strong>
                                <strong><p>PV No:</p></strong>
                                <center><strong><p>Issued Date:</p></strong></center>
                                <center><strong><p>Due Date:</p></strong></center>
                                <strong><p>Payment Method:</p></strong>
                                <br><br>
                                <strong><p>Batch: <br>
                                        Std Id: <br>
                                        Name:</p></strong>
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th scope="col">Description</th>
                                        <th scope="col">Amount</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>Otto</td>
                                        <td>@mdo</td>
                                    </tr>
                                    </tbody>
                                </table>
                                <br><br>
                                <br>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <strong><hr style="height:1px;color:black;"></strong>
                                        <strong> <p>Cashier's Sign</p></strong>
                                    </div>
                                    <div class="col-lg-6">
                                        <strong><hr style="height:1px;color:black;"></strong>
                                        <strong><p>Depositor's Sign</p></strong>
                                    </div>
                                </div>
                                <strong><p>By AI Depart</p></strong>
                                <strong><p>For bank related query/issue contact: <br>
                                        Aqeel Khan (Cash Management UBL) <br>
                                        Email: aqueel.khan@ubl.com.pk
                                    </p></strong>
                            </div>
                            <div class="col-lg-3">
                                <h4 style="text-align:right;">Office Copy</h4>
                                <img class="img-fluid" src="{{asset('public/assets/images/hum_logo.jpeg')}}" alt="Login V2"/>
                                <strong><p>Acc #</p></strong>
                                <strong><p>PV No:</p></strong>
                                <center><strong><p>Issued Date:</p></strong></center>
                                <center><strong><p>Due Date:</p></strong></center>
                                <strong><p>Payment Method:</p></strong>
                                <br><br>
                                <strong><p>Batch: <br>
                                        Std Id: <br>
                                        Name:</p></strong>
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th scope="col">Description</th>
                                        <th scope="col">Amount</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>Otto</td>
                                        <td>@mdo</td>
                                    </tr>

                                    </tbody>
                                </table>
                                <br><br>
                                <br>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <strong><hr style="height:1px;color:black;"></strong>
                                        <strong> <p>Cashier's Sign</p></strong>
                                    </div>
                                    <div class="col-lg-6">
                                        <strong><hr style="height:1px;color:black;"></strong>
                                        <strong><p>Depositor's Sign</p></strong>
                                    </div>
                                </div>
                                <strong><p>By AI Depart</p></strong>
                                <strong><p>For bank related query/issue contact: <br>
                                        Aqeel Khan (Cash Management UBL) <br>
                                        Email: aqueel.khan@ubl.com.pk
                                    </p></strong>
                            </div>
                            <div class="col-lg-3">
                                <h4 style="text-align:right;">Student/Cust Copy</h4>
                                <img class="img-fluid" src="{{asset('public/assets/images/hum_logo.jpeg')}}" alt="Login V2"/>
                                <strong><p>Acc #</p></strong>
                                <strong><p>PV No:</p></strong>
                                <center><strong><p>Issued Date:</p></strong></center>
                                <center><strong><p>Due Date:</p></strong></center>
                                <strong><p>Payment Method:</p></strong><br><br>
                                <strong><p>Batch: <br>
                                        Std Id: <br>
                                        Name:</p></strong>
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th scope="col">Description</th>
                                        <th scope="col">Amount</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>Otto</td>
                                        <td>@mdo</td>
                                    </tr>

                                    </tbody>
                                </table>
                                <br><br>
                                <br>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <strong><hr style="height:1px;color:black;"></strong>
                                        <strong> <p>Cashier's Sign</p></strong>
                                    </div>
                                    <div class="col-lg-6">
                                        <strong><hr style="height:1px;color:black;"></strong>
                                        <strong><p>Depositor's Sign</p></strong>
                                    </div>
                                </div>
                                <strong><p>By AI Depart</p></strong>
                                <strong><p>For bank related query/issue contact: <br>
                                        Aqeel Khan (Cash Management UBL) <br>
                                        Email: aqueel.khan@ubl.com.pk
                                    </p></strong>
                            </div>
                            <div class="col-lg-3">
                                <h4 style="text-align:right;">Student/Customer Copy</h4>
                                <img class="img-fluid" src="{{asset('public/assets/images/hum_logo.jpeg')}}" alt="Login V2"/>
                                <strong><p>Acc #</p></strong>
                                <strong><p>PV No:</p></strong>
                                <center><strong><p>Issued Date:</p></strong></center>
                                <center><strong><p>Due Date:</p></strong></center>
                                <strong><p>Payment Method:</p></strong>
                                <br><br>
                                <strong><p>Batch: <br>
                                        Std Id: <br>
                                        Name:</p></strong>
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th scope="col">Description</th>
                                        <th scope="col">Amount</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>Otto</td>
                                        <td>@mdo</td>
                                    </tr>

                                    </tbody>
                                </table>
                                <br><br>
                                <br>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <strong><hr style="height:1px;color:black;"></strong>
                                        <strong> <p>Cashier's Sign</p></strong>
                                    </div>
                                    <div class="col-lg-6">
                                        <strong><hr style="height:1px;color:black;"></strong>
                                        <strong><p>Depositor's Sign</p></strong>
                                    </div>
                                </div>
                                <strong><p>By AI Depart</p></strong>
                                <strong><p>For bank related query/issue contact: <br>
                                        Aqeel Khan (Cash Management UBL) <br>
                                        Email: aqueel.khan@ubl.com.pk
                                    </p></strong>
                            </div>
                        </div>
                    </div>


                </div>

            </div>
        </div>
        </div>
    </section>
    <!-- // Basic Floating Label Form section end -->
@endsection
