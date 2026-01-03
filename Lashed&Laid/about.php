<?php
include "db.php";

/* Fetch services */
$services = $conn->query("SELECT * FROM services ORDER BY id ASC");

/* Fetch testimonials */
$testimonials = $conn->query("SELECT * FROM testimonials ORDER BY id DESC");

/* Fetch lash services (admin-added) */
$lashes = $conn->query("SELECT name FROM services WHERE name LIKE '%lash%' ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lashed & Laid by Yolanda</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Allura&display=swap">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#fefefe;color:#333}
/* HEADER */
header{display:flex;justify-content:space-between;align-items:center;background:#f3c6d3;padding:20px 40px;position:sticky;top:0;z-index:999}
.logo{font-family:'Allura',cursive;font-size:30px}
nav a{text-decoration:none;color:#000;margin-left:15px;font-size:18px}
nav a:hover{color:#c9a24d}
/* HOME */
.home{background:#363231;color:#c9a24d;text-align:center;padding:60px 20px}
.home img{width:250px;border-radius:12px;margin-top:20px}
.home h1{font-family:'Allura'}
/* ABOUT */
.about{padding:50px 20px;text-align:center;background:#f1f0ec}
.about h2{font-family:'Allura',cursive;font-size:35px;color:#f3c6d3;margin-bottom:20px}
.about p{max-width:800px;margin:auto;line-height:1.6}
/* SECTIONS */
section h2{font-family:'Allura',cursive;font-size:35px;text-align:center;color:#f3c6d3;margin:40px 0 20px}
/* SERVICES */
.services-container,.testimonials-container{display:flex;flex-wrap:wrap;justify-content:center;gap:20px;padding:20px}
.service-card,.testimonial-card{background:#fff;border-radius:12px;box-shadow:0 4px 10px rgba(0,0,0,.1);padding:20px;text-align:center;width:260px}
.service-card img,.service-card video{width:120px;height:120px;border-radius:10px;object-fit:cover}
.service-card button{background:#e00db3;color:wheat;border:none;padding:8px 15px;border-radius:5px;margin-top:10px;cursor:pointer}
.service-card button:hover{background:#c9a24d}
/* TESTIMONIALS */
.testimonial-card img,.testimonial-card video{width:100px;height:100px;border-radius:50%;object-fit:cover}
.testimonial-card strong{display:block;margin-bottom:5px;font-size:18px}
/* CONTACT */
.contact{background:#363231;padding:50px 20px;text-align:center;color:#fff}
.contact h2{font-family:'Allura',cursive;font-size:35px;margin-bottom:30px;color:#f3c6d3}
.contact form{background:#fff;color:#333;max-width:500px;margin:auto;padding:30px;border-radius:12px}
.contact input,.contact textarea{width:100%;padding:10px;margin-bottom:12px;border-radius:6px;border:1px solid #ccc}
.contact button{background:#e00db3;color:wheat;border:none;padding:10px;border-radius:6px;cursor:pointer}
.contact button:hover{background:#c9a24d}
/* MODAL */
.modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);justify-content:center;align-items:flex-start;padding:40px;z-index:1000}
.modal-box{background:#fff;max-width:420px;width:100%;padding:25px;border-radius:12px;position:relative}
.close{position:absolute;top:10px;right:15px;font-size:24px;cursor:pointer}
.modal-box input,.modal-box select{width:100%;padding:8px;margin-top:6px}
.modal-box button{background:#e00db3;color:wheat;border:none;padding:10px;margin-top:12px;width:100%;cursor:pointer}
.modal-box button:hover{background:#c9a24d}
/* FOOTER */
footer{text-align:center;background-color:#f3c6d3;padding:30px;margin-top:40px;}
footer h3{font-family:'Allura',cursive;margin-bottom:15px}
footer .links img{width:40px;height:40px;border-radius:50%;margin:0 5px}
/* RESPONSIVE */
@media(max-width:768px){.services-container,.testimonials-container{flex-direction:column;align-items:center}.home h1{font-size:30px}.home h6{font-size:16px}}
</style>
</head>
<body>

<!-- HEADER -->
<header>
    <div class="logo">Lashed & Laid by Yolanda</div>
    <nav>
        <a href="#Home">Home</a>
        <a href="#about">About</a>
        <a href="#Services">Services</a>
        <a href="#Feedback">Client's Love</a>
        <a href="#contact">Contact</a>
        <a href="login.html">Admin</a>
    </nav>
</header>

<!-- HOME -->
<section id="Home" class="home">
    <h1>Where beauty is perfectly lashed & laid</h1>
    <h6>Precision • Beauty • Confidence</h6>
    <img src="images/yolanda.jpeg" alt="Yolanda">
</section>

<!-- ABOUT -->
<section id="about" class="about">
    <h2>About Us</h2>
    <p>Lashed and Laid by Yolanda is a beauty brand specializing in wig installations and lash services. Founded with a passion for enhancing confidence, we focus on precision, quality, and personalized beauty.</p>
</section>

<!-- SERVICES -->
<section id="Services">
<h2>Our Services</h2>
<div class="services-container">
<?php while($s = $services->fetch_assoc()):
    $ext = strtolower(pathinfo($s['image'], PATHINFO_EXTENSION));
?>
<div class="service-card">
<?php if(in_array($ext,['mp4','webm','ogg'])): ?>
<video autoplay muted loop playsinline>
    <source src="uploads/<?= htmlspecialchars($s['image']) ?>" type="video/<?= $ext ?>">
</video>
<?php else: ?>
<img src="uploads/<?= htmlspecialchars($s['image']) ?>" alt="<?= htmlspecialchars($s['name']) ?>">
<?php endif; ?>
<h3><?= htmlspecialchars($s['name']) ?></h3>
<p><?= htmlspecialchars($s['description']) ?></p>
<p><strong>R<?= number_format($s['price'],2) ?></strong></p>
<button onclick="openBooking('<?= htmlspecialchars(addslashes($s['name'])) ?>',<?= $s['price'] ?>)">Book</button>
</div>
<?php endwhile; ?>
</div>
</section>

<!-- TESTIMONIALS -->
<section id="Feedback">
<h2>Client's Love</h2>
<div class="testimonials-container">
<?php while($t = $testimonials->fetch_assoc()):
    $ext = strtolower(pathinfo($t['image'], PATHINFO_EXTENSION));
?>
<div class="testimonial-card">
<?php if(in_array($ext,['mp4','webm','ogg'])): ?>
<video autoplay muted loop playsinline>
    <source src="uploads/<?= htmlspecialchars($t['image']) ?>" type="video/<?= $ext ?>">
</video>
<?php else: ?>
<img src="uploads/<?= htmlspecialchars($t['image']) ?>" alt="<?= htmlspecialchars($t['client_name']) ?>">
<?php endif; ?>
<strong><?= htmlspecialchars($t['client_name']) ?></strong>
<p><?= htmlspecialchars($t['message']) ?></p>
</div>
<?php endwhile; ?>
</div>
</section>

<!-- CONTACT -->
<section id="contact" class="contact">
<h2>Contact Us</h2>
<form action="contact.php" method="post">
<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="tel" name="phone" placeholder="Phone">
<textarea name="message" placeholder="Message" required></textarea>
<button type="submit">Send</button>
</form>
</section>

<!-- BOOKING MODAL -->
<div class="modal" id="bookingModal">
<div class="modal-box">
<span class="close" onclick="closeBooking()">&times;</span>
<h2 id="serviceName"></h2>
<p>Price: R<span id="servicePrice"></span></p>

<form action="payment.php" method="post" onsubmit="updateHiddenFields()">
<input type="hidden" name="service" id="payService">
<input type="hidden" name="amount" id="payAmount">
<input type="hidden" name="lashes" id="payLashes">
<input type="hidden" name="date" id="payDate">
<input type="hidden" name="time" id="payTime">

<input type="text" name="name" placeholder="Name" required>
<input type="tel" name="phone" placeholder="Phone">
<input type="email" name="email" placeholder="Email" required>

<label>Lashes?</label>
<input type="radio" name="lashes_choice" value="yes" onclick="toggleLashes(true)"> Yes
<input type="radio" name="lashes_choice" value="no" checked onclick="toggleLashes(false)"> No

<div id="lashOptions" style="display:none;margin-top:10px">
<select id="lashService">
<option value="">Select Lash Type</option>
<?php while($l=$lashes->fetch_assoc()): ?>
<option value="<?= htmlspecialchars($l['name']) ?>"><?= htmlspecialchars($l['name']) ?></option>
<?php endwhile; ?>
</select>
</div>

<input type="date" id="dateInput" required style="margin-top:10px">
<input type="time" id="timeInput" required style="margin-top:10px">

<button type="submit">Proceed to Payment</button>
</form>
</div>
</div>

<!-- FOOTER -->
<footer>
<h3>Lashed & Laid by Yolanda</h3>
<div class="links">
    <a href="https://wa.me/27659519872"><img src="images/whatsapp.jfif" alt="Whatsapp"></a>
    <a href="https://share.google/cZuljYwj1RWxf7XfE"><img src="images/location.jfif" alt="Location"></a>
    <a href="https://www.instagram.com/ms_joyisa?igsh=NDRzNXNudWEwMjY4&utm_source=qr"><img src="images/instagram.jfif" alt="Instagram"></a>
    <a href="https://www.tiktok.com/@yolandaaa.j?_r=1&_t=ZS-92YM4q0pjE7"><img src="images/tiktok.jfif" alt="TikTok"></a>
</div>
&copy; Yolanda Joyisa 2025
</footer>

<script>
let service='', price=0;
const bookingModal = document.getElementById('bookingModal');
const serviceName = document.getElementById('serviceName');
const servicePrice = document.getElementById('servicePrice');
const payService = document.getElementById('payService');
const payAmount = document.getElementById('payAmount');
const payLashes = document.getElementById('payLashes');
const payDate = document.getElementById('payDate');
const payTime = document.getElementById('payTime');
const dateInput = document.getElementById('dateInput');
const timeInput = document.getElementById('timeInput');
const lashOptions = document.getElementById('lashOptions');
const lashService = document.getElementById('lashService');

function openBooking(s,p){
    service=s;
    price=p;
    bookingModal.style.display='flex';
    serviceName.innerText=s;
    servicePrice.innerText=p.toFixed(2);
    payService.value = s;
    payAmount.value = p.toFixed(2);
}
function closeBooking(){bookingModal.style.display='none'}
function toggleLashes(show){lashOptions.style.display=show?'block':'none'; updateTotal();}
function updateTotal(){
    let total = price;
    if(document.querySelector('input[name="lashes_choice"]:checked').value==='yes' && lashService.value){
        fetch('get_lash_price.php?name='+encodeURIComponent(lashService.value))
        .then(res=>res.json())
        .then(data=>{
            total = price + parseFloat(data.price);
            servicePrice.innerText = total.toFixed(2);
            payAmount.value = total.toFixed(2);
        });
    } else {
        servicePrice.innerText = total.toFixed(2);
        payAmount.value = total.toFixed(2);
    }
}
lashService.addEventListener('change', updateTotal);

function updateHiddenFields(){
    payService.value=service;
    payAmount.value=parseFloat(servicePrice.innerText);
    payDate.value=dateInput.value;
    payTime.value=timeInput.value;
    payLashes.value = document.querySelector('input[name="lashes_choice"]:checked').value==='yes' ? lashService.value : 'No Lashes';
}
</script>

<script src="about.js"></script>
</body>
</html>
