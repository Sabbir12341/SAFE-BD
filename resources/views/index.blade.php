<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SAFE Bangladesh — Nirapod Bangladesh Songstha (SBO)</title>
<!-- Include CSS -->
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased custom-font">

<!-- Include Header -->
@include('header')

<!-- Include Home Content -->
@include('home')

<!-- Include Footer -->
@include('footer')


<!-- Include JavaScript -->
{{-- <script src="{{ asset('js/main.js') }}"></script> --}}

  
  <!-- Load Header, Footer, and Home Content -->
  <script>
    // Load header and footer content into the page
    fetch('header.blade.php')
      .then(response => response.text())
      .then(data => document.getElementById('header').innerHTML = data);
      
    fetch('footer.blade.php')
      .then(response => response.text())
      .then(data => document.getElementById('footer').innerHTML = data);
      
    fetch('home.blade.php')
      .then(response => response.text())
      .then(data => document.getElementById('home').innerHTML = data);
  
  // Mobile Menu Toggle
// const mobileMenuBtn = document.getElementById('mobileMenuBtn');
// const mobileNav = document.getElementById('mobileNav');

// // Add event listener for the mobile menu button
// mobileMenuBtn.addEventListener('click', () => {
//   mobileNav.classList.toggle('hidden');
// });
  
  // const slides = document.querySelectorAll('#slideshow img');
  // let current = 0;

  // function showSlide(index) {
  //   slides.forEach((img, i) => {
  //     img.style.opacity = i === index ? '1' : '0';
  //   });
  // }

  // document.getElementById('next').addEventListener('click', () => {
  //   current = (current + 1) % slides.length;
  //   showSlide(current);
  // });

  // document.getElementById('prev').addEventListener('click', () => {
  //   current = (current - 1 + slides.length) % slides.length;
  //   showSlide(current);
  // });

  // // Auto slide every 5 seconds
  // setInterval(() => {
  //   current = (current + 1) % slides.length;
  //   showSlide(current);
  // }, 5000);
  </script>
  <script src="{{ asset('main.js') }}"></script>

</body>
</html>
