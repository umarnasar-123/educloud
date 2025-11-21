@extends('layout.finance_main')
@section('title', 'Bank Payment Voucher')

@section('main')

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('public/lte_dashboard/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('public/lte_dashboard/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('public/lte_dashboard/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

    <style>
        .sidebar {
            overflow-x: unset !important
        }

        ul.menu {
            width: 213px !important;
            font-size: 12px !important;
        }

        .canvasjs-chart-credit {
            display: none
        }

        .info-box {
            box-shadow: -1px 1px 1px 2px rgba(0, 0, 0, .125), 0 0px 0px rgb(0 0 0 / 11%) !important;
            /* border-radius: 2.5%; */
        }

        ul.navbar-nav.mr-auto {

            background-color: #0c4309;
        }

        .footer a {
            color: #4dc133 !important
        }

        ul.menu {
            background-color: #0c4309;

        }

        .progress-sm {
            /* padding-bottom: 21px; */
            height: 20px;
            /* margin-bottom: 15px; */
        }
    </style>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box">
                        <span style="background-color: white;color:#115B0D; border: 3px solid #115B0D"
                            class="info-box-icon elevation-1"><i class="fa-solid fa-sack-dollar"></i></span>

                        <div class="info-box-content">
                            @php
                                // $items = DB::table('acc_items')->where('inventory_flag', 'Y')->count();
                                $spend = DB::table('financial_advice')
                                    ->join(
                                        'financial_advice_detail',
                                        'financial_advice_detail.fa_id',
                                        '=',
                                        'financial_advice.id',
                                    )
                                    ->select(DB::raw('SUM(qty * qty_price) as total_spend'))
                                    ->value('total_spend');
                            @endphp
                            <span class="info-box-text">Spend (PKR) </span>
                            <span class="info-box-number">
                                {{ number_format(floatval($spend), 0, '.', ',') }}
                                <small></small>
                            </span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                    <!-- /.info-box -->
                </div>
                <!-- /.col -->
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span style="background-color: white;color:#115B0D; border: 3px solid #115B0D"
                            class="info-box-icon elevation-1"><i class="fas fa-users"></i></span>
                        @php
                            $vendor = DB::table('acc_vendor_profile')->where('status', 'Active')->count();
                        @endphp
                        <div class="info-box-content">
                            <span class="info-box-text">Vendors</span>
                            <span class="info-box-number">{{ number_format(floatval($vendor), 0, '.', ',') }}</span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                    <!-- /.info-box -->
                </div>
                <!-- /.col -->

                <!-- fix for small devices only -->
                <div class="clearfix hidden-md-up"></div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span style="background-color: white;color:#115B0D; border: 3px solid #115B0D"
                            class="info-box-icon  elevation-1"><i class="fas fa-shopping-cart"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">LOI Count</span>
                            <span
                                class="info-box-number">{{ number_format(floatval(DB::table('letter_of_indent')->count()), 0, '.', ',') }}</span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                    <!-- /.info-box -->
                </div>
                <!-- /.col -->
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3">
                        <span style="background-color: white;color:#115B0D; border: 3px solid #115B0D"
                            class="info-box-icon  elevation-1"><i class="fas fa-users"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">PO Count</span>
                            <span
                                class="info-box-number">{{ number_format(floatval(DB::table('purchase_order')->count()), 0, '.', ',') }}</span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                    <!-- /.info-box -->
                </div>
                <!-- /.col -->
            </div>
            <div class="row">
                <div class="info-box col-md-6">
                    <canvas id="myChart" style="width:100%;max-width:800px"></canvas>

                </div>

                <div class="col-md-1"></div>
                <div class="col-md-5">
                    <div class="card-body">
                        <div class="row">

                            <!-- /.col -->
                            <div class="col-md-6">
                                <p class="text-center">
                                    <strong>Goal Completion</strong>
                                </p>

                                <div class="progress-group">
                                    Pending PO
                                    @php
                                        $rfq = DB::table('request_for_quotation')->count();
                                        $rfq_2 = DB::table('request_for_quotation')
                                            ->where('status', 'Inactive')
                                            ->count();
                                        $rfq_1 = DB::table('request_for_quotation')->where('status', 'Active')->count();
                                        $rfp = DB::table('request_for_purchase')->count();
                                        $rfp_2 = DB::table('request_for_purchase')
                                            ->where('status', 'Inactive')
                                            ->count();
                                        $rfp_1 = DB::table('request_for_purchase')->where('status', 'Active')->count();
                                        $per = ($rfq_1 / $rfq) * 100;
                                        $per3 = ($rfq_2 / $rfq) * 100;

                                        $per1 = ($rfp_1 / $rfp) * 100;

                                        $po = DB::table('purchase_order')->count();
                                        $grn = DB::table('goods_received_note')->count();

                                        $item_count = DB::select("SELECT COUNT(*) AS pending_count
                                             FROM purchase_order po
                                            LEFT JOIN goods_received_note_voucher grn
                                             ON po.id = grn.po_no
                                             WHERE grn.po_no IS NULL");
                                        $required_qty_total = DB::table('purchase_order_items')->sum('required_qty');
                                        $received_qty_total = DB::table('purchase_order_items')->sum('received_qty');
                                        $per2 = ($received_qty_total / $required_qty_total) * 100;
                                    @endphp
                                    <span class="float-right"><b>{{ $rfq_1 }}</b>/{{ $rfq }}</span>
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-success" style="width: {{ $per }}%"></div>
                                    </div>
                                </div>
                                <!-- /.progress-group -->

                                <div class="progress-group">
                                    Pending LOI
                                    <span class="float-right"><b>{{ $rfp_1 }}</b>/{{ $rfp }}</span>
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-success" style="width: {{ $per1 }}%"></div>
                                    </div>
                                </div>

                                <!-- /.progress-group -->
                                <div class="progress-group">
                                    <span class="progress-text"> Item Received</span>
                                    <span
                                        class="float-right"><b>{{ $received_qty_total }}</b>/{{ $required_qty_total }}</span>
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-success" style="width: {{ $per2 }}%"></div>
                                    </div>
                                </div>

                                <!-- /.progress-group -->
                                <div class="progress-group">
                                    Indent Closed
                                    <span class="float-right"><b>{{ $rfq_2 }}</b>/{{ $rfq }}</span>
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-success" style="width: {{ $per3 }}%"></div>
                                    </div>
                                </div>
                                <!-- /.progress-group -->
                            </div>
                            <!-- /.col -->
                        </div>
                        <!-- /.row -->
                    </div>
                </div>
                 <div class="col-md-6" >
           
                    <div class=" info-box col-md-11" style="color: #115B0D">
                    <span  class="info-box-icon"><i class="fas fa-tag"></i></span>
      
                    <div class="info-box-content">
                        @php
                            $mostSellingItem = DB::table('financial_advice')
    ->join('financial_advice_detail', 'financial_advice_detail.fa_id', '=', 'financial_advice.id')
    ->join('acc_items', 'acc_items.item_code', '=', 'financial_advice_detail.item_code')

    ->select(
        'acc_items.item', // Assuming 'item_name' is the field for item name
        DB::raw('SUM(financial_advice_detail.qty) as total_qty'), // Total quantity sold
        DB::raw('SUM(financial_advice_detail.qty * financial_advice_detail.qty_price) as total_sales') // Total sales amount
    )
    ->groupBy('acc_items.item') // Group by item name
    ->orderByDesc('total_sales') // Sort by total sales in descending order
    ->first(); 
    // dd( $mostSellingItem->item);
                        @endphp
                      <span class="info-box-text">Most Spending on Item</span>
                      <span class="info-box-number">{{$mostSellingItem->item }}</span>
                    </div>
                    <!-- /.info-box-content -->
                  </div>
                @php
                    
                    $mostvendor = DB::table('financial_advice')
    ->join('financial_advice_detail', 'financial_advice_detail.fa_id', '=', 'financial_advice.id')
    ->join('acc_vendor_profile', 'acc_vendor_profile.id', '=', 'financial_advice.vendor_id')

    ->select(
        'acc_vendor_profile.vendor_company_name', // Assuming 'item_name' is the field for item name
        DB::raw('SUM(financial_advice_detail.qty) as total_qty'), // Total quantity sold
        DB::raw('SUM(financial_advice_detail.qty * financial_advice_detail.qty_price) as total_sales') // Total sales amount
    )
    ->groupBy('acc_vendor_profile.vendor_company_name') // Group by item name
    ->orderByDesc('total_sales') // Sort by total sales in descending order
    ->first(); 
                @endphp
                  <div class=" info-box col-md-11"  style="color: #115B0D">
                    <span  class="info-box-icon"><i class="fas fa-tag"></i></span>
      
                    <div class="info-box-content">
                      <span class="info-box-text">Most Spending on Vendor</span>
                      <span class="info-box-number">{{$mostvendor->vendor_company_name }}</span>
                    </div>
                    <!-- /.info-box-content -->
                  </div>
                   
                  <div class=" info-box col-md-11" style="color: #115B0D">
                    <span  class="info-box-icon"><i class="fas fa-tag"></i></span>
      
                    <div class="info-box-content">
                      <span class="info-box-text">Inventory</span>
                      <span class="info-box-number">5,200</span>
                    </div>
                    <!-- /.info-box-content -->
                  </div>
               
                  <div class=" info-box col-md-11" style="color: #115B0D">
                    <span  class="info-box-icon"><i class="fas fa-tag"></i></span>
      
                    <div class="info-box-content">
                      <span class="info-box-text">Inventory</span>
                      <span class="info-box-number">5,200</span>
                    </div>
                    <!-- /.info-box-content -->
                  </div>
                  <div class=" info-box col-md-11" style="color: #115B0D">
                    <span  class="info-box-icon"><i class="fas fa-tag"></i></span>
      
                    <div class="info-box-content">
                      <span class="info-box-text">Inventory</span>
                      <span class="info-box-number">5,200</span>
                    </div>
                    <!-- /.info-box-content -->
                  </div>
                 </div>
                <div class="info-box col-md-6">
                    <div id="myChart3" style="width:100%; max-width:600px; height:500px;"></div>
                </div>
                <div class="info-box col-md-6">
                    <canvas id="myChart4" style="width: 100%; height: 500px;"></canvas>
                </div>
             


            </div>
        </div>
    </div>
    <!-- Main content -->

    <!-- /.content -->


    <!-- REQUIRED SCRIPTS -->
    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    <script src='{{ asset('public/lte_dashboard/plugins/jquery/jquery.min.js') }}'></script>
    <!-- Bootstrap -->
    <script src='{{ asset('public/lte_dashboard/plugins/bootstrap/js/bootstrap.bundle.min.js') }}'></script>
    <!-- overlayScrollbars -->
    <script src='{{ asset('public/lte_dashboard/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}'>
    </script>
    <!-- AdminLTE App -->
    <script src='{{ asset(' public/lte_dashboard/dist/js/adminlte.js') }}'></script>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
    <script src="https://www.gstatic.com/charts/loader.js"></script>
    <script>
        window.onload = function() {
            // Inline PHP to embed the data
            var dataGroupItems = @json($data_group_items);

            // Extract labels, values, formatted values, and colors
            var labels = dataGroupItems.map(item => item.label);
            var values = dataGroupItems.map(item => item.y); // Use raw values for chart plotting
            var formattedValues = dataGroupItems.map(item => item.y_formatted); // Formatted values for display
            var colors = dataGroupItems.map(item => item.color);

            // Create the chart with dynamic data
            new Chart("myChart", {
                type: "doughnut",
                data: {
                    labels: labels,
                    datasets: [{
                        backgroundColor: colors,
                        data: values // Use raw numeric values for plotting
                    }]
                },
                options: {
                    title: {
                        display: true,
                        text: "Spending by Group of items"
                    }
                    

                }
            });
        }
    </script>
 <script>
    google.charts.load('current', { 'packages': ['corechart'] });
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        // Get the data from Laravel (injected as JSON)
        const rawData = @json($data_institutes);

        // Convert data into Google Chart format
        const chartData = [['Institute ID', 'Spending']];
        rawData.forEach(item => {
            chartData.push([item.label, parseFloat(item.y)]);
        });

        // Set Data
        const data = google.visualization.arrayToDataTable(chartData);

        // Set Options
        const options = {
            title: 'Spending by Projects',
            colors: ['#115B0D'], // Dark green bar color
            bar: { groupWidth: '50%' }, // Slim bars
            chartArea: {
                left: 150, // Extra space for labels
                top: 50,
                width: '70%',
                height: '70%'
            },
            hAxis: {
                title: 'Spending Amount',
                textStyle: { fontSize: 10 }
            },
            vAxis: {
                title: 'Project Code',
                textStyle: {
                    fontSize: 12,
                    bold: true, // Make labels bold
                    color: '#333'
                }
            },
            legend: { position: 'none' } // Hide legend
        };

        // Draw Chart
        const chart = new google.visualization.BarChart(document.getElementById('myChart3'));
        chart.draw(data, options);
    }
</script>


<script>
    // Fetch Data from Laravel (Injected as JSON)
    const spendingData = @json($lastSixMonthsSpending);

    // Extract Month Names and Total Spending
    const xValues = spendingData.map(item => item.month);  // Month labels
    const yValues = spendingData.map(item => parseFloat(item.total_spending));  // Spending amounts

    // Chart Initialization
    new Chart("myChart4", {
        type: "line",
        data: {
            labels: xValues, // Months from the data
            datasets: [{
                fill: false,
                lineTension: 0,
                backgroundColor: "rgba(0,0,255,0.1)", // Light blue background for the line
                borderColor: "rgba(0,128,0,1)", // Dark green color for the line
                data: yValues
            }]
        },
        options: {
            legend: { display: false },
            scales: {
                y: {
                    min: 0,  // Minimum value of the Y-axis
                    max: Math.max(...yValues) + 5, // Adjust max value based on the data
                    ticks: {
                        stepSize: 1  // Adjust the step size if needed
                    }
                }
            }
        }
    });
</script>

@endsection
