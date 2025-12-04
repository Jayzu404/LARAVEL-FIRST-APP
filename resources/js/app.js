import './bootstrap';

document.addEventListener('DOMContentLoaded', function () {
  const menuIcon = document.querySelector('.menu');
  const closeIcon = document.querySelector('.close-menu');
  const sidebar = document.querySelector('.sidebar');

  menuIcon.addEventListener('click', function () {
    sidebar.classList.toggle('translate-x-full');
  }); 

  closeIcon.addEventListener('click', function () {
    sidebar.classList.toggle('translate-x-full');
  });  
});