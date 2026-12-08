<?php
$current_path = $_SERVER['PHP_SELF'];
$current_page = basename($_SERVER['PHP_SELF']);
$project_root = rtrim(str_replace('\\', '/', realpath(dirname(__DIR__))), '/');
$script_directory = rtrim(str_replace('\\', '/', realpath(dirname($_SERVER['SCRIPT_FILENAME']))), '/');
$relative_directory = trim(substr($script_directory, strlen($project_root)), '/');
$directory_depth = $relative_directory === '' ? 0 : substr_count($relative_directory, '/') + 1;
$base_prefix = str_repeat('../', $directory_depth);
?>

<!-- desktop nav bar -->
<div class="bottom-border desktop-nav drop-shadow">
    <div class="header container" id="nav">
        <a href="<?= $base_prefix ?>index.php" class="logo">
            <img src="<?= $base_prefix ?>img/Generic/logo_emblem.png" alt="Logo">
        </a>
        <nav>
            <ul class="nav-links" style="height: 80px;">
                <li><a href="<?= $base_prefix ?>index.php" class="first-nav <?= strpos($current_path, 'index.php') !== false ? 'active' : '' ?>">HOME</a></li>
                <li id="company-link"><a href="<?= $base_prefix ?>company/about.php" class="first-nav <?= strpos($current_path, '/company') !== false ? 'active' : '' ?>">COMPANY</a></li>
                <li id="solutions-link"><a href="<?= $base_prefix ?>solutions.php" class="first-nav <?= strpos($current_path, '/solutions') !== false ? 'active' : '' ?>">SOLUTIONS</a></li>
                <li id="products-link"><a href="<?= $base_prefix ?>products.php" class="first-nav <?= strpos($current_path, '/products') !== false ? 'active' : '' ?>">PRODUCTS</a></li>
                <li><a href="<?= $base_prefix ?>contact.php" class="text-nowrap first-nav <?= strpos($current_path, 'contact.php') !== false ? 'active' : '' ?>">CONTACT US</a></li>
            </ul>
        </nav>
    </div>
</div>

<!-- mobile nav -->
<div class="mobile-nav bottom-border">
    <nav class="navbar navbar-expand-xl navbar-light bg-white">
        <div class="container">
            <a href="<?= $base_prefix ?>index.php" class="logo">
                <img src="<?= $base_prefix ?>img/Generic/logo_emblem.png" alt="Logo">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="#">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                            Company
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="<?= $base_prefix ?>company/about.php">About Us</a>
                            <a class="dropdown-item" href="<?= $base_prefix ?>company/our-edge.php">Our Edge</a>
                            <a class="dropdown-item" href="<?= $base_prefix ?>company/history.php">History</a>
                            <a class="dropdown-item" href="<?= $base_prefix ?>company/awards.php">Awards</a>
                            <!-- <a class="dropdown-item" href="company/become-a-customer.php">Become a Customer</a> -->
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                            Solutions
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="<?= $base_prefix ?>solutions.php">All Solutions</a>
                            <a class="dropdown-item" href="<?= $base_prefix ?>solutions/inspection.php">Inspection</a>
                            <a class="dropdown-item" href="<?= $base_prefix ?>solutions/machine.php">Machines</a>
                            <a class="dropdown-item" href="<?= $base_prefix ?>solutions/testing.php">Testing</a>
                            <a class="dropdown-item" href="<?= $base_prefix ?>solutions/R&D.php">R&D</a>
                            <a class="dropdown-item" href="<?= $base_prefix ?>solutions/mold&tool.php">Mold & Tool</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                            Products
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="<?= $base_prefix ?>products.php">All Products</a>
                            <a class="dropdown-item" href="<?= $base_prefix ?>products/stamping-parts.php">Stamping Parts</a>
                            <a class="dropdown-item" href="<?= $base_prefix ?>products/handles.php">Handles</a>
                            <a class="dropdown-item" href="<?= $base_prefix ?>products/die-cast.php">Die Cast</a>
                            <a class="dropdown-item" href="<?= $base_prefix ?>products/manifold.php">Manifold</a>
                            <a class="dropdown-item" href="<?= $base_prefix ?>products/oem.php">Advertising Fixtures & OEM Products</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_prefix ?>contact.php">Contact Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>

<!-- Company -->
<div class="menu-wrap bottom-border drop-shadow" id="company-nav">
    <div class="container menu-container">
        <div class="line line-1-3"></div>
        <div class="row w-100">
            <div class="col-md-4 d-flex align-items-center">
                <h4>CELEBRATING OUR LEGACY, CRAFTING THE FUTURE</h4>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <ul class="nav-links flex-column align-items-start">
                    <li><a href="<?= $base_prefix ?>company/about.php" class="<?= $current_page == 'about.php' ? 'active' : '' ?>">About Us</a></li>
                    <li><a href="<?= $base_prefix ?>company/our-edge.php" class="<?= $current_page == 'our-edge.php' ? 'active' : '' ?>">Our Edge</a></li>
                    <li><a href="<?= $base_prefix ?>company/history.php" class="<?= $current_page == 'history.php' ? 'active' : '' ?>">History</a></li>
                    <li><a href="<?= $base_prefix ?>company/awards.php" class="<?= $current_page == 'awards.php' ? 'active' : '' ?>">Awards</a></li>
                    <!-- <li><a href="company/become-a-customer.php" class="<?= $current_page == 'become-a-customer.php' ? 'active' : '' ?>">Become a Customer</a></li> -->
                </ul>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <img src="<?= $base_prefix ?>img/Company/img_company.jpg" alt="history" style="height: 200px;">
            </div>
        </div>
    </div>
