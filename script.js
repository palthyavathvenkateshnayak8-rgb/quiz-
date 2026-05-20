let time = 60;

setInterval(function(){

document.getElementById("timer").innerHTML =
"Time Left: " + time;

time--;

},1000);