<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>API AP ARMEE - Dashboard</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;background:#f5f5f5;color:#333}
.container{max-width:1200px;margin:0 auto;padding:20px}
header{background:#fff;padding:30px;text-align:center;margin-bottom:20px;border-radius:8px;box-shadow:0 2px 4px rgba(0,0,0,0.1)}
h1{font-size:32px;color:#2c3e50;margin-bottom:10px}
.nav{display:flex;gap:10px;margin:20px 0;flex-wrap:wrap;justify-content:center}
.nav a{padding:12px 20px;background:#3498db;color:#fff;text-decoration:none;border-radius:5px;font-weight:600;transition:background 0.3s}
.nav a:hover{background:#2980b9}
.nav a.danger{background:#e74c3c}
.nav a.danger:hover{background:#c0392b}
#authStatus{padding:15px;border-radius:8px;margin-bottom:20px;text-align:center}
#authStatus.connected{background:#d4edda;color:#155724;border:1px solid #c3e6cb}
#authStatus.disconnected{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb}
.data-section{background:#fff;padding:25px;margin-bottom:20px;border-radius:8px;box-shadow:0 2px 4px rgba(0,0,0,0.1);display:none}
.data-section h2{font-size:22px;margin-bottom:15px;color:#2c3e50;border-bottom:3px solid #3498db;padding-bottom:10px}
.loading{text-align:center;padding:20px;color:#666}
table{width:100%;border-collapse:collapse;margin-top:10px}
th,td{padding:12px;text-align:left;border-bottom:1px solid #ddd}
th{background:#f8f9fa;font-weight:600;color:#2c3e50}
tr:hover{background:#f8f9fa}
.error{background:#fee;color:#c33;padding:12px;border-radius:5px;border:1px solid #fcc}
.empty{text-align:center;padding:20px;color:#666;font-style:italic}
</style>
</head>
<body>
<div class="container">
<header>
<h1>API AP ARMEE</h1>
<p>Plateforme de gestion de tournois e-sport</p>
</header>
<div class="nav">
<a href="../">Accueil</a>
<a href="../login.html" id="loginLink" style="display:none">Connexion</a>
<a href="#" onclick="loadTournois()">Tournois</a>
<a href="#" onclick="loadEquipes()">Equipes</a>
<a href="#" onclick="loadMatchs()">Matchs</a>
<a href="#" onclick="loadMembres()">Membres</a>
<a href="#" id="logoutLink" class="danger" style="display:none">Deconnexion</a>
</div>
<div id="authStatus"></div>
<div id="dataSection" class="data-section">
<h2 id="dataTitle">Donnees</h2>
<div id="dataContent"></div>
</div>
</div>
<script>
const token=localStorage.getItem("auth_token");
const email=localStorage.getItem("user_email");
const authStatus=document.getElementById("authStatus");
const loginLink=document.getElementById("loginLink");
const logoutLink=document.getElementById("logoutLink");
const dataSection=document.getElementById("dataSection");
const dataTitle=document.getElementById("dataTitle");
const dataContent=document.getElementById("dataContent");

console.log("Token trouvé:", token ? "OUI - " + token.substring(0, 30) + "..." : "NON");
console.log("Email:", email);

if(token){
authStatus.className="connected";
authStatus.innerHTML="✅ Connecte en tant que: <strong>"+email+"</strong>";
logoutLink.style.display="inline-block";
}else{
authStatus.className="disconnected";
authStatus.innerHTML="❌ Vous devez vous connecter pour acceder aux donnees de l'API";
loginLink.style.display="inline-block";
}

logoutLink.addEventListener("click",(e)=>{
e.preventDefault();
localStorage.removeItem("auth_token");
localStorage.removeItem("user_email");
window.location.reload();
});

async function fetchAPI(endpoint){
if(!token){
dataContent.innerHTML='<div class="error">Vous devez etre connecte pour acceder aux donnees</div>';
dataSection.style.display="block";
return;
}
dataContent.innerHTML='<div class="loading">Chargement...</div>';
dataSection.style.display="block";
try{
const response=await fetch("/ap-armee-final/api/"+endpoint+"?token="+encodeURIComponent(token),{
method: "GET",
headers:{
"Authorization":"Bearer "+token,
"Content-Type":"application/json"
}
});
const data=await response.json();
if(data.success){
return data.data;
}else{
dataContent.innerHTML='<div class="error">'+data.message+'</div>';
}
}catch(error){
dataContent.innerHTML='<div class="error">Erreur de connexion: '+error.message+'</div>';
}
return null;
}

async function loadTournois(){
dataTitle.textContent="Tournois";
const data=await fetchAPI("tournois");
if(data){
if(data.length===0){
dataContent.innerHTML='<div class="empty">Aucun tournoi disponible</div>';
}else{
let html='<table><tr><th>ID</th><th>Nom</th><th>Jeu</th><th>Statut</th></tr>';
data.forEach(t=>{
html+='<tr><td>'+t.ID+'</td><td>'+t.NOM+'</td><td>'+t.JEU+'</td><td>'+t.STATUT+'</td></tr>';
});
html+='</table>';
dataContent.innerHTML=html;
}
}
}

async function loadEquipes(){
dataTitle.textContent="Equipes";
const data=await fetchAPI("equipes");
if(data){
if(data.length===0){
dataContent.innerHTML='<div class="empty">Aucune equipe disponible</div>';
}else{
let html='<table><tr><th>ID</th><th>Nom</th><th>Points</th><th>Tournoi</th></tr>';
data.forEach(e=>{
html+='<tr><td>'+e.ID+'</td><td>'+e.NOM+'</td><td>'+e.POINT+'</td><td>'+e.ID_TOURNOI+'</td></tr>';
});
html+='</table>';
dataContent.innerHTML=html;
}
}
}

async function loadMatchs(){
dataTitle.textContent="Matchs";
const data=await fetchAPI("matchs");
if(data){
if(data.length===0){
dataContent.innerHTML='<div class="empty">Aucun match disponible</div>';
}else{
let html='<table><tr><th>ID</th><th>Equipe 1</th><th>Score 1</th><th>Equipe 2</th><th>Score 2</th></tr>';
data.forEach(m=>{
html+='<tr><td>'+m.ID+'</td><td>'+m.ID_EQUIPE_1+'</td><td>'+m.SCORE_EQUIPE_1+'</td><td>'+m.ID_EQUIPE_2+'</td><td>'+m.SCORE_EQUIPE_2+'</td></tr>';
});
html+='</table>';
dataContent.innerHTML=html;
}
}
}

async function loadMembres(){
dataTitle.textContent="Membres";
const data=await fetchAPI("membres");
if(data){
if(data.length===0){
dataContent.innerHTML='<div class="empty">Aucun membre disponible</div>';
}else{
let html='<table><tr><th>ID</th><th>Nom</th><th>Prenom</th><th>Equipe</th></tr>';
data.forEach(m=>{
html+='<tr><td>'+m.ID+'</td><td>'+m.NOM+'</td><td>'+m.PRENOM+'</td><td>'+m.ID_EQUIPE+'</td></tr>';
});
html+='</table>';
dataContent.innerHTML=html;
}
}
}
</script>
</body>
</html>
