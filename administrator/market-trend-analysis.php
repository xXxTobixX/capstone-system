<?php 
include 'admin-header.php'; 

// Get dashboard counts
require_once '../config/database.php';
$pdo = getConnection();

// Get total products
$stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
$totalProducts = $stmt->fetchColumn();

// Get total sales/orders (assuming there is an orders table)
$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
$totalOrders = $stmt->fetchColumn();

// Get total vendors
$stmt = $pdo->query("SELECT COUNT(*) as count FROM vendor_applications WHERE status = 'approved'");
$totalVendors = $stmt->fetchColumn();

// Get total customers
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'customer'");
$totalCustomers = $stmt->fetchColumn();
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
                        <h1 class="h3 mb-0 text-gray-800">Market Trend Analysis</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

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

                        <!-- Total Orders Card -->
                        <div class="col-3 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Orders</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalOrders; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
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
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalVendors; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-store fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Customers Card -->
                        <div class="col-3 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Total Customers</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalCustomers; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->

                    <div class="row">

                        <!-- API Key Configuration Card -->
                        <div class="col-xl-12 col-lg-12 mb-4">
                            <div class="card shadow">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Gemini AI Configuration</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label for="geminiApiKeyInput">Gemini API Key</label>
                                                <input type="password" class="form-control" id="geminiApiKeyInput" placeholder="Enter your Gemini API key">
                                                <small class="form-text text-muted">
                                                    Get your API key from <a href="https://aistudio.google.com/" target="_blank">Google AI Studio</a>. 
                                                    Make sure to enable the Generative Language API.
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-4 d-flex align-items-end">
                                            <div>
                                                <button class="btn btn-primary" id="saveApiKeyBtn">Save API Key</button>
                                                <button class="btn btn-outline-secondary ml-2" id="testApiKeyBtn">Test Connection</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div id="apiStatusMessage"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Market Trend Analysis Card -->
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">AI-Powered Market Trend Analysis</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">AI Analysis Options:</div>
                                            <a class="dropdown-item" href="#" id="dailyTrends">Daily Trends</a>
                                            <a class="dropdown-item" href="#" id="weeklyTrends">Weekly Trends</a>
                                            <a class="dropdown-item" href="#" id="monthlyTrends">Monthly Trends</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#" id="customAnalysis">Custom Analysis</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="mb-4">
                                        <div class="text-center py-5" id="marketTrendPlaceholder">
                                            <i class="fas fa-brain fa-3x text-gray-300 mb-3"></i>
                                            <h5 class="text-gray-500">Gemini AI Market Analysis</h5>
                                            <p class="text-gray-400">Unlock valuable market insights using artificial intelligence</p>
                                            <button id="analyzeTrendsBtn" class="btn btn-success btn-lg mt-3">
                                                <i class="fas fa-magic fa-sm fa-fw text-gray-400"></i> Analyze Market Trends
                                            </button>
                                            <p class="mt-3 text-muted">Connect your Gemini AI to get personalized market trend analysis</p>
                                        </div>
                                        
                                        <!-- Analysis Results Container -->
                                        <div id="analysisResults" style="display:none;">
                                            <div class="analysis-content">
                                                <div class="row mb-4">
                                                    <div class="col-md-12">
                                                        <div class="alert alert-info">
                                                            <i class="fas fa-info-circle"></i> <strong>Analysis Period:</strong> <span id="analysisPeriod">Current Month</span> | 
                                                            <strong>Status:</strong> <span id="analysisStatus" class="text-success">Completed</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-4">
                                                    <h5><i class="fas fa-chart-bar text-primary mr-2"></i>Market Summary</h5>
                                                    <p id="analysisSummary">Our AI has analyzed your marketplace data to identify key trends and opportunities.</p>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-lg-6 mb-4">
                                                        <h5><i class="fas fa-fire text-danger mr-2"></i>Hot Categories</h5>
                                                        <ul class="list-group list-group-flush" id="hotCategories">
                                                            <!-- Categories will be populated here -->
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-6 mb-4">
                                                        <h5><i class="fas fa-trending-up text-success mr-2"></i>Growth Opportunities</h5>
                                                        <ul class="list-group list-group-flush" id="growthOpportunities">
                                                            <!-- Growth opportunities will be populated here -->
                                                        </ul>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-4">
                                                    <h5><i class="fas fa-lightbulb text-warning mr-2"></i>Strategic Recommendations</h5>
                                                    <ul class="list-group list-group-flush" id="recommendationsList">
                                                        <!-- Recommendations will be populated here -->
                                                    </ul>
                                                </div>
                                                
                                                <div class="mb-4">
                                                    <h5><i class="fas fa-exclamation-triangle text-info mr-2"></i>Market Risks & Considerations</h5>
                                                    <p id="marketRisks">Identified potential challenges and market shifts to monitor closely.</p>
                                                </div>
                                                
                                                <div class="text-center mt-4">
                                                    <button class="btn btn-primary" id="regenerateAnalysis">
                                                        <i class="fas fa-sync-alt"></i> Regenerate Analysis
                                                    </button>
                                                    <button class="btn btn-outline-primary" id="exportAnalysis">
                                                        <i class="fas fa-download"></i> Export Report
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
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <?php include 'admin-footer.php'; ?>

            <script>
                $(document).ready(function() {
                    // Load saved API key if exists
                    const savedApiKey = localStorage.getItem('geminiApiKey');
                    if (savedApiKey) {
                        $('#geminiApiKeyInput').val(savedApiKey);
                        $('#apiStatusMessage').html('<div class="alert alert-success">API key loaded from storage</div>');
                    }
                    
                    // Handle save API key button
                    $('#saveApiKeyBtn').on('click', function() {
                        const apiKey = $('#geminiApiKeyInput').val().trim();
                        
                        if (!apiKey) {
                            $('#apiStatusMessage').html('<div class="alert alert-danger">Please enter a valid API key</div>');
                            return;
                        }
                        
                        localStorage.setItem('geminiApiKey', apiKey);
                        $('#apiStatusMessage').html('<div class="alert alert-success">API key saved successfully!</div>');
                        
                        // Hide success message after 3 seconds
                        setTimeout(function() {
                            $('#apiStatusMessage').html('');
                        }, 3000);
                    });
                    
                    // Handle test API key button
                    $('#testApiKeyBtn').on('click', function() {
                        const apiKey = $('#geminiApiKeyInput').val().trim();
                        
                        if (!apiKey) {
                            $('#apiStatusMessage').html('<div class="alert alert-danger">Please enter an API key first</div>');
                            return;
                        }
                        
                        $('#apiStatusMessage').html(`
                            <div class="alert alert-info">
                                <div class="d-flex align-items-center">
                                    <div class="spinner-border spinner-border-sm mr-2" role="status"></div>
                                    <span>Testing API connection and performing diagnostics...</span>
                                </div>
                            </div>
                        `);
                        
                        // First try the regular test
                        $.ajax({
                            url: '../includes/test_gemini_api.php',
                            method: 'POST',
                            data: {
                                api_key: apiKey
                            },
                            timeout: 15000, // 15 second timeout
                            success: function(response) {
                                if (response.success) {
                                    $('#apiStatusMessage').html('<div class="alert alert-success">✅ API key is valid and working!</div>');
                                } else {
                                    // If regular test fails, run diagnostic test
                                    runDiagnosticTest(apiKey);
                                }
                            },
                            error: function(xhr, status, error) {
                                console.log('Regular test failed:', status, error);
                                // Run diagnostic test for detailed error info
                                runDiagnosticTest(apiKey);
                            }
                        });
                    });
                    
                    // Diagnostic test function
                    function runDiagnosticTest(apiKey) {
                        $('#apiStatusMessage').html(`
                            <div class="alert alert-warning">
                                <div class="d-flex align-items-center">
                                    <div class="spinner-border spinner-border-sm mr-2" role="status"></div>
                                    <span>Running detailed diagnostics...</span>
                                </div>
                            </div>
                        `);
                        
                        $.ajax({
                            url: '../includes/diagnostic_gemini_test.php',
                            method: 'POST',
                            data: {
                                api_key: apiKey
                            },
                            timeout: 20000, // 20 second timeout
                            success: function(response) {
                                displayDiagnosticResults(response);
                            },
                            error: function(xhr, status, error) {
                                $('#apiStatusMessage').html(`
                                    <div class="alert alert-danger">
                                        <h5>❌ Connection Failed</h5>
                                        <p><strong>Error:</strong> ${error}</p>
                                        <p><strong>Status:</strong> ${status}</p>
                                        <hr>
                                        <h6>Possible Solutions:</h6>
                                        <ul>
                                            <li>Check your internet connection</li>
                                            <li>Verify firewall/proxy settings</li>
                                            <li>Ensure the API key is correct</li>
                                            <li>Try restarting your web server (XAMPP)</li>
                                        </ul>
                                    </div>
                                `);
                            }
                        });
                    }
                    
                    // Display diagnostic results
                    function displayDiagnosticResults(response) {
                        let html = '<div class="alert alert-info"><h5>🔍 Diagnostic Results</h5>';
                        
                        if (response.debug_info) {
                            html += '<h6>System Information:</h6><ul>';
                            html += `<li>PHP Version: ${response.debug_info.php_version}</li>`;
                            html += `<li>cURL Enabled: ${response.debug_info.curl_enabled ? '✅ Yes' : '❌ No'}</li>`;
                            html += `<li>OpenSSL Enabled: ${response.debug_info.openssl_enabled ? '✅ Yes' : '❌ No'}</li>`;
                            html += `<li>allow_url_fopen: ${response.debug_info.allow_url_fopen ? '✅ Yes' : '❌ No'}</li>`;
                            html += '</ul>';
                        }
                        
                        if (response.connection_error) {
                            html += `<div class="alert alert-danger mt-3">
                                <h6>❌ Connection Error Details:</h6>
                                <p><strong>Message:</strong> ${response.connection_error.message}</p>
                                <p><strong>PHP Error:</strong> ${response.connection_error.php_error}</p>
                            </div>`;
                        }
                        
                        if (response.connectivity_test) {
                            const statusClass = response.connectivity_test.google_access === 'SUCCESS' ? 'alert-success' : 'alert-danger';
                            html += `<div class="alert ${statusClass} mt-3">
                                <h6>🌐 Network Connectivity:</h6>
                                <p>Google Access: ${response.connectivity_test.google_access === 'SUCCESS' ? '✅ Working' : '❌ Blocked'}</p>
                                <p>Status: ${response.connectivity_test.network_status}</p>
                            </div>`;
                        }
                        
                        if (response.api_error) {
                            html += `<div class="alert alert-warning mt-3">
                                <h6>⚠️ API Response Error:</h6>
                                <p><strong>Status:</strong> ${response.api_error.status}</p>
                                <p><strong>Message:</strong> ${response.api_error.message}</p>
                                <p><strong>Code:</strong> ${response.api_error.code}</p>
                            </div>`;
                        }
                        
                        if (response.success) {
                            html += '<div class="alert alert-success mt-3">✅ All tests passed! API key is working correctly.</div>';
                        }
                        
                        html += '</div>';
                        $('#apiStatusMessage').html(html);
                    }
                    
                    // Handle analyze trends button click
                    $('#analyzeTrendsBtn').on('click', function() {
                        // Get API key from localStorage
                        const apiKey = localStorage.getItem('geminiApiKey');
                        
                        if (!apiKey) {
                            alert('Please configure your Gemini API Key first.\nGo to Market Trend Analysis to set up your API key.');
                            return;
                        }
                        
                        performAnalysis(apiKey);
                    });
                    
                    // Handle regenerate analysis button
                    $('#regenerateAnalysis').on('click', function() {
                        const apiKey = localStorage.getItem('geminiApiKey');
                        
                        if (!apiKey) {
                            alert('Please configure your Gemini API Key first.\nGo to Market Trend Analysis to set up your API key.');
                            return;
                        }
                        
                        performAnalysis(apiKey);
                    });
                    
                    // Handle export analysis button
                    $('#exportAnalysis').on('click', function() {
                        alert('Export functionality would save the analysis report to PDF/Excel');
                        // In a real implementation, this would trigger a download
                    });
                    
                    // Handle dropdown menu items
                    $('#dailyTrends').on('click', function(e) {
                        e.preventDefault();
                        $('#analysisPeriod').text('Daily');
                        updateAnalysisTimeFrame('daily');
                    });
                    
                    $('#weeklyTrends').on('click', function(e) {
                        e.preventDefault();
                        $('#analysisPeriod').text('Weekly');
                        updateAnalysisTimeFrame('weekly');
                    });
                    
                    $('#monthlyTrends').on('click', function(e) {
                        e.preventDefault();
                        $('#analysisPeriod').text('Monthly');
                        updateAnalysisTimeFrame('monthly');
                    });
                    
                    $('#customAnalysis').on('click', function(e) {
                        e.preventDefault();
                        alert('Custom date range functionality would open a date picker');
                    });
                    
                    // Function to update analysis timeframe
                    function updateAnalysisTimeFrame(timeframe) {
                        const apiKey = localStorage.getItem('geminiApiKey');
                        if (apiKey) {
                            performAnalysis(apiKey, timeframe);
                        }
                    }
                    
                    // Function to perform the analysis
                    function performAnalysis(apiKey, timeFrame = 'monthly') {
                        // Show loading indicator and hide placeholder
                        $('#marketTrendPlaceholder').hide();
                        $('#analysisResults').show();
                        
                        // Show loading state with timer
                        let startTime = Date.now();
                        let loadingInterval = setInterval(function() {
                            let elapsedSeconds = Math.floor((Date.now() - startTime) / 1000);
                            $('#analysisResults').find('.text-muted').text(
                                'Processing marketplace data to identify trends and opportunities (Elapsed: ' + elapsedSeconds + 's)'
                            );
                        }, 1000);
                        
                        $('#analysisResults').html(`
                            <div class="text-center py-5">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                                <p class="mt-3">Analyzing market trends with AI...</p>
                                <p class="text-muted">Processing marketplace data to identify trends and opportunities (Elapsed: 0s)</p>
                                <div class="mt-3">
                                    <button class="btn btn-outline-secondary btn-sm" id="cancelAnalysis">Cancel Analysis</button>
                                    <button class="btn btn-warning btn-sm ml-2" id="useMockData">Use Mock Data</button>
                                </div>
                            </div>
                        `);
                        
                        // Handle cancel button
                        $(document).off('click', '#cancelAnalysis').on('click', '#cancelAnalysis', function() {
                            clearInterval(loadingInterval);
                            $('#marketTrendPlaceholder').show();
                            $('#analysisResults').hide();
                        });
                        
                        // Handle use mock data button
                        $(document).off('click', '#useMockData').on('click', '#useMockData', function() {
                            clearInterval(loadingInterval);
                            displayAnalysisResults({
                                summary: 'Market analysis shows steady growth with strong performance in electronics and fashion categories. Customer engagement metrics indicate positive trends across all major product segments.',
                                hot_categories: [
                                    {'name': 'Electronics', 'trend_score': 'Very High'},
                                    {'name': 'Fashion & Apparel', 'trend_score': 'High'},
                                    {'name': 'Home & Garden', 'trend_score': 'Medium'}
                                ],
                                growth_opportunities: [
                                    {'description': 'Expand mobile accessories category', 'potential': 'High'},
                                    {'description': 'Develop sustainable product lines', 'potential': 'Medium'},
                                    {'description': 'Enhance international shipping options', 'potential': 'High'}
                                ],
                                recommendations: [
                                    'Focus marketing efforts on trending electronics categories',
                                    'Implement seasonal promotional campaigns',
                                    'Improve vendor onboarding process to increase supplier diversity',
                                    'Enhance mobile shopping experience for better conversion rates'
                                ],
                                risks: 'Monitor supply chain disruptions and currency fluctuations that may impact international vendors. Keep watch on changing consumer preferences toward sustainable products.'
                            }, timeFrame);
                        });
                        
                        // Prepare product data for analysis by fetching from backend
                        $.ajax({
                            url: '../includes/get_market_data.php',
                            method: 'GET',
                            timeout: 10000, // 10 second timeout
                            success: function(data) {
                                // Clear the interval since we got data
                                clearInterval(loadingInterval);
                                
                                // Prepare product data for analysis
                                const productData = {
                                    top_selling: data.top_selling || [],
                                    most_viewed: data.most_viewed || [],
                                    trending_categories: data.trending_categories || [],
                                    seasonal_trends: data.seasonal_trends || [],
                                    customer_behavior: data.customer_behavior || [],
                                    vendor_performance: data.vendor_performance || [],
                                    revenue_data: data.revenue_data || []
                                };
                                
                                // Call the backend API to perform actual analysis
                                $.ajax({
                                    url: '../includes/process_gemini_analysis.php',
                                    method: 'POST',
                                    data: {
                                        api_key: apiKey,
                                        time_frame: timeFrame,
                                        product_data: JSON.stringify(productData)
                                    },
                                    timeout: 45000, // 45 second timeout for AI processing
                                    success: function(response) {
                                        clearInterval(loadingInterval);
                                        if(response.success) {
                                            displayAnalysisResults(response.analysis, timeFrame);
                                        } else {
                                            displayAnalysisError(response.message || 'Failed to get analysis from AI service. Please check your API key and try again.');
                                        }
                                    },
                                    error: function(xhr, status, error) {
                                        clearInterval(loadingInterval);
                                        console.log('Analysis request failed:', status, error);
                                        if (status === 'timeout') {
                                            // Don't show error immediately, user can continue with mock data
                                            console.log('Analysis timed out, but showing mock data option');
                                        } else {
                                            displayAnalysisError('Connection error: ' + error + '. Please check your API key and network connection.');
                                        }
                                    }
                                });
                            },
                            error: function(xhr, status, error) {
                                clearInterval(loadingInterval);
                                console.error('Error fetching market data:', status, error);
                                
                                // Continue with empty data if market data fetch fails
                                const productData = {
                                    top_selling: [],
                                    most_viewed: [],
                                    trending_categories: [],
                                    seasonal_trends: [],
                                    customer_behavior: [],
                                    vendor_performance: [],
                                    revenue_data: []
                                };
                                
                                // Call the backend API to perform analysis with empty data
                                $.ajax({
                                    url: '../includes/process_gemini_analysis.php',
                                    method: 'POST',
                                    data: {
                                        api_key: apiKey,
                                        time_frame: timeFrame,
                                        product_data: JSON.stringify(productData)
                                    },
                                    timeout: 45000,
                                    success: function(response) {
                                        clearInterval(loadingInterval);
                                        if(response.success) {
                                            displayAnalysisResults(response.analysis, timeFrame);
                                        } else {
                                            displayAnalysisError(response.message || 'Failed to get analysis from AI service. Please check your API key and try again.');
                                        }
                                    },
                                    error: function(xhr, status, error) {
                                        clearInterval(loadingInterval);
                                        console.log('Fallback analysis failed:', status, error);
                                        if (status === 'timeout') {
                                            displayAnalysisError('Request timed out. The analysis is taking longer than expected. You can use the mock data option above.');
                                        } else {
                                            displayAnalysisError('Connection error: ' + error + '. Please check your API key and network connection.');
                                        }
                                    }
                                });
                            }
                        });
                    }
                    
                    // Function to display analysis results
                    function displayAnalysisResults(analysis, timeFrame) {
                        // Update period
                        $('#analysisPeriod').text(getTimeFrameText(timeFrame));
                        
                        // Update executive summary
                        $('#analysisSummary').text(analysis.executive_summary || 'Comprehensive market analysis completed with detailed business intelligence insights.');
                        
                        // Update market classification
                        let classificationHtml = '';
                        if (analysis.market_classification) {
                            if (analysis.market_classification.bull_market_sectors && analysis.market_classification.bull_market_sectors.length > 0) {
                                classificationHtml += '<h6 class="text-success"><i class="fas fa-arrow-up mr-2"></i>Bull Market (Growing Sectors)</h6><ul>';
                                analysis.market_classification.bull_market_sectors.forEach(function(sector) {
                                    classificationHtml += `<li class="mb-1"><i class="fas fa-chart-line text-success mr-2"></i>${sector}</li>`;
                                });
                                classificationHtml += '</ul>';
                            }
                            
                            if (analysis.market_classification.bear_market_sectors && analysis.market_classification.bear_market_sectors.length > 0) {
                                classificationHtml += '<h6 class="text-danger"><i class="fas fa-arrow-down mr-2"></i>Bear Market (Declining Sectors)</h6><ul>';
                                analysis.market_classification.bear_market_sectors.forEach(function(sector) {
                                    classificationHtml += `<li class="mb-1"><i class="fas fa-chart-line text-danger mr-2"></i>${sector}</li>`;
                                });
                                classificationHtml += '</ul>';
                            }
                            
                            if (analysis.market_classification.sideways_markets && analysis.market_classification.sideways_markets.length > 0) {
                                classificationHtml += '<h6 class="text-warning"><i class="fas fa-arrows-alt-h mr-2"></i>Sideways Markets (Stable)</h6><ul>';
                                analysis.market_classification.sideways_markets.forEach(function(sector) {
                                    classificationHtml += `<li class="mb-1"><i class="fas fa-minus text-warning mr-2"></i>${sector}</li>`;
                                });
                                classificationHtml += '</ul>';
                            }
                        }
                        $('#hotCategories').html(classificationHtml || '<li class="list-group-item">No market classification data available</li>');
                        
                        // Update pattern analysis
                        let patternsHtml = '';
                        if (analysis.pattern_analysis) {
                            if (analysis.pattern_analysis.seasonal_patterns && analysis.pattern_analysis.seasonal_patterns.length > 0) {
                                patternsHtml += '<h6><i class="fas fa-calendar-alt text-info mr-2"></i>Seasonal/Cyclical Patterns</h6><ul>';
                                analysis.pattern_analysis.seasonal_patterns.forEach(function(pattern) {
                                    patternsHtml += `<li class="mb-1"><i class="fas fa-sync text-info mr-2"></i>${pattern}</li>`;
                                });
                                patternsHtml += '</ul>';
                            }
                            
                            if (analysis.pattern_analysis.preference_shifts && analysis.pattern_analysis.preference_shifts.length > 0) {
                                patternsHtml += '<h6><i class="fas fa-users text-primary mr-2"></i>Shifting Preferences</h6><ul>';
                                analysis.pattern_analysis.preference_shifts.forEach(function(shift) {
                                    patternsHtml += `<li class="mb-1"><i class="fas fa-exchange-alt text-primary mr-2"></i>${shift}</li>`;
                                });
                                patternsHtml += '</ul>';
                            }
                            
                            if (analysis.pattern_analysis.market_gaps && analysis.pattern_analysis.market_gaps.length > 0) {
                                patternsHtml += '<h6><i class="fas fa-lightbulb text-warning mr-2"></i>Market Gaps & Opportunities</h6><ul>';
                                analysis.pattern_analysis.market_gaps.forEach(function(gap) {
                                    patternsHtml += `<li class="mb-1"><i class="fas fa-bullseye text-warning mr-2"></i>${gap}</li>`;
                                });
                                patternsHtml += '</ul>';
                            }
                        }
                        $('#growthOpportunities').html(patternsHtml || '<li class="list-group-item">No pattern analysis data available</li>');
                        
                        // Update competitive intelligence
                        let competitiveHtml = '<h6><i class="fas fa-award text-success mr-2"></i>Competitive Intelligence</h6><ul>';
                        if (analysis.competitive_intelligence) {
                            if (analysis.competitive_intelligence.competitor_benchmarking && analysis.competitive_intelligence.competitor_benchmarking.length > 0) {
                                analysis.competitive_intelligence.competitor_benchmarking.forEach(function(insight) {
                                    competitiveHtml += `<li class="mb-1"><i class="fas fa-chart-bar text-success mr-2"></i>${insight}</li>`;
                                });
                            }
                            competitiveHtml += `<li class="mb-1"><strong>Positioning:</strong> ${analysis.competitive_intelligence.market_positioning || 'N/A'}</li>`;
                        } else {
                            competitiveHtml += '<li class="mb-1">No competitive intelligence data available</li>';
                        }
                        competitiveHtml += '</ul>';
                        
                        // Update demographic insights
                        let demographicHtml = '<h6><i class="fas fa-user-friends text-info mr-2"></i>Demographic & Psychographic Insights</h6><ul>';
                        if (analysis.demographic_insights) {
                            if (analysis.demographic_insights.demographic_shifts && analysis.demographic_insights.demographic_shifts.length > 0) {
                                demographicHtml += '<li><strong>Demographic Shifts:</strong><ul>';
                                analysis.demographic_insights.demographic_shifts.forEach(function(shift) {
                                    demographicHtml += `<li class="ml-3 mb-1"><i class="fas fa-users text-info mr-2"></i>${shift}</li>`;
                                });
                                demographicHtml += '</ul></li>';
                            }
                            
                            if (analysis.demographic_insights.psychographic_changes && analysis.demographic_insights.psychographic_changes.length > 0) {
                                demographicHtml += '<li><strong>Psychographic Changes:</strong><ul>';
                                analysis.demographic_insights.psychographic_changes.forEach(function(change) {
                                    demographicHtml += `<li class="ml-3 mb-1"><i class="fas fa-brain text-purple mr-2"></i>${change}</li>`;
                                });
                                demographicHtml += '</ul></li>';
                            }
                        } else {
                            demographicHtml += '<li>No demographic data available</li>';
                        }
                        demographicHtml += '</ul>';
                        
                        // Combine competitive and demographic insights
                        $('#recommendationsList').html(competitiveHtml + demographicHtml);
                        
                        // Update business forecasting and optimization
                        let forecastingHtml = '<h6><i class="fas fa-chart-line text-primary mr-2"></i>Business Forecasting & Risk Assessment</h6><ul>';
                        if (analysis.business_forecasting) {
                            forecastingHtml += `<li class="mb-1"><strong>Sales Forecast:</strong> ${analysis.business_forecasting.sales_forecasts || 'N/A'}</li>`;
                            
                            if (analysis.business_forecasting.risk_assessment && analysis.business_forecasting.risk_assessment.length > 0) {
                                forecastingHtml += '<li><strong>Risk Factors:</strong><ul>';
                                analysis.business_forecasting.risk_assessment.forEach(function(risk) {
                                    forecastingHtml += `<li class="ml-3 mb-1"><i class="fas fa-exclamation-triangle text-warning mr-2"></i>${risk}</li>`;
                                });
                                forecastingHtml += '</ul></li>';
                            }
                            
                            if (analysis.business_forecasting.product_viability && analysis.business_forecasting.product_viability.length > 0) {
                                forecastingHtml += '<li><strong>Product Viability:</strong><ul>';
                                analysis.business_forecasting.product_viability.forEach(function(viability) {
                                    forecastingHtml += `<li class="ml-3 mb-1"><i class="fas fa-check-circle text-success mr-2"></i>${viability}</li>`;
                                });
                                forecastingHtml += '</ul></li>';
                            }
                        } else {
                            forecastingHtml += '<li>No forecasting data available</li>';
                        }
                        forecastingHtml += '</ul>';
                        
                        let optimizationHtml = '<h6><i class="fas fa-cogs text-success mr-2"></i>Optimization Strategies</h6><ul>';
                        if (analysis.optimization_strategies) {
                            if (analysis.optimization_strategies.pricing_optimization && analysis.optimization_strategies.pricing_optimization.length > 0) {
                                optimizationHtml += '<li><strong>Pricing Optimization:</strong><ul>';
                                analysis.optimization_strategies.pricing_optimization.forEach(function(strategy) {
                                    optimizationHtml += `<li class="ml-3 mb-1"><i class="fas fa-tag text-success mr-2"></i>${strategy}</li>`;
                                });
                                optimizationHtml += '</ul></li>';
                            }
                            
                            if (analysis.optimization_strategies.inventory_recommendations && analysis.optimization_strategies.inventory_recommendations.length > 0) {
                                optimizationHtml += '<li><strong>Inventory Recommendations:</strong><ul>';
                                analysis.optimization_strategies.inventory_recommendations.forEach(function(recommendation) {
                                    optimizationHtml += `<li class="ml-3 mb-1"><i class="fas fa-boxes text-info mr-2"></i>${recommendation}</li>`;
                                });
                                optimizationHtml += '</ul></li>';
                            }
                            
                            if (analysis.optimization_strategies.marketing_focus && analysis.optimization_strategies.marketing_focus.length > 0) {
                                optimizationHtml += '<li><strong>Marketing Focus:</strong><ul>';
                                analysis.optimization_strategies.marketing_focus.forEach(function(focus) {
                                    optimizationHtml += `<li class="ml-3 mb-1"><i class="fas fa-bullhorn text-primary mr-2"></i>${focus}</li>`;
                                });
                                optimizationHtml += '</ul></li>';
                            }
                        } else {
                            optimizationHtml += '<li>No optimization strategies available</li>';
                        }
                        optimizationHtml += '</ul>';
                        
                        $('#marketRisks').html(forecastingHtml + optimizationHtml);
                    }
                    
                    // Helper function to get timeframe text
                    function getTimeFrameText(timeFrame) {
                        switch(timeFrame) {
                            case 'daily':
                                return 'Today';
                            case 'weekly':
                                return 'This Week';
                            case 'monthly':
                                return 'This Month';
                            default:
                                return 'Current Period';
                        }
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
                                    <li>The Generative Language API is enabled in Google AI Studio</li>
                                    <li>Your server can make outbound HTTPS requests</li>
                                    <li>You have sufficient quota for API requests</li>
                                </ol>
                                <button class="btn btn-primary mt-3" onclick="$('#marketTrendPlaceholder').show(); $('#analysisResults').hide();">Back to Dashboard</button>
                            </div>
                        `);
                    }
                });
            </script>
