// Toggle Password
function togglePassword(){

const password=document.getElementById("password");

password.type=password.type==="password"?"text":"password";

}


// Fake Login Error
document.getElementById("loginForm").addEventListener("submit",function(e){

e.preventDefault();

const form=this;
const errorMessage=document.getElementById("errorMessage");

errorMessage.style.display="block";

form.classList.add("shake");

setTimeout(()=>{
form.classList.remove("shake");
},400);

});


// Popup Functions
function openPopup(){

document.getElementById("usernamePopup").style.display="flex";

}

function closePopup(){

document.getElementById("usernamePopup").style.display="none";

}