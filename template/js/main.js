var overlay=document.getElementsByClassName('overlay-menu')[0];
var sideMenu=document.getElementsByClassName('side-menu')[0];
var hambergerMenu=document.getElementById('hamberger-menu');

overlay.onclick=function(){
    overlay.style.display='none';
    sideMenu.style.left='-500px'
};

hambergerMenu.onclick=function(){
    overlay.style.display='block';
    sideMenu.style.left='0'
};

function logout() {
    $('#form-logout').submit();
}

function removeChar(string,char) {
    return string.replace(char,'');
}