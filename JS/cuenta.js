let password = document.getElementById("password");
let password1 = document.getElementById("password1");
let txt = document.getElementById("pass");;
password.addEventListener('input',function(){
if(password.value.length<8){
    txt.textContent ="La contraseña no es segura";
    txt.style.color="red";
}else{
    txt.textContent ="";
    password1.addEventListener('input',function(){
    if(password.value!==password1.value){
        txt.textContent ="Las contraseñas no coinciden";
        txt.style.color="red";
    }else{
        txt.textContent ="";
    }
    });
}
});
