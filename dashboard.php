<?php require('config/db.php') ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
    <title>Dashboard</title>
</head>
<body>

<main>
    <div class="container my-3">
        <div class="row">
            <div class="aside col-lg-3 col-md-3 col-sm-6 col-12 bg-light py-3">
                <div class="link">
                    <a href="dashboard.php" class="text-decoration-none"><h1>Dashboard</h1></a>
                </div>
                <div class="links">
                    <a href="users/index.php" class="text-decoration-none d-block fs-4">Users</a>
                    <a href="dashboard.php" class="text-decoration-none d-block fs-4">Tasks</a>
                </div>
            </div>
            <div class="content col-lg-9 col-md-9 col-sm-6 col-12">
                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="#">Navbar</a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                <li class="nav-item">
                                    <a class="nav-link active" aria-current="page" href="#">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Link</a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Dropdown
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item" href="#">Action</a></li>
                                        <li><a class="dropdown-item" href="#">Another action</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
                                </li>
                            </ul>
                            <form class="d-flex">
                                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                                <button class="btn btn-outline-success" type="submit">Search</button>
                            </form>
                        </div>
                    </div>
                </nav>

                <div class="card py-3 my-3">
                    <div class="card-body">
                       <div class="row">
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                            <div class="card" >
                              <div class="card-body">
                                <h5 class="card-title">All Users</h5>
                                <a href="users/index.php" class="btn btn-primary btn-sm">View all</a>
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                            <div class="card" >
                              <div class="card-body">
                                <h5 class="card-title">All Tasks</h5>
                                <a href="#" class="btn btn-primary btn-sm">View Tasks</a>
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                            <div class="card" >
                              <div class="card-body">
                                <h5 class="card-title">All Roles</h5>
                                <a href="#" class="btn btn-primary btn-sm">View Roles</a>
                              </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                            <div class="card" >
                              <div class="card-body">
                                <h5 class="card-title">Others</h5>
                                <a href="#" class="btn btn-primary btn-sm">Go somewhere</a>
                              </div>
                            </div>
                        </div>
                       </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>
</body>
</html>