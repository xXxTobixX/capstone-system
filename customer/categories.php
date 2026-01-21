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
                <h1 class="h3 mb-0 text-gray-800">Categories</h1>
            </div>

            <!-- Content Row -->
            <div class="row">
                <?php
                // Get all active categories from the database
                require_once __DIR__ . '/../config/database.php';
                $pdo = getConnection();
                $stmt = $pdo->query("SELECT name, description, icon FROM categories WHERE status = 'active' ORDER BY name");
                $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (!empty($categories)) {
                    foreach ($categories as $category) {
                        // Use a default image or the category icon if available
                        $imageSrc = !empty($category['icon']) ? 'https://placehold.co/300x200' : 'https://placehold.co/300x200';
                        $description = !empty($category['description']) ? $category['description'] : 'Browse products in ' . htmlspecialchars($category['name']);
                ?>
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card h-100 position-relative">
                        <img class="card-img-top" src="<?php echo $imageSrc; ?>" alt="Category Image">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($category['name']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($description); ?></p>
                            <a href="products.php?category=<?php echo urlencode($category['name']); ?>" class="btn btn-primary">Browse Products</a>
                        </div>
                    </div>
                </div>
                <?php
                    }
                } else {
                ?>
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <h5 class="card-title">No Categories Available</h5>
                            <p class="card-text">There are currently no categories available.</p>
                        </div>
                    </div>
                </div>
                <?php
                }
                ?>
            </div>

        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <?php include 'customer-footer.php'; ?>