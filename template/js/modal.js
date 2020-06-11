var btn = document.getElementById('connect-btn');
if (screen.width <= 760)
    var sideBtn = document.getElementById('side-menu-connect-btn');
var modal = document.getElementById('connect-modal');
var showModal = function () {
    modal.style.display = 'block'
};
btn.onclick = showModal;
if (screen.width <= 760)
    sideBtn.onclick = showModal;
// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks on <span> (x), close the modal
span.onclick = function () {
    modal.style.display = "none";
};

// When the user clicks anywhere outside of the modal, close it
window.onclick = function (event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
};