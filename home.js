document.getElementById("signinbtn").onclick = function(){

    window.location.href = "signin.html";
}
const today = new Date();
document.getElementById("todayDate").innerText="Today is: "+today.toDateString();