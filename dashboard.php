<?php
    include 'db.php';
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Dashboard</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
        <style>
            body {
                background: linear-gradient(to left, rgb(168, 210, 150), white, rgb(168, 210, 150), white);
                background-size: 300% 300%;
                animation: bg 10s infinite alternate;
                font-family: Arial;
            }
            @keyframes bg {
                from {
                    background-position: 0% 50%;
                }
                to {
                    background-position: 100% 50%;
                }
            }
        </style>
    </head>

    <body>
        <header>
           <nav
            class="navbar navbar-expand-sm navbar-light"
            style = "background:linear-gradient(to left, rgb(168, 210, 150), white, rgb(168, 210, 150), white);"
           >
            
            <div class="container">
                <img
                src="https://thumbs.dreamstime.com/b/electrical-charging-electrical-charging-station-logo-design-template-ev-charging-station-logo-electric-vehicle-charging-station-350920583.jpg"
                class="img-fluid rounded-circle"
                alt=""
                width= 50px
                height = 50px
            />&nbsp;
            
                <a class="navbar-brand" href="#">EV Charging Managment System</a>                
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li>
                            <h5 class="navbar-text me-3">Hello, <?= $_SESSION['fullname'] ?></h5>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="insert.php">Add charging station</a>
                        </li>
                        
                    </ul>
                    <form class="d-flex my-2 my-lg-0">
                         <a href="pdf.php" class="btn btn-outline-success">Generate pdf</a> &nbsp;
                        <a href="csv.php" class="btn btn-outline-success">Generate CSV</a> &nbsp;
                        <a href="logout.php" class="btn btn-outline-success">Logout</a>
                    </form>
                </div>
            </div>
           </nav>           
        </header>
        <main>
            <div id="carouselId" class="carousel slide m-4" data-bs-ride="carousel" >
                <ol class="carousel-indicators">
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="0"
                        class="active"
                        aria-current="true"
                        aria-label="First slide"
                    ></li>
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="1"
                        aria-label="Second slide"
                    ></li>
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="2"
                        aria-label="Third slide"
                    ></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active">
                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ7nZ3oL7CNfMfzHFEiSOMhDHgLdsAQXoKPJ2YEy6rHMw&s=10"
                            class="w-100 d-block"
                            alt="First slide"
                            width = 100%
                            height = 600px
                        />
                    </div>
                    <div class="carousel-item">
                        <img
                            src="https://electreefi.com/wp-content/uploads/2024/09/How-to-Set-Up-Public-EV-Charging-Stations-in-India-Costs-Requirements-and-Benefits.jpg"
                            class="w-100 d-block"
                            alt="Second slide"
                            width = 100%
                            height = 600px

                        />
                    </div>
                    <div class="carousel-item">
                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRkJ3bLDHB6kiRq_AdsZZWNLty7YQCftLmPw8ojMKTbGrVOsrg89bp4b3k&s=10"
                            class="w-100 d-block"
                            alt="Third slide"
                            width = 100%
                            height = 600px

                        />
                    </div>
                </div>
                <button
                    class="carousel-control-prev"
                    type="button"
                    data-bs-target="#carouselId"
                    data-bs-slide="prev"
                >
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button
                    class="carousel-control-next"
                    type="button"
                    data-bs-target="#carouselId"
                    data-bs-slide="next"
                >
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            <br><br>
            <h4 class="text-center p-4" style="font-size:50px;">Station details</h4>
        <div class="container">
            <div class="table-responsive">
                <table class="table table-success">
                    <thead>
                        <tr>
                            <th scope="col">Station name</th>
                            <th scope="col">Station location</th>
                            <th scope="col">City</th>
                            <th scope="col">Connector type</th>
                            <th scope="col">Charging power (KW)</th>
                            <th scope="col">Station status</th>
                            <th scope="col">Technician name</th>
                            <th scope="col">Technician email</th>
                            <th scope="col">Last Inspection date</th>
                            <th scope="col">Action</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $result = $conn->query('select*from charging_stations');
                        while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?= $row['station_name'] ?></td>
                                <td><?= $row['station_location'] ?></td>
                                <td><?= $row['city'] ?></td>
                                <td><?= $row['connector_type'] ?></td>
                                <td><?= $row['charging_power'] ?></td>
                                <td><?= $row['station_status'] ?></td>
                                <td><?= $row['technician_name'] ?></td>
                                <td><?= $row['technician_email'] ?></td>
                                <td><?= $row['Last_inspection_date'] ?></td>
                                <td><a href="edit.php?id=<?= $row['id'] ?>">Edit</a></td>
                                <td><a href="delete.php?id=<?= $row['id'] ?>"
                                        onclick="return confirm('Are you sure you want to delete?')">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>    
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
