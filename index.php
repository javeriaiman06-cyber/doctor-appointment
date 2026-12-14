<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>MediCare+ | Telemedicine System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
 #chatbot{
display:none;
position:fixed;
bottom:90px;
right:20px;
width:320px;
background:white;
border-radius:20px;
overflow:hidden;
z-index:99999;
box-shadow:0 0 20px rgba(0,0,0,0.3);
}

#chat-header{
background:linear-gradient(90deg,#06b6d4,#3b82f6);
color:white;
padding:15px;
font-size:20px;
font-weight:bold;
text-align:center;
}

#chat-body{
height:250px;
padding:15px;
overflow-y:auto;
background:#f8fafc;
color:black;
}

#chat-body p{
background:white;
padding:10px;
border-radius:10px;
margin-bottom:10px;
box-shadow:0 0 5px rgba(0,0,0,0.1);
}

#userInput{
width:70%;
padding:12px;
border:none;
outline:none;
font-size:15px;
}

button{
width:30%;
padding:12px;
background:#06b6d4;
color:white;
border:none;
font-weight:bold;
cursor:pointer;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins', sans-serif;
    overflow-x:hidden;
    background:#0f172a;
}

/* NAVBAR */

.navbar{
    padding:20px 60px;
    backdrop-filter:blur(10px);
    background:rgba(255,255,255,0.05);
}

.navbar-brand{
    color:white !important;
    font-size:30px;
    font-weight:700;
}

.nav-link{
    color:white !important;
    margin-left:25px;
    font-size:17px;
    transition:0.3s;
}

.nav-link:hover{
    color:#38bdf8 !important;
}

/* HERO */

.hero{
    min-height:100vh;
   background:
linear-gradient(rgba(15,23,42,0.85), rgba(15,23,42,0.85)),
url('...');
    background-size:cover;
    background-position:center;
    display:flex;
    align-items:center;
    position:relative;
}

.hero::before{
    content:'';
    position:absolute;
    width:500px;
    height:500px;
    pointer-events:none;
    background:#38bdf8;
    border-radius:50%;
    filter:blur(180px);
    top:-100px;
    right:-100px;
    opacity:0.4;
}

.hero-content{
    position:relative;
    z-index:1;
    color:white;
    padding-left:80px;
}

.hero-content h1{
    font-size:70px;
    font-weight:700;
    line-height:90px;
}

.hero-content span{
    color:#38bdf8;
}

.hero-content p{
    margin-top:25px;
    font-size:20px;
    color:#d1d5db;
    width:70%;
}

.hero-btn{
    margin-top:35px;
}

.btn-custom{
    padding:14px 35px;
    border:none;
    border-radius:50px;
    font-size:18px;
    font-weight:500;
    transition:0.4s;
    margin-right:15px;
}

.btn-primary-custom{
    background:#38bdf8;
    color:white;
}

.btn-primary-custom:hover{
    background:white;
    color:#0f172a;
    transform:translateY(-5px);
}

.btn-outline-custom{
    border:2px solid white;
    color:white;
    background:transparent;
}

.btn-outline-custom:hover{
    background:white;
    color:#0f172a;
}

/* GLASS CARD */

.glass-card{
    transform:translateX(70px);
    position:absolute;
    right:100px;
    top:180px;
    width:350px;
    padding:30px;
    border-radius:25px;
    background:rgba(255,255,255,0.1);
    backdrop-filter:blur(12px);
    border:1px solid rgba(255,255,255,0.2);
    color:white;
    box-shadow:0 10px 40px rgba(0,0,0,0.3);
}

.glass-card h3{
    font-weight:600;
    margin-bottom:20px;
}

.glass-card p{
    color:#e2e8f0;
}

/* FEATURES */

.features{
    padding:100px 50px;
    background:#111827;
}

.section-title{
    text-align:center;
    color:white;
    margin-bottom:70px;
}

.section-title h2{
    font-size:45px;
    font-weight:700;
}

.feature-box{
    background:#1e293b;
    padding:40px;
    border-radius:25px;
    text-align:center;
    transition:0.4s;
    color:white;
    height:100%;
}

.feature-box:hover{
    transform:translateY(-12px);
    background:#0f172a;
}

.feature-icon{
    font-size:50px;
    margin-bottom:20px;
}

/* FOOTER */

.footer{
    background:#020617;
    color:#94a3b8;
    text-align:center;
    padding:25px;
}

@media(max-width:991px){

.hero-content{
    padding:40px;
    text-align:center;
}

.hero-content h1{
    font-size:45px;
    line-height:60px;
}

.hero-content p{
    width:100%;
}

.glass-card{
    position:relative;
    right:0;
    top:40px;
    margin:40px auto;
}

}
#chat-icon{
position:fixed;
bottom:20px;
right:20px;
background:#06b6d4;
color:white;
width:60px;
height:60px;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
font-size:30px;
cursor:pointer;
z-index:99999;
pointer-events:auto;
}
</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg">

<div class="container-fluid">

<a class="navbar-brand" href="#">MediCare+</a>

<button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="navbarNav">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link text-white" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link text-white" href="register.php">Register</a>
</li>
<li class="nav-item">
<a class="nav-link text-white" href="doctors.php">Doctors</a>
</li>
<li class="nav-item">
<a class="nav-link text-white" href="login.php">Patient Login</a>
</li>

<li class="nav-item">
<a class="nav-link text-white" href="doctor/login.php">Doctor Login</a>
</li>

<li class="nav-item">
<a class="nav-link text-white" href="admin/login.php">Admin Login</a>
</li>

</ul>
</div>

