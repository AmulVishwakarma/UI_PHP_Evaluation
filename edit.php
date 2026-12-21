<?php
include "db.php";

if(isset($_GET["id"])){
    $id=$_GET["id"];

    $sql=$conn->prepare("select * from charging_stations where id=?");
    $sql->bind_param("i",$id);
    $sql->execute();
    $charging_stations=$sql->get_result()->fetch_assoc();
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $station_name = $_POST['station_name'];
    $station_location = $_POST['station_location'];
    $city = $_POST['city'];
    $connector_type = $_POST['connector_type'];
    $charging_power = $_POST['charging_power'];
    $station_status = $_POST['station_status'];
    $technician_name = $_POST['technician_name'];
    $technician_email = $_POST['technician_email'];
    $Last_inspection_date = $_POST['Last_inspection_date'];
    $sql = $conn->prepare("update menu set station_name=?, station_location=?, city=?, connector_type=?, charging_power=?, station_status=?, technician_name=?,technician_email=?,Last_inspection_date=?  where id=?");
    $sql->bind_param("sssssssss",$station_name,$station_location,$city,$connector_type,$charging_power,$station_status,$technician_name,$technician_email,$Last_inspection_date);
    if($sql->execute()){
        header("Location:dashboard.php");
    }
}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Edit details</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
        <style>
        body {
             background: linear-gradient(to left, powderblue,white,powderblue,white);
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
            <!-- place navbar here -->
        </header>
        <main>
            
                    <div
                class="container col-5 my-4 border rounded shadow py-3"
            >
            <center><h3 class="text-center">Edit Station details</h3></center>
                <form method="POST">
                    <div class="mb-3">
                        <label for="" class="form-label">Station name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="station_name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $charging_stations["station_name"] ?>"
                        />
                    
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Station location</label>
                        <input
                            type="text"
                            class="form-control"
                            name="station_location"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                              value="<?= $charging_stations["station_location"] ?>"
                        />
                       
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">City</label>
                        <input
                            type="text"
                            class="form-control"
                            name="city"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                              value="<?= $charging_stations["city"] ?>"
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Connector type</label>
                        <input
                            type="text"
                            class="form-control"
                            name="connector_type"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $charging_stations["connector_type"] ?>"
                        />
                      
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Charging power</label>
                        <input
                            type="text"
                            class="form-control"
                            name="charging_power"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $charging_stations["charging_power"] ?>"
                        />
                       
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Station status </label>
                        <input
                            type="text"
                            class="form-control"
                            name="station_status"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $charging_stations["station_status"] ?>"
                        />
                       
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Technician name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="technician_name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $charging_stations["technician_name"] ?>"
                        />
                       
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Technician Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="technician_email"
                            id=""
                            aria-describedby="emailHelpId"
                            placeholder="abc@mail.com"
                            value="<?= $charging_stations["technician_email"] ?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Last inspection date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="Last_inspection_date"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $charging_stations["Last_ispection_date"] ?>"
                        />
                    </div> 
                    <button
                        type="submit"
                        class="btn btn-success"
                    >
                        Submit
                    </button>
                    
                </form>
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