<?php 
include 'admin-header.php'; 

// Get dashboard counts
require_once '../config/database.php';
$pdo = getConnection();

// Get total users (excluding admins)
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role IN ('customer', 'vendor')");
$totalUsers = $stmt->fetchColumn();

// Get active vendors (from vendor_applications with approved status)
$stmt = $pdo->query("SELECT COUNT(*) as count FROM vendor_applications WHERE status = 'approved'");
$activeVendors = $stmt->fetchColumn();

// Get total products
$stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
$totalProducts = $stmt->fetchColumn();

// Get pending approvals (from vendor_applications with pending status)
$stmt = $pdo->query("SELECT COUNT(*) as count FROM vendor_applications WHERE status = 'pending'");
$pendingApprovals = $stmt->fetchColumn();
?>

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
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Total Users Card -->
                        <div class="col-3 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Users</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalUsers; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Active Vendors Card -->
                        <div class="col-3 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Active Vendors</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $activeVendors; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-store fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Products Card -->
                        <div class="col-3 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Products</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalProducts; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-box-open fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Approvals Card -->
                        <div class="col-3 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Pending Approvals</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $pendingApprovals; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->

                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Market Trend Analysis</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Analytics Options:</div>
                                            <a class="dropdown-item" href="market-trend-analysis.php">AI Market Analysis</a>
                                            <a class="dropdown-item" href="analytics.php">Detailed Analytics</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="market-trend-analysis.php">View Full Report</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="chart-area">
                                        <div class="text-center py-5" id="marketTrendPlaceholder">
                                            <i class="fas fa-chart-line fa-3x text-gray-300 mb-3"></i>
                                            <h5 class="text-gray-500">Market Trend Analysis</h5>
                                            <p class="text-gray-400">AI-powered insights for your e-commerce business</p>
                                            <a href="market-trend-analysis.php" class="btn btn-primary mt-3">Go to Analysis</a>
                                            <button id="analyzeTrendsBtn" class="btn btn-success mt-3 ml-2">Analyze Trends</button>
                                        </div>
                                        
                                        <!-- Analysis Results Container -->
                                        <div id="analysisResults" style="display:none;">
                                            <div class="analysis-content">
                                                <h4 class="mb-4">Market Trend Analysis Results</h4>
                                                <div class="mb-4">
                                                    <h5><i class="fas fa-chart-bar text-primary mr-2"></i>Summary</h5>
                                                    <p id="analysisSummary">Based on the analysis of your product data, here are the key market trends:</p>
                                                </div>
                                                <div class="mb-4">
                                                    <h5><i class="fas fa-fire text-danger mr-2"></i>In-Demand Products</h5>
                                                    <ul class="list-group list-group-flush" id="inDemandProducts">
                                                        <!-- Products will be populated here -->
                                                    </ul>
                                                </div>
                                                <div class="mb-4">
                                                    <h5><i class="fas fa-lightbulb text-warning mr-2"></i>Recommendations</h5>
                                                    <ul class="list-group list-group-flush" id="recommendationsList">
                                                        <!-- Recommendations will be populated here -->
                                                    </ul>
                                                </div>
                                                <div class="mb-4">
                                                    <h5><i class="fas fa-exclamation-triangle text-info mr-2"></i>Trends to Watch</h5>
                                                    <p id="trendsToWatch">Consumer preferences are shifting toward eco-friendly products. There is an increasing demand for products in the Electronics and Home & Living categories. Fashion categories show seasonal variation with higher demand during holiday periods.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pie Chart -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Revenue Sources</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Dropdown Header:</div>
                                            <a class="dropdown-item" href="#">Action</a>
                                            <a class="dropdown-item" href="#">Another action</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#">Something else here</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="chart-pie pt-4 pb-2">
                                        <canvas id="myPieChart"></canvas>
                                    </div>
                                    <div class="mt-4 text-center small">
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-primary"></i> Direct
                                        </span>
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-success"></i> Social
                                        </span>
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-info"></i> Referral
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Content Column -->
                        <div class="col-lg-6 mb-4">

                            <!-- Project Card Example -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Projects</h6>
                                </div>
                                <div class="card-body">
                                    <h4 class="small font-weight-bold">Server Migration <span
                                            class="float-right">20%</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar bg-danger" role="progressbar" style="width: 20%"
                                            aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <h4 class="small font-weight-bold">Sales Tracking <span
                                            class="float-right">40%</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: 40%"
                                            aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <h4 class="small font-weight-bold">Customer Database <span
                                            class="float-right">60%</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar" role="progressbar" style="width: 60%"
                                            aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <h4 class="small font-weight-bold">Payout Details <span
                                            class="float-right">80%</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar bg-info" role="progressbar" style="width: 80%"
                                            aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <h4 class="small font-weight-bold">Account Setup <span
                                            class="float-right">Complete!</span></h4>
                                    <div class="progress">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%"
                                            aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Color System -->
                            <div class="row">
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-primary text-white shadow">
                                        <div class="card-body">
                                            Primary
                                            <div class="text-white-50 small">#4e73df</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-success text-white shadow">
                                        <div class="card-body">
                                            Success
                                            <div class="text-white-50 small">#1cc88a</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-info text-white shadow">
                                        <div class="card-body">
                                            Info
                                            <div class="text-white-50 small">#36b9cc</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-warning text-white shadow">
                                        <div class="card-body">
                                            Warning
                                            <div class="text-white-50 small">#f6c23e</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-danger text-white shadow">
                                        <div class="card-body">
                                            Danger
                                            <div class="text-white-50 small">#e74a3b</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-secondary text-white shadow">
                                        <div class="card-body">
                                            Secondary
                                            <div class="text-white-50 small">#858796</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-light text-black shadow">
                                        <div class="card-body">
                                            Light
                                            <div class="text-black-50 small">#f8f9fc</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-dark text-white shadow">
                                        <div class="card-body">
                                            Dark
                                            <div class="text-white-50 small">#5a5c69</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-6 mb-4">

                            <!-- Illustrations -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Illustrations</h6>
                                </div>
                                <div class="card-body">
                                    <div class="text-center">
                                        <img class="img-fluid px-3 px-sm-4 mt-3 mb-4" style="width: 25rem;"
                                            src="img/undraw_posting_photo.svg" alt="...">
                                    </div>
                                    <p>Add some quality, svg illustrations to your project courtesy of <a
                                            target="_blank" rel="nofollow" href="https://undraw.co/">unDraw</a>, a
                                        constantly updated collection of beautiful svg images that you can use
                                        completely free and without attribution!</p>
                                    <a target="_blank" rel="nofollow" href="https://undraw.co/">Browse Illustrations on
                                        unDraw &rarr;</a>
                                </div>
                            </div>

                            <!-- Approach -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Development Approach</h6>
                                </div>
                                <div class="card-body">
                                    <p>SB Admin 2 makes extensive use of Bootstrap 4 utility classes in order to reduce
                                        CSS bloat and poor page performance. Custom CSS classes are used to create
                                        custom components and custom utility classes.</p>
                                    <p class="mb-0">Before working with this theme, you should become familiar with the
                                        Bootstrap framework, especially the utility classes.</p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <?php include 'admin-footer.php'; ?>

            <script>
                $(document).ready(function() {
                    // Handle analyze trends button click
                    $('#analyzeTrendsBtn').on('click', function() {
                        // Get API key from localStorage (same as market-trend-analysis.php)
                        const apiKey = localStorage.getItem('geminiApiKey');
                        
                        if (!apiKey) {
                            alert('Please configure your Gemini API Key first in the Market Trend Analysis page.');
                            // Redirect to the market trend analysis page
                            window.location.href = 'market-trend-analysis.php';
                            return;
                        }
                        
                        performAnalysis(apiKey);
                    });
                    
                    // Function to perform the analysis
                    function performAnalysis(apiKey) {
                        // Show loading indicator and hide placeholder
                        $('#marketTrendPlaceholder').hide();
                        $('#analysisResults').show();
                        
                        // Show loading state
                        $('#analysisResults').html(`
                            <div class="text-center py-5">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                                <p class="mt-3">Analyzing market trends with AI...</p>
                            </div>
                        `);
                        
                        // Prepare product data for analysis (using sample data for now)
                        const productData = {
                            top_selling: [],
                            most_viewed: [],
                            wishlist: [],
                            recent: []
                        };
                        
                        // Call the backend API to perform actual analysis
                        $.ajax({
                            url: '../includes/process_gemini_analysis.php',
                            method: 'POST',
                            data: {
                                api_key: apiKey,
                                time_frame: 'monthly', // default time frame
                                product_data: JSON.stringify(productData)
                            },
                            success: function(response) {
                                if(response.success) {
                                    displayAnalysisResults(response.analysis);
                                } else {
                                    displayAnalysisError(response.message || 'Failed to get analysis from Gemini API. Please check your API key and try again.');
                                }
                            },
                            error: function(xhr, status, error) {
                                displayAnalysisError('Connection error: ' + error + '. Please check your API key and network connection.');
                            }
                        });
                    }
                    
                    // Function to display analysis results
                    function displayAnalysisResults(analysis) {
                        // Update summary
                        $('#analysisSummary').text(analysis.summary);
                        
                        // Update in-demand products list
                        let productsHtml = '';
                        analysis.in_demand_products.forEach(function(product) {
                            productsHtml += `
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    ${product.name}
                                    <span class="badge badge-primary badge-pill">${product.trend_score}</span>
                                </li>
                            `;
                        });
                        $('#inDemandProducts').html(productsHtml);
                        
                        // Update recommendations list
                        let recommendationsHtml = '';
                        analysis.recommendations.forEach(function(rec) {
                            recommendationsHtml += `
                                <li class="list-group-item"><i class="fas fa-check-circle text-success mr-2"></i>${rec}</li>
                            `;
                        });
                        $('#recommendationsList').html(recommendationsHtml);
                        
                        // Update trends to watch
                        $('#trendsToWatch').text(analysis.trends_to_watch);
                    }
                    
                    // Function to display analysis errors
                    function displayAnalysisError(errorMessage) {
                        $('#analysisResults').html(`
                            <div class="alert alert-danger" role="alert">
                                <h4 class="alert-heading">Analysis Error!</h4>
                                <p>Error: ${errorMessage}</p>
                                <hr>
                                <p class="mb-0">Please make sure:</p>
                                <ol>
                                    <li>Your Gemini API key is valid and has proper permissions</li>
                                    <li>The Generative Language API is enabled in Google Cloud Console</li>
                                    <li>Your server can make outbound HTTPS requests</li>
                                    <li>You have billing enabled for your Google Cloud project</li>
                                </ol>
                                <button class="btn btn-primary mt-3" onclick="location.href='market-trend-analysis.php'">Go to API Configuration</button>
                            </div>
                        `);
                    }
                });
            </script>
