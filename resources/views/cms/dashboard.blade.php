@extends('cms.layouts.masterpage')

@section('title', 'Dashboard')

@section('top-styles')
    <style>
        .widget-bg-color-icon .bg-icon-info {
            background-color: rgb(255 193 7);
            border: 1px solid #ffc107 !important;
        }
    </style>
@endsection

@section('header')

    @parent
@endsection

@section('leftsidebar')
    @parent
@endsection

@section('content')
    <!-- Start content -->
    <div class="content">

        <div class="container-fluid">

            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <h4 class="text-dark page-title-alt">Welcome {{ auth()->user()->name }} </h4>
                    <h4 class="page-title ">Dashboard</h4>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <a href="{{ route('users') }}">
                        <div class="widget-bg-color-icon card-box fadeInDown animated shadow p-3 mb-5 bg-white whi rounded">
                            <div class="bg-icon bg-icon-info pull-left">
                                <i style="color: white;" class="fa fa-user"></i>
                            </div>
                            <div class="text-right">
                                <h3 class="text-dark">
                                    <b class="counter">{{ users() }}</b>
                                </h3>
                                <h4 class="text-dark mb-0">Total<br> Users</h4>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <a href="{{ route('customer') }}">
                        <div class="widget-bg-color-icon card-box fadeInDown animated shadow p-3 mb-5 bg-white rounded">
                            <div class="bg-icon bg-icon-info pull-left">
                                <i style="color: white;" class="fa fa-user"></i>
                            </div>
                            <div class="text-right">
                                <h3 class="text-dark">
                                    <b class="counter">{{ customers() }}</b>
                                </h3>
                                <h4 class="text-dark mb-0">Total Customers</h4>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <a href="{{ route('patches') }}">
                        <div class="widget-bg-color-icon card-box fadeInDown animated shadow p-3 mb-5 bg-white rounded">
                            <div class="bg-icon bg-icon-info pull-left">
                                <i style="color: white;" class="fa fa-shopping-cart"></i>
                            </div>
                            <div class="text-right">
                                <h3 class="text-dark">
                                    <b class="counter">{{ patchesOrder() }}</b>
                                </h3>
                                <h4 class="text-dark mb-0">Total Patches Order</h4>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <a href="{{ route('patches.quote') }}">
                        <div class="widget-bg-color-icon card-box fadeInDown animated shadow p-3 mb-5 bg-white rounded">
                            <div class="bg-icon bg-icon-info pull-left">
                                <i class="fa fa-shopping-cart"></i>
                            </div>
                            <div class="text-right">
                                <h3 class="text-dark">
                                    <b class="counter">0</b>
                                </h3>
                                <h4 class="text-dark mb-0">Total Patches Quote</h4>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="row mt-3">
            </div>
            <center>
                <h2>Sample Box Order Sale</h2>
            </center>
            <div class="row">
                <div class="col-sm-7 mt-2">
                    <!-- Dropdown to switch views -->
                    <select id="timeRange" onchange="updateChart()" class="form-select form-control col-md-3">
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                        <option value="monthly" selected>Monthly</option>
                    </select>
                    <canvas id="salesChart" width="400" height="200"></canvas>

                </div>
                <div class="col-md-5">
                  <canvas id="orderStatusChart" width="400" height="200"></canvas>
                </div>
            </div>
           
        </div>
        <!-- container -->

    </div>
    <!-- content -->
@endsection

@section('rightsidebar')
    @parent
@endsection
@section('bottom-mid-scripts')
@endsection

@section('bottom-bot-scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      // Pie Chart for Order Status
      const orderStatusCounts = @json($orderStatusCounts);
  
      // Extract labels and data for pie chart
      const statusLabels = Object.keys(orderStatusCounts); // ['PAID', 'PENDING', 'UNPAID', 'CANCELED']
      const statusData = Object.values(orderStatusCounts); // [10, 5, 2, 3]
  
      // Use a unique variable name for the pie chart
      const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
      new Chart(statusCtx, {
          type: 'pie',
          data: {
              labels: statusLabels,
              datasets: [{
                  label: 'Order Status',
                  data: statusData,
                  backgroundColor: [
                      '#4CAF50', // Green for PAID
                      '#FFC107', // Yellow for PENDING
                      '#F44336', // Red for UNPAID
                      '#9E9E9E'  // Gray for CANCELED
                  ],
                  borderColor: '#FFFFFF',
                  borderWidth: 1
              }]
          },
          options: {
              responsive: true,
              plugins: {
                  legend: {
                      position: 'top',
                  },
                  title: {
                      display: true,
                      text: 'Order Status Distribution'
                  }
              }
          }
      });
  </script>
  
  <script>
      // Bar Chart for Sales Data
      const dailyLabels = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
      const weeklyLabels = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
      const monthlyLabels = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
  
      // Convert Laravel Collection to arrays
      const dailyData = @json($dailyData->values());
      const weeklyData = @json($weeklyData->values());
      const monthlyData = @json($monthlyData->values());
  
      // Colors for bar chart
      const colors = {
          daily: ['#FF5733', '#33FF57', '#3357FF', '#F3FF33', '#FF33F3', '#33FFF3', '#FF8C33'],
          weekly: ['#33B5FF', '#FF5733', '#57FF33', '#F033FF'],
          monthly: ['#FF5733', '#33FF57', '#3357FF', '#FF33A5', '#F3FF33', '#8A33FF', '#FF8C33', '#33FFF3', '#FF3333', '#33A5FF', '#FFA533', '#33FFD1']
      };
  
      // Use a unique variable name for the bar chart
      const salesCtx = document.getElementById('salesChart').getContext('2d');
      let salesChart = new Chart(salesCtx, {
          type: 'bar',
          data: {
              labels: monthlyLabels,
              datasets: [{
                  label: 'Sales',
                  data: monthlyData,
                  backgroundColor: colors.monthly,
                  borderColor: colors.monthly.map(color => color.replace(/[^,]+(?=\))/, '1')),
                  borderWidth: 1
              }]
          },
          options: {
              responsive: true,
              plugins: {
                  legend: {
                      position: 'top',
                  },
                  title: {
                      display: true,
                      text: 'Monthly Sales'
                  }
              },
              scales: {
                  y: {
                      beginAtZero: true
                  }
              }
          }
      });
  
      // Update chart based on selected time range
      function updateChart() {
          const timeRange = document.getElementById('timeRange').value;
  
          let newLabels, newData, newColors, title;
          if (timeRange === 'daily') {
              newLabels = dailyLabels;
              newData = dailyData;
              newColors = colors.daily;
              title = 'Daily Sales';
          } else if (timeRange === 'weekly') {
              newLabels = weeklyLabels;
              newData = weeklyData;
              newColors = colors.weekly;
              title = 'Weekly Sales';
          } else {
              newLabels = monthlyLabels;
              newData = monthlyData;
              newColors = colors.monthly;
              title = 'Monthly Sales';
          }
  
          // Update chart data
          salesChart.data.labels = newLabels;
          salesChart.data.datasets[0].data = newData;
          salesChart.data.datasets[0].backgroundColor = newColors;
          salesChart.data.datasets[0].borderColor = newColors.map(color => color.replace(/[^,]+(?=\))/, '1'));
          salesChart.options.plugins.title.text = title;
          salesChart.update();
      }
  </script>
  
@endsection
