<?php
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user = $_POST["username"];
    $pass = $_POST["password"];

    if($user === "princess" && $pass === "1234"){
        $_SESSION["loggedin"] = true;
    } else {
        header("Location: login.php");
        exit();
    }
}

if(!isset($_SESSION["loggedin"])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Graduation Princess Royal Edition</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(-45deg,#ffd6ec,#ffc0cb,#ffe4f2,#ffb6e6);
    background-size:400% 400%;
    animation:gradientMove 15s ease infinite;
    overflow-x:hidden;
    text-align:center;
    padding:40px 0;
}
@keyframes gradientMove{
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}
h1{
    color:white;
    text-shadow:0 0 20px white;
}

/* ===== Gallery ===== */
.gallery{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:30px;
    width:90%;
    margin:auto;
}
.card img{
    width:100%;
    height:250px;
    object-fit:cover;
    border-radius:25px;
    border:8px solid white;
    box-shadow:0 0 30px white;
    cursor:pointer;
    transition:.4s;
}
.card img:hover{transform:scale(1.08);}
.message{
    display:none;
    background:white;
    padding:10px;
    border-radius:20px;
    margin-top:8px;
    color:#d63384;
    font-weight:bold;
}

/* ===== Flowers ===== */
.flower{
    position:fixed;
    top:-10vh;
    font-size:20px;
    animation:fall linear forwards;
}
@keyframes fall{
    0%{transform:translateY(0) rotate(0);opacity:1;}
    100%{transform:translateY(110vh) rotate(360deg);opacity:0;}
}

/* ===== Gift Box ===== */
#giftSection{display:none;margin-top:60px;}
.gift-box{
    width:120px;height:120px;margin:auto;
    position:relative;cursor:pointer;
    perspective:1000px;
}
.box{
    width:100%;height:100%;
    background:#ff69b4;border-radius:15px;
}
.lid{
    width:120px;height:40px;
    background:#ff1493;
    position:absolute;top:-30px;
    border-radius:15px;
    transform-origin:bottom;
    transition:1s;
}
.gift-box.open .lid{
    transform:rotateX(120deg);
}

/* ===== Secret Card ===== */
.secret-card{
    display:none;
    position:fixed;
    top:50%;left:50%;
    transform:translate(-50%,-50%) rotateY(0deg);
    background:white;
    padding:40px;
    border-radius:25px;
    box-shadow:0 0 40px white;
    font-size:22px;
    color:#d63384;
    font-weight:bold;
    z-index:999;
}
.secret-card.spin{
    animation:spin 1.2s ease;
}
@keyframes spin{
    0%{transform:translate(-50%,-50%) rotateY(0);}
    100%{transform:translate(-50%,-50%) rotateY(360deg);}
}

/* ===== Confetti ===== */
.confetti{
    position:fixed;
    width:10px;height:10px;
    animation:confettiFall 3s linear forwards;
}
@keyframes confettiFall{
    0%{transform:translateY(0) rotate(0);}
    100%{transform:translateY(100vh) rotate(720deg);}
}
</style>
</head>

<body>

<h1>🌸 Graduation Princess Royal Edition 👑🌸</h1>

<div class="gallery">
<div class="card" onclick="toggleMessage(this)">
<img src="img1.jpg">
<div class="message">1. ยินดีด้วยนะ 🎉</div>
</div>
<div class="card" onclick="toggleMessage(this)">
<img src="img2.jpg">
<div class="message">2. คนเก่งจบแล้ว 👏</div>
</div>
<div class="card" onclick="toggleMessage(this)">
<img src="img3.jpg">
<div class="message">3. Proud of you 😎</div>
</div>
<div class="card" onclick="toggleMessage(this)">
<img src="img4.jpg">
<div class="message">4. University calling 🎓</div>
</div>
<div class="card" onclick="toggleMessage(this)">
<img src="img5.jpg">
<div class="message">5. Enjoy your life 💖</div>
</div>
<div class="card" onclick="toggleMessage(this)">
<img src="img6.jpg">
<div class="message">6. Congratulations 🎉</div>
</div>
</div>

<!-- Gift -->
<div id="giftSection">
<div class="gift-box" onclick="openGift()">
<div class="lid"></div>
<div class="box"></div>
</div>
<p style="color:white;font-weight:bold;">🎁 คลิกเพื่อเปิดของขวัญ</p>
</div>

<!-- Password -->
<div id="passwordSection" style="display:none;margin-top:20px;">
<input type="password" id="secretInput" placeholder="ใส่รหัสผ่าน 💎"
style="padding:10px;border-radius:20px;border:none;text-align:center;">
<button onclick="checkPassword()"
style="padding:10px 20px;border:none;border-radius:20px;background:#ff69b4;color:white;">
ปลดล็อก</button>
</div>

<!-- Secret Card -->
<div id="secretCard" class="secret-card">
🎓👑 Congratulations Princess 💖<br><br>
ภูมิใจในตัวเธอที่สุดเลย ✨<br>
ขอให้ทุกเส้นทางเต็มไปด้วยความสำเร็จ 💎
<br><br>
<button onclick="closeCard()">ปิด</button>
</div>

<audio id="bgmusic" autoplay loop>
<source src="song.mp3" type="audio/mp3">
</audio>

<audio id="openSound">
<source src="https://www.soundjay.com/misc/sounds/bell-ringing-05.mp3">
</audio>

<script>
/* ===== Music Fade In ===== */
const music=document.getElementById("bgmusic");
music.volume=0;
music.play().then(()=>{
let fade=setInterval(()=>{
if(music.volume<1){music.volume+=0.02;}
else{clearInterval(fade);}
},100);
}).catch(()=>{
document.addEventListener("click",()=>{
music.play();
},{once:true});
});

/* ===== Flower Rain ===== */
function createFlower(){
let flower=document.createElement("div");
flower.className="flower";
flower.innerText="🌸";
flower.style.left=Math.random()*100+"vw";
flower.style.fontSize=(Math.random()*20+15)+"px";
flower.style.animationDuration=(Math.random()*5+5)+"s";
document.body.appendChild(flower);
setTimeout(()=>flower.remove(),10000);
}
setInterval(createFlower,200);

/* ===== Click 6 Images ===== */
let clicked=new Set();
function toggleMessage(card){
let msg=card.querySelector(".message");
msg.style.display=msg.style.display==="block"?"none":"block";
clicked.add(card);
if(clicked.size===6){
document.getElementById("giftSection").style.display="block";
}
}

/* ===== Open Gift ===== */
function openGift(){
document.querySelector(".gift-box").classList.add("open");
document.getElementById("openSound").play();
setTimeout(()=>{
document.getElementById("passwordSection").style.display="block";
},1000);
}

/* ===== Password Check ===== */
function checkPassword(){
let input=document.getElementById("secretInput").value;
if(input==="princess2024"){
let card=document.getElementById("secretCard");
card.style.display="block";
card.classList.add("spin");
confettiBlast();
}else{
alert("รหัสไม่ถูกต้อง 👀");
}
}

/* ===== Close Card ===== */
function closeCard(){
document.getElementById("secretCard").style.display="none";
}

/* ===== Confetti ===== */
function confettiBlast(){
for(let i=0;i<80;i++){
let c=document.createElement("div");
c.className="confetti";
c.style.left=Math.random()*100+"vw";
c.style.background=`hsl(${Math.random()*360},100%,50%)`;
c.style.animationDuration=(Math.random()*2+2)+"s";
document.body.appendChild(c);
setTimeout(()=>c.remove(),3000);
}
}
</script>

</body>
</html>