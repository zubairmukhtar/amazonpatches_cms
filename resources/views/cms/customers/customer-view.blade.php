
  <!DOCTYPE html>
  <html>
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta name="description" content="">
      <meta name="author" content="">
      <title>CMS - Customer Information
      </title>
      <link href="{{ url('') }}/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
      <link href="{{ url('') }}/assets/css/icons.css" rel="stylesheet" type="text/css" />
      <link href="{{ url('') }}/assets/css/style.css" rel="stylesheet" type="text/css" />
      <link href="{{ url('') }}/assets/css/custom.css" rel="stylesheet" type="text/css" />
      <script src="{{ url('') }}/assets/js/modernizr.min.js">
      </script>
      <meta name="csrf-token" content="">
    </head>
    <style>
        .content-page {
          margin: 0 !important;
        }
        .content-page>.content {
          margin: 0 !important;
          padding: 0 !important;
        }
        .content-page>.content .container-fluid {
          padding: 0 !important;
        }
        .content-page .footer {
          left: 0 !important;
        }

.bg-light-theme {
  background: #ffc107;
}
      </style>
    <body class="fixed-left">
      <!-- Begin page -->
      <div id="wrapper">
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="content-page">
          <!-- Start content -->
          <div class="content">
            <div class="container-fluid">
              <div class="portlet">
                <div class="portlet-heading bg-light-theme">
                  <h3 class="portlet-title">
                    <i class="ti-menu-alt mr-2">
                    </i> Customer Information
                  </h3>
                  <div class="portlet-widgets">
                    <span class="divider">
                    </span>
                    <span class="divider">
                    </span>
                    <div class="btn-group pull-right">
                      <button class="btn btn-dark-theme waves-effect waves-light" type="button" onclick="window.history.back(1)">
                        <span class="btn-label">
                        </span>Go back
                      </button>
                    </div>
                  </div>
                  <div class="clearfix">
                  </div>
                </div>
                <div id="bg-primary1" class="panel-collapse collapse show">
                  <div class="portlet-body">
                    <div class="row align-items-center mb-3">
                      <div class="col-md-3">
                      </div>
                      <div class="col-md-6 text-center">
                        <h3 class="m-0">
                          <b>Customer Information
                          </b>
                        </h3>
                      </div>
                      <div class="col-md-3 text-right">
                      </div>
                    </div>
                    <div class="custom_datatable">
                      <table class="table table-bordered table-striped" cellspacing="0" cellpadding="0">
                        <thead>
                          <tr>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>User name</th>
                            <th>Email</th>
                            <th>Company Name</th>
                            <th>Country Name</th>
                            <th>Phone</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>{{$webCustomers->first_name}}</td>
                            <td>{{$webCustomers->last_name}}</td>
                            <td>{{$webCustomers->username}}</td>
                            <td>{{$webCustomers->email}}</td>
                            <td>{{$webCustomers->company_name}}</td>
                            <td>{{$webCustomers->country}}</td>
                            <td>{{$webCustomers->phone}}</td>
                          </tr>
                        </tbody>
                        <tfoot>
                          
                        </tfoot>
                      </table>
                    </div>
                    <!-- custom_datatable -->
                  </div>
                  <!--portlet-body-->
                </div>
              </div>
              <!-- portlet -->
            </div>
            <!-- container -->
          </div>
          <!-- content -->
          
        </div>
        <!-- ============================================================== -->
        <!-- End Right content here -->
        <!-- ============================================================== -->
      </div>
      <!-- END wrapper -->
      <script type="text/javascript">
    
      </script>
    </body>
  </html>
  