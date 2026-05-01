$(document).ready(function(){
    $('.slider-activation').slick({
        autoplay: true,
        autoplaySpeed: 3000, // 3 seconds per slide
        arrows: true, // Show next/prev arrows
        dots: false, // Show pagination dots (if needed)
    });
});

var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'))
var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
  return new bootstrap.Dropdown(dropdownToggleEl)
})
