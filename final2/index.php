<?php
session_start();
include("db.php"); // Added DB connection

// Logout Logic
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Login Logic (Now using DB)
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Query your users table
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    if (mysqli_num_rows($result) == 1) {
        $_SESSION['user'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid Credentials!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>ABC Hospital Management System</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">

    <script>
        // Programmer-Defined Function (Unit 4 - Syllabus)
        function navigate(pageId) {
            // DOM Manipulation - style.display (Unit 3 - Syllabus)
            document.getElementById("dashboard").style.display = "none";
            document.getElementById("profile").style.display = "none";
            document.getElementById("problem").style.display = "none";
            document.getElementById("doctors").style.display = "none";
            document.getElementById("success").style.display = "none";
            document.getElementById("schedule").style.display = "none";
            
            var target = document.getElementById(pageId);
            if(target) target.style.display = "block";
        }

        // Window Object - window.onload (Unit 3 - Syllabus)
        window.onload = function() {
            <?php if(isset($_SESSION['user'])): ?>
                navigate("dashboard");
            <?php endif; ?>
        }

        function startProcess() {
            document.getElementById("demo").innerHTML = "Redirecting to profile...";
            setTimeout(function() {
                navigate("profile");
            }, 1500);
        }

        // Profile Validation - Programmer-Defined Function (Unit 4 - Syllabus)
        function validateProfile() {
            var phone = document.getElementById("phone").value;
            var age = document.getElementById("age").value;

            if (phone.length != 10 || isNaN(phone)) {
                alert("Enter valid 10-digit phone number");
                return false;
            }

            if (age < 1) {
                alert("Enter valid age");
                return false;
            }
            else {
                console.log("Valid age");
            }
            navigate("problem");
            return false;
        }

        // Switch Case (Unit 3 - Syllabus)
        function suggestDoctor() {
            var problem = document.getElementById("problemSelect").value;
            var doctor = "";

            switch(problem) {
                case "neuro": doctor = "Neurologist"; break;
                case "gynac": doctor = "Gynaecologist"; break;
                case "cardio": doctor = "Cardiologist"; break;
                case "skin": doctor = "Dermatologist"; break;
                case "general": doctor = "General Physician"; break;
                default: doctor = "Please select a problem";
            }
            document.getElementById("result").innerHTML = "Suggested Doctor: <b>" + doctor + "</b>";
        }

        function goToDoctors() {
            var problem = document.getElementById("problemSelect").value;
            if (problem == "") {
                alert("Please select a problem");
                return false;
            }
            localStorage.setItem("problem", problem);
            loadDoctors();
            navigate("doctors");
            return false;
        }

        // Arrays (Unit 4 - Syllabus) - Kept exactly as provided
        var doctors = [
            {name:"Dr Daljeet Kaur", type:"cardio", link:"https://aighospitals.com/doctor/dr-daljeet-kaur-saggu", img:"doc1.png"},
            {name:"Dr Bhishma Chowdary", type:"cardio", link:"https://aighospitals.com/doctor/dr-bhishma-chowdary-donepudi", img:"doc2.png"},

            {name:"Dr Krishna Chaitanya", type:"neuro", link:"https://aighospitals.com/doctor/dr-venkata-krishna-chaitanya-koduri", img:"doc3.png"},
            {name:"Dr Sritheja Reddy", type:"neuro", link:"https://aighospitals.com/doctor/dr-sritheja-reddy", img:"doc4.png"},

            {name:"Dr Shraddha", type:"gynac", link:"https://aighospitals.com/doctor/dr-shraddha-ramchandani", img:"doc5.png"},
            {name:"Dr Bhargavi", type:"gynac", link:"https://aighospitals.com/doctor/dr-m-bhargavi-chowdary", img:"doc6.png"},

            {name:"Dr Ashwani", type:"skin", link:"https://aighospitals.com/doctor/dr-p-ashwani", img:"doc7.png"},
            {name:"Dr Swetha", type:"skin", link:"https://aighospitals.com/doctor/dr-swetha-donakonda", img:"doc8.png"},

            {name:"Dr Chaithra", type:"general", link:"https://aighospitals.com/doctor/dr-chaithra-reddy-gurram", img:"doc9.png"},
            {name:"Dr Kiran Kumar", type:"general", link:"https://aighospitals.com/doctor/dr-kiran-kumar-jakku", img:"doc10.png"},
        ];

        function loadDoctors() {
            var problem = localStorage.getItem("problem");
            var output = "";
            for (var i = 0; i < doctors.length; i++) {
                 if (doctors[i].type == problem) {
                    output += "<div class='card'>";
                    output += "<h3>" + doctors[i].name + "</h3>";
                    output += "<a href='" + doctors[i].link + "' target='_blank'>";
                    output += "<img src='images/" + doctors[i].img + "' width='100'>";
                    output += "</a>";
                    output += "<br><input type='radio' name='doctor' value='" + doctors[i].name + "'> Select";
                    output += "</div>";
                }
            }
            document.getElementById("doctorList").innerHTML = output;
        }

        function goNext() {
            var selectedDoctor = "";
            var radios = document.getElementsByName("doctor");
            for (var i = 0; i < radios.length; i++) {
                if (radios[i].checked) selectedDoctor = radios[i].value;
            }
            if (selectedDoctor == "") {
                alert("Please select a doctor");
                return;
            }
            localStorage.setItem("selectedDoctor", selectedDoctor);
            loadSchedule();
            navigate("schedule");
        }

        function loadSchedule() {
            var doctor = localStorage.getItem("selectedDoctor");
            document.getElementById("doctorName").innerHTML = "Doctor: " + doctor;
            // Original logic for schedule table
            var table = "";

                // ✅ Doctor-wise schedule
                if (doctor == "Dr Daljeet Kaur") {
    table += "<tr><td><input type='radio' name='day' value='Monday'></td><td>Monday</td><td>9 AM - 12 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Tuesday'></td><td>Tuesday</td><td>10 AM - 1 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Wednesday'></td><td>Wednesday</td><td>2 PM - 5 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Thursday'></td><td>Thursday</td><td>9 AM - 11 AM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Friday'></td><td>Friday</td><td>11 AM - 2 PM</td></tr>";
}

else if (doctor == "Dr Bhishma Chowdary") {
    table += "<tr><td><input type='radio' name='day' value='Monday'></td><td>Monday</td><td>10 AM - 1 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Tuesday'></td><td>Tuesday</td><td>2 PM - 6 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Wednesday'></td><td>Wednesday</td><td>9 AM - 12 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Thursday'></td><td>Thursday</td><td>3 PM - 7 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Saturday'></td><td>Saturday</td><td>9 AM - 1 PM</td></tr>";
}

else if (doctor == "Dr Krishna Chaitanya") {
    table += "<tr><td><input type='radio' name='day' value='Monday'></td><td>Monday</td><td>11 AM - 2 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Tuesday'></td><td>Tuesday</td><td>9 AM - 12 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Wednesday'></td><td>Wednesday</td><td>3 PM - 6 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Friday'></td><td>Friday</td><td>10 AM - 2 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Saturday'></td><td>Saturday</td><td>1 PM - 4 PM</td></tr>";
}

else if (doctor == "Dr Sritheja Reddy") {
    table += "<tr><td><input type='radio' name='day' value='Monday'></td><td>Monday</td><td>9 AM - 11 AM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Tuesday'></td><td>Tuesday</td><td>1 PM - 4 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Thursday'></td><td>Thursday</td><td>10 AM - 1 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Friday'></td><td>Friday</td><td>3 PM - 6 PM</td></tr>";
}

else if (doctor == "Dr Shraddha") {
    table += "<tr><td><input type='radio' name='day' value='Monday'></td><td>Monday</td><td>10 AM - 1 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Wednesday'></td><td>Wednesday</td><td>2 PM - 5 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Friday'></td><td>Friday</td><td>9 AM - 12 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Saturday'></td><td>Saturday</td><td>11 AM - 2 PM</td></tr>";
}

else if (doctor == "Dr Bhargavi") {
    table += "<tr><td><input type='radio' name='day' value='Tuesday'></td><td>Tuesday</td><td>9 AM - 12 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Wednesday'></td><td>Wednesday</td><td>1 PM - 4 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Thursday'></td><td>Thursday</td><td>10 AM - 2 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Friday'></td><td>Friday</td><td>3 PM - 6 PM</td></tr>";
}

else if (doctor == "Dr Ashwani") {
    table += "<tr><td><input type='radio' name='day' value='Monday'></td><td>Monday</td><td>9 AM - 12 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Tuesday'></td><td>Tuesday</td><td>10 AM - 1 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Thursday'></td><td>Thursday</td><td>2 PM - 5 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Saturday'></td><td>Saturday</td><td>9 AM - 12 PM</td></tr>";
}

else if (doctor == "Dr Swetha") {
    table += "<tr><td><input type='radio' name='day' value='Tuesday'></td><td>Tuesday</td><td>11 AM - 2 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Wednesday'></td><td>Wednesday</td><td>9 AM - 12 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Friday'></td><td>Friday</td><td>2 PM - 6 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Saturday'></td><td>Saturday</td><td>10 AM - 1 PM</td></tr>";
}

else if (doctor == "Dr Chaithra") {
    table += "<tr><td><input type='radio' name='day' value='Monday'></td><td>Monday</td><td>9 AM - 1 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Wednesday'></td><td>Wednesday</td><td>2 PM - 5 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Friday'></td><td>Friday</td><td>10 AM - 2 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Saturday'></td><td>Saturday</td><td>9 AM - 12 PM</td></tr>";
}

else if (doctor == "Dr Kiran Kumar") {
    table += "<tr><td><input type='radio' name='day' value='Tuesday'></td><td>Tuesday</td><td>9 AM - 12 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Thursday'></td><td>Thursday</td><td>1 PM - 4 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Friday'></td><td>Friday</td><td>10 AM - 1 PM</td></tr>";
    table += "<tr><td><input type='radio' name='day' value='Saturday'></td><td>Saturday</td><td>2 PM - 5 PM</td></tr>";
}

            document.getElementById("scheduleBody").innerHTML = table;
        }

        function confirmAppointment() {
            var day = "";
            var radios = document.getElementsByName("day");
            for (var i = 0; i < radios.length; i++) {
                if (radios[i].checked) day = radios[i].value;
            }
var date = document.getElementById("date").value;
            if (day == "" || document.getElementById("date").value == "") {
                alert("Please select day and date");
                return;
            }
            alert("Appointment Confirmed on " + day);
            navigate("success");
        }
    </script>
</head>
<body>

<?php if (!isset($_SESSION['user'])): ?>
    <div class="container" style="max-width:400px; margin: 100px auto;">
        <h2>Login</h2>
        <?php if($error) echo "<p style='color:red'>$error</p>"; ?>
        <form method="POST">
            Username: <input type="text" id="username" name="username" required><br><br>
            Password: <input type="password" id="password" name="password" required><br><br>
            <button type="submit" name="login">Login</button>
        </form>
        <br>
        <p>New user? <a href="register.php">Create an account</a></p>
    </div>

<?php else: ?>

    <div id="dashboard">
        <div class="navbar">
            <h2>ABC Hospital Dashboard</h2>
            <a href="?action=logout" style="float:right; color:white; text-decoration:none;">Logout</a>
        </div><br><br>
        <center>
            <button onclick="navigate('profile')">Profile</button>
            <button onclick="navigate('problem')">Select Problem</button>
        </center>
        <div class="container">
<img src="hospital.png" class="center-img" width="550">
            <h3>Welcome to ABC Hospital Management System</h3>
            <p id="demo">Click below to start your registration process.</p>
            <button onclick="startProcess()">Start Registration</button>
        </div>
    </div>

    <div id="profile" style="display:none;">
        <div class="navbar"><h2>ABC Hospital Dashboard</h2></div><br>
        <div class="container">
            <h2>Patient Profile</h2>
            <table align="center">
                <tr><td>Name:</td><td><input type="text" id="name" required></td></tr>
                <tr><td>Phone Number:</td><td><input type="text" id="phone" required></td></tr>
 <tr><td>Email:</td>
            <td><input type="email" id="email" required></td></tr>
                <tr><td>Age:</td><td><input type="number" id="age" required></td>
<tr><td>Gender:</td>
            <td>
                <input type="radio" name="gender" value="Male"> Male
                <input type="radio" name="gender" value="Female"> Female
                <input type="radio" name="gender" value="Other"> Other
            </td></tr>

            <tr><td>Weight:</td>
            <td><input type="number" id="weight" required></td></tr>

            <tr><td><br><br>Common Issues:</td>
            <td><br><br>
                <select id="issues">
                    <option value="">Select</option>
                    <option>BP</option>
                    <option>Sugar</option>
                    <option>Heart Problem</option>
                    <option>Skin Issue</option>
                </select>
            </td></tr>

            </table>
            <br><button onclick="validateProfile()">Save & Continue</button>
        </div>
    </div>

    <div id="problem" style="display:none;">
        <div class="navbar"><h2>ABC Hospital Dashboard</h2></div><br>
        <div class="container">
            <h2>Select Your Health Problem</h2>
             <table align="center">
            <tr>
            <td>Select Problem:</td>
            <td>
            <select id="problemSelect">
                <option value="">Select</option>
                <option value="neuro">Headache / Brain Issues</option>
                <option value="gynac">Women Health (Gynac)</option>
                <option value="cardio">Heart Problem</option>
                <option value="skin">Skin Issue</option>
                <option value="general">Fever / General</option>
            </select>
            </td>
            </tr>

            <tr>
            <td><br>Severity:</td>
            <td><br>
                <input type="radio" name="severity" value="low"> Low
                <input type="radio" name="severity" value="medium"> Medium
                <input type="radio" name="severity" value="high"> High
            </td>
            </tr>
            </table>

            <br><br>
            <p id="result"></p>

            <button onclick="suggestDoctor()">Suggest Doctor</button>
            <br><br>
            <button onclick="goToDoctors()">Continue</button>

        </div>
    </div>

    <div id="doctors" style="display:none;">
        <div class="navbar"><h2>ABC Hospital Dashboard</h2></div><br>
        <div class="container">
            <h2>Select Doctor</h2>
            <div id="doctorList"></div><br>
            <button onclick="goNext()">Continue</button>
        </div>
    </div>

    <div id="schedule" style="display:none;">
        <div class="navbar"><h2>ABC Hospital Dashboard</h2></div><br>
        <div class="container">
            <h2>Doctor Schedule</h2>
            <p id="doctorName"></p>

        <table border="1" align="center">
            <tr>
                <th>Select</th>
                <th>Day</th>
                <th>Timings</th>
            </tr>
            <tbody id="scheduleBody"></tbody>
        </table>

        <br>
        Select Date: <input type="text" id="date">
        <br><br>
        <button onclick="confirmAppointment()">Confirm Appointment</button>

        </div>
    </div>

    <div id="success" style="display:none;">
        <div class="navbar"><h2>ABC Hospital Dashboard</h2></div><br>
        <div class="container">
            <h2>Appointment Booked Successfully !</h2>
<p>Thank you! Your appointment has been registered.</p>
            <button onclick="navigate('dashboard')">Go Back to Home</button>
        </div>
    </div>

<?php endif; ?>

</body>
</html>