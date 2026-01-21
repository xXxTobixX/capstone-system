<?php include 'admin-header.php'; ?>

        <?php include 'admin-sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include 'admin-topbar.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Vendor Performance</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Vendor Performance in Selling Products</h6>
                        </div>
                        
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Vendor Name</th>
                                            <th>Total Products Sold</th>
                                            <th>Total Revenue</th>
                                            <th>Avg. Rating</th>
                                            <th>Response Rate</th>
                                            <th>Join Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>ABC Electronics</td>
                                            <td>120</td>
                                            <td>₱45,600.00</td>
                                            <td>4.5</td>
                                            <td>95%</td>
                                            <td>2024-01-15</td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <a href="view-vendor-details.php?id=1" class="btn btn-primary btn-sm">View</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Fashion Hub PH</td>
                                            <td>85</td>
                                            <td>₱32,400.00</td>
                                            <td>4.2</td>
                                            <td>88%</td>
                                            <td>2024-02-20</td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <a href="view-vendor-details.php?id=2" class="btn btn-primary btn-sm">View</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Home Essentials</td>
                                            <td>210</td>
                                            <td>₱78,900.00</td>
                                            <td>4.7</td>
                                            <td>98%</td>
                                            <td>2024-01-10</td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <a href="view-vendor-details.php?id=3" class="btn btn-primary btn-sm">View</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Mobile Solutions</td>
                                            <td>150</td>
                                            <td>₱56,750.00</td>
                                            <td>4.3</td>
                                            <td>92%</td>
                                            <td>2024-03-05</td>
                                            <td><span class="badge badge-warning">Pending</span></td>
                                            <td>
                                                <a href="view-vendor-details.php?id=4" class="btn btn-primary btn-sm">View</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Grocery Mart</td>
                                            <td>320</td>
                                            <td>₱98,200.00</td>
                                            <td>4.6</td>
                                            <td>96%</td>
                                            <td>2024-01-25</td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <a href="view-vendor-details.php?id=5" class="btn btn-primary btn-sm">View</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

<?php include 'admin-footer.php'; ?>