</div>

</nav>

<!-- HERO -->

<section class="hero">

<div class="container">

<div class="hero-content">

<h1 class="hero-title" style="max-width:900px;">
    Your Smart <span>Telemedicine</span><br>
    Healthcare Solution
</h1>
<p>
Connect with certified doctors, schedule appointments,
and experience modern digital healthcare from anywhere.
</p>

<div class="hero-btn">
<a href="admin/login.php" class="btn btn-custom btn-outline-custom">
Admin Panel
</a>
<a href="register.php" class="btn btn-custom btn-primary-custom">
Get Started
</a>

<a href="login.php" class="btn btn-custom btn-outline-custom">
Login
</a>

</div>

</div>

<div class="glass-card"
style="margin-left:180px;">

<h3>Why Choose Us?</h3>

<p>✔ Online Doctor Consultation</p>
<p>✔ Fast Appointment Booking</p>
<p>✔ Secure Medical Records</p>
<p>✔ 24/7 Healthcare Access</p>

</div>

</div>

</section>

<!-- FEATURES -->

<section class="features">

<div class="container">

<div class="section-title">

<h2>Our Services</h2>

</div>

<div class="row g-4">

<div class="col-md-4">

<div class="feature-box">

<div class="feature-icon">🩺</div>

<h3>Expert Doctors</h3>

<p>Connect with professional specialists instantly.</p>

</div>

</div>

<div class="col-md-4">

<div class="feature-box">

<div class="feature-icon">💻</div>

<h3>Video Consultation</h3>

<p>Meet doctors online from your home securely.</p>

</div>

</div>

<div class="col-md-4">

<div class="feature-box">

<div class="feature-icon">📅</div>

<h3>Easy Booking</h3>

<p>Book appointments quickly with modern scheduling.</p>

</div>

</div>

</div>

</div>

</section>

<!-- FOOTER -->

<div class="footer">

<p>© 2026 MediCare+ | Online Doctor Appointment System</p>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<section style="
background:#111827;
padding:60px 20px;
color:white;
text-align:center;
margin-top:80px;
">

<h2 style="margin-bottom:20px;">
Contact Us
</h2>

<p>
📍 Bahawalpur, Pakistan
</p>

<p>
📞 +92 300 1234567
</p>

<p>
✉ support@medicare.com
</p>

</section>
<footer style="
background:black;
color:white;
text-align:center;
padding:15px;
">

© 2026 MediCare+ | Online Doctor Appointment System

</footer>
<div id="chat-icon" onclick="toggleChat()">
💬
</div>
<!-- CHAT ICON -->

<div id="chat-icon" onclick="toggleChat()">
💬
</div>

<!-- CHATBOT -->

<div id="chatbot" style="display:none;">

<div id="chat-header">
MediCare Bot 🤖
<span onclick="toggleChat()" style="float:right;cursor:pointer;margin-right:10px;">✖</span>
</div>

<div id="chat-body">
<p><b>Bot:</b> Hello! How can I help you?</p>
</div>

<div style="display:flex;">
<input type="text"
id="userInput"
placeholder="Type message...">

<button onclick="sendMessage()">
Send
</button>
</div>

</div>

<script>

function toggleChat() {

    let chatbot = document.getElementById("chatbot");

    if (chatbot.style.display === "block") {
        chatbot.style.display = "none";
    } else {
        chatbot.style.display = "block";
    }

}

function sendMessage() {

    let input = document.getElementById("userInput").value.toLowerCase();
    let chatBody = document.getElementById("chat-body");

    if (input.trim() == "") {
        return;
    }

    chatBody.innerHTML += "<p><b>You:</b> " + input + "</p>";

    let response = "";

    if (input.includes("fever")) {

        response = "Fever may indicate infection. Consult General Physician.";

    }
    else if (input.includes("cough")) {

        response = "Consult Pulmonologist.";

    }
    else if (input.includes("headache") || input.includes("migraine")) {

        response = "For headache issues please consult a Neurologist.";

    }
    else if (input.includes("skin") || input.includes("rash") || input.includes("allergy")) {

        response = "For skin problems please consult a Dermatologist.";

    }
    else if (input.includes("heart") || input.includes("chest pain")) {

        response = "Consult Cardiologist.";

    }
    else if (input.includes("diabetes") || input.includes("sugar")) {

        response = "Consult Endocrinologist.";

    }
    else if (input.includes("stomach") || input.includes("abdominal pain")) {

        response = "Consult Gastroenterologist.";

    }
    else if (input.includes("eye") || input.includes("vision")) {

        response = "Consult Ophthalmologist.";

    }
    else if (input.includes("bone") || input.includes("joint pain")) {

        response = "Consult Orthopedic Specialist.";

    }
    else if (input.includes("doctor") || input.includes("available doctors")) {

        response = "Available doctors: Dr Ahmed (General Physician), Dr Sara (Dermatologist), Dr Ali (Neurologist).";

    }
    else if (input.includes("appointment") || input.includes("book appointment")) {

        response = "Please visit the Doctors page and click Book Appointment.";

    }
    else if (input.includes("emergency")) {

        response = "Medical emergency detected. Please call the nearest hospital immediately.";

    }
    else {

        response = "I can help with fever, cough, headache, skin allergy, heart pain, diabetes, stomach pain, eye problems, bone pain, appointments and doctor recommendations.";

    }

    chatBody.innerHTML += "<p><b>Bot:</b> " + response + "</p>";

    document.getElementById("userInput").value = "";

    chatBody.scrollTop = chatBody.scrollHeight;

}

</script>

</body>
</html>