<?php include 'customer-header.php'; ?>

<?php include 'customer-sidebar.php'; ?>

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar -->
        <?php include 'customer-topbar.php'; ?>

        <!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">My Orders</h1>
            </div>

            <!-- Content Row -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Order History</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Total</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>#12345</td>
                                            <td>2023-01-15</td>
                                            <td><span class="badge badge-success">Delivered</span></td>
                                            <td>$245.99</td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-info">View</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>#12344</td>
                                            <td>2023-01-10</td>
                                            <td><span class="badge badge-warning">Shipped</span></td>
                                            <td>$120.50</td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-info">View</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>#12343</td>
                                            <td>2023-01-05</td>
                                            <td><span class="badge badge-info">Processing</span></td>
                                            <td>$89.99</td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-info">View</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <?php include 'customer-footer.php'; ?>