</div>

<!-- Solutions -->
<div class="menu-wrap bottom-border drop-shadow" id="solutions-nav">
    <div class="container menu-container">
        <div class="line line-1-3"></div>
        <div class="row w-100">
            <div class="col-md-4 d-flex align-items-center">
                <h4>EXCEPTIONAL QUALITY AND INNOVATION IN EVERY SOLUTION</h4>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <ul class="nav-links flex-column align-items-start">
                    <li><a href="<?= $base_prefix ?>solutions/inspection.php" class="<?= $current_page == 'inspection.php' ? 'active' : '' ?>">Inspection</a></li>
                    <li><a href="<?= $base_prefix ?>solutions/machine.php" class="<?= $current_page == 'machine.php' ? 'active' : '' ?>">Machines</a></li>
                    <li><a href="<?= $base_prefix ?>solutions/testing.php" class="<?= $current_page == 'testing.php' ? 'active' : '' ?>">Testing</a></li>
                    <li><a href="<?= $base_prefix ?>solutions/R&D.php" class="<?= $current_page == 'R&D.php' ? 'active' : '' ?>">R&D</a></li>
                    <li><a href="<?= $base_prefix ?>solutions/mold&tool.php" class="<?= $current_page == 'mold&tool.php' ? 'active' : '' ?>">Mold & Tool</a></li>
                </ul>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <img src="<?= $base_prefix ?>img/Solution/img_solution.jpg" alt="cnc_turning" style="height: 200px;">
            </div>
        </div>
    </div>
</div>

<!-- Products -->
<div class="menu-wrap bottom-border drop-shadow" id="products-nav">
    <div class="container menu-container">
        <div class="line line-1-3"></div>
        <div class="row w-100">
            <div class="col-md-4 d-flex align-items-center">
                <h4>COMPREHENSIVE PRODUCTS FOR EVERY INDUSTRY NEED</h4>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <ul class="nav-links flex-column align-items-start">
                    <li><a href="<?= $base_prefix ?>products/stamping-parts.php" class="<?= $current_page == 'stamping-parts.php' ? 'active' : '' ?>">Stamping Parts</a></li>
                    <li><a href="<?= $base_prefix ?>products/handles.php" class="<?= $current_page == 'handles.php' ? 'active' : '' ?>">Handles</a></li>
                    <li><a href="<?= $base_prefix ?>products/die-cast.php" class="<?= $current_page == 'die-cast.php' ? 'active' : '' ?>">Die Cast</a></li>
                    <li><a href="<?= $base_prefix ?>products/manifold.php" class="<?= $current_page == 'manifold.php' ? 'active' : '' ?>">Manifold</a></li>
                    <li><a href="<?= $base_prefix ?>products/oem.php" class="<?= $current_page == 'oem.php' ? 'active' : '' ?>">Advertising Fixtures & OEM Products</a></li>
                </ul>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <img src="<?= $base_prefix ?>img/Product/Main/img_product.jpg" alt="product" style="height: 200px;">
            </div>
        </div>
    </div>
</div>

<script>
    const navConfig = [{
            linkId: 'company-link',
            navId: 'company-nav'
        },
        {
            linkId: 'solutions-link',
            navId: 'solutions-nav'
        },
        {
            linkId: 'products-link',
            navId: 'products-nav'
        }
    ];

    const navElements = {};
    const navContainer = document.getElementById('nav');

    let activeNavId = null;
    let switchTimer = null;
    let hideTimer = null;

    const SWITCH_DELAY = 200; // delay before switching to a different dropdown (ms)
    const HIDE_DELAY = 200; // delay before hiding menus when leaving (ms)

    function clearTimers() {
        clearTimeout(switchTimer);
        clearTimeout(hideTimer);
    }

    function setActive(navId) {
        clearTimeout(switchTimer);
        activeNavId = navId;
        Object.keys(navElements).forEach(id => {
            navElements[id].classList.toggle('show', id === navId);
        });
    }

    function startHideTimer() {
        clearTimeout(hideTimer);
        hideTimer = setTimeout(() => {
            activeNavId = null;
            Object.values(navElements).forEach(nav => nav.classList.remove('show'));
        }, HIDE_DELAY);
    }

    function onLinkEnter(navId) {
        clearTimeout(hideTimer);

        if (!activeNavId) {
            // Nothing open — open immediately
            setActive(navId);
            return;
        }

        if (activeNavId === navId) {
            // Already open — keep it
            setActive(navId);
            return;
        }

        // Another menu is open — delay switching to avoid accidental switches
        clearTimeout(switchTimer);
        switchTimer = setTimeout(() => {
            setActive(navId);
        }, SWITCH_DELAY);
    }

    function onLinkLeave() {
        // Give a short window for the user to move into the dropdown panel
        startHideTimer();
    }

    navConfig.forEach(config => {
        const link = document.getElementById(config.linkId);
        const nav = document.getElementById(config.navId);

        if (link && nav) {
            navElements[config.navId] = nav;

            // Use mouseenter/leave which don't bubble (more consistent across browsers)
            link.addEventListener('mouseenter', () => onLinkEnter(config.navId));
            link.addEventListener('mouseleave', onLinkLeave);

            nav.addEventListener('mouseenter', () => {
                clearTimers();
                setActive(config.navId);
            });

            nav.addEventListener('mouseleave', startHideTimer);
        }
    });

    // If the pointer leaves the whole nav area, start hide timer
    navContainer.addEventListener('mouseleave', startHideTimer);

    // Optional: if pointer re-enters nav area, cancel hide
    navContainer.addEventListener('mouseenter', () => clearTimers());
</script>