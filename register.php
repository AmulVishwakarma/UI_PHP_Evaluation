<?php
    include 'db.php';
    if($_SERVER["REQUEST_METHOD"]==="POST"){
        $fullname = $_POST["fullname"];
        $email = $_POST["email"];
        $password = password_hash($_POST["password"],PASSWORD_BCRYPT);
        $phone = $_POST["phone"];
        $dob = $_POST["dob"];
        $address = $_POST["address"];
        $city = $_POST["city"];
        $user_type = $_POST["user_type"];
        $preferred_vehicle = $_POST["preferred_vehicle"];

        $sql = $conn->prepare("insert into user(fullname, email, password, phone, dob, address, city, user_type, preferred_vehicle) values(?,?,?,?,?,?,?,?,?)");
        $sql->bind_param("sssssssss",$fullname,$email,$password,$phone,$dob,$address,$city,$user_type,$preferred_vehicle);
        if($sql->execute()){
            
            header("Location:login.php");
        }else{
             echo "<script>alert('Error occured...')</script>";
        }
    }
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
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
            background: linear-gradient(to left, powderblue, white,powderblue,white);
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
                    class="container col-5 p-4 my-3 bordered rounded shadow "
                >
                    <h3 class="text-center">Register with us</h3>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="" class="form-label">Name</label>
                            <input
                                type="text"
                                class="form-control"
                                name="fullname"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Email</label>
                            <input
                                type="email"
                                class="form-control"
                                name="email"
                                id=""
                                aria-describedby="emailHelpId"
                                placeholder="abc@mail.com"
                            />
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Password</label>
                            <input
                                type="password"
                                class="form-control"
                                name="password"
                                id=""
                                placeholder=""
                            />
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Phone</label>
                            <input
                                type="text"
                                class="form-control"
                                name="phone"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Date of birth</label>
                            <input
                                type="date"
                                class="form-control"
                                name="dob"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Address</label>
                            <textarea class="form-control" name="address" id="" rows="2"></textarea>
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
                            />
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">User Type</label>
                            <select
                                class="form-select form-select-lg"
                                name="user_type"
                                id=""
                            >
                                <option selected>Select one</option>
                                <option value="Individual">Individual</option>
                                <option value="Business">Business</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Preferred vehicle</label>
                            <select
                                class="form-select form-select-lg"
                                name="preferred_vehicle"
                                id=""
                            >
                                <option selected>Select one</option>
                                <option value="Two Wheeler">Two Wheeler</option>
                                <option value="Four Wheeler">Four Wheeler</option>
                                <option value="Commercial">Commercial</option>
                            </select>
                        </div>
                        
                        <button
                            type="submit"
                            class="btn btn-primary"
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
