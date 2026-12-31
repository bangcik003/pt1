
<body>
    <div class="container-fluid p-0 min-vh-100">
        <div class="row g-0 min-vh-100">

            <div id="mySidebar" class="col-auto bg-dark text-white offcanvas-lg offcanvas-start d-print-none">
                <div class="p-4">
                    <a href="#" class="navbar-brand">
                        <div class="row">
                            <h5 class="">Bun Chick's</h5>
                        </div>
                    </a>
                    <hr>
                    <ul class="mynav nav nav-pills flex-column">
                        <li class="nav-item mb-3 mt-2">
                            <a href="<?= BASE_URL ?>" class="text-decoration-none text-white">
                                <i class="bi bi-house-fill me-2"></i>
                                Home
                            </a>
                        </li>
                        <li class="nav-item mb-3">
                            <a href="" class="text-decoration-none text-white">
                                <i class="bi bi-bar-chart-line-fill me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <!-- Add more menus -->
                        <li class="nav-item mb-3">
                            <a href="<?= BASE_URL ?>productcontroller" class="text-decoration-none text-white">
                                <i class="bi bi-bag-fill me-2"></i>
                                Products
                            </a>
                        </li>
                        <li class="nav-item mb-3">
                            <a href="<?= BASE_URL ?>customercontroller" class="text-decoration-none text-white">
                                <i class="bi bi-people-fill me-2"></i>
                                Customers
                            </a>
                        </li>
                        <li class="nav-item mb-3">
                            <a href="<?= BASE_URL ?>staffcontroller" class="text-decoration-none text-white">
                                <i class="bi bi-person-vcard-fill me-2"></i>
                                Staffs
                            </a>
                        </li>
                        <li class="nav-item mb-3">
                            <a href="<?= BASE_URL ?>ordercontroller" class="text-decoration-none text-white">
                                <i class="bi bi-cart-check-fill me-2"></i>
                                Orders
                            </a>
                        </li>
                    </ul>
                    <hr>
                    <div class="dropdown">
                        <a href="#" class="text-decoration-none text-white dropdown-toggle d-inline-block align-middle" data-bs-toggle="dropdown">

                            <div class="rounded-circle bg-secondary text-center d-inline-flex align-items-center justify-content-center p-2 lh-1 align-middle">
                                <i class="bi bi-person-fill text-white fs-4"></i>
                            </div>

                            <div class="d-inline-block align-middle ms-2 text-start">
                                <h6 class="mb-0 text-nowrap">User</h6>
                                <small class="text-white-50 text-nowrap d-block">user@email.com</small>
                            </div>

                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="">Logout</a></li>
                        </ul>
                    </div>

                </div>
            </div>
