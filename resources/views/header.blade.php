<header class="bg-white shadow-sm">
  <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
     <!-- Logo and Branding -->
    <div class="flex items-center gap-4">
      <!-- Logo -->
      <img src="{{ asset('image/logo.png') }}" alt="SAFEBD Logo" class="w-12 h-12 rounded-full" />
      <div>
        <h1 class="text-lg font-semibold">SAFEBD (SBO)</h1>
      </div>
    </div>

    <!-- Right Section: Navbar and Donate Button -->
    <div class="flex items-center gap-10 ml-auto">
      <!-- Navbar links -->
      <ul class="hidden md:flex items-center gap-10 text-[15px] font-medium text-[#1f1f1f] tracking-wide">
        <li><a href="#" class="hover:text-green-600">Home</a></li>
        <li class="relative group">
          <button class="hover:text-green-600">About us+</button>
          <ul class="absolute hidden group-hover:block bg-white shadow-md rounded-md mt-2 p-2 w-56 border border-gray-100 z-10">
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Our vision for a just world</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Ethos</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Team</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Supporters</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Annual report & accounts</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Contact</a></li>
          </ul>
        </li>

        <li class="relative group">
          <button class="hover:text-green-600">Our work+</button>
          <ul class="absolute hidden group-hover:block bg-white shadow-md rounded-md mt-2 p-2 w-48 border border-gray-100 z-10">
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Projects</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Events</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Training</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">News</a></li>
          </ul>
        </li>

        <li class="relative group">
          <button class="hover:text-green-600">Get involved+</button>
          <ul class="absolute hidden group-hover:block bg-white shadow-md rounded-md mt-2 p-2 w-48 border border-gray-100 z-10">
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Donate</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Volunteer</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Partner with us</a></li>
          </ul>
        </li>
      </ul>

      <!-- Donate Button (Desktop) -->
      <a href="#" class="hidden md:block border border-green-600 text-green-700 font-semibold tracking-wider px-6 py-2 rounded hover:bg-green-50 transition">
        DONATE
      </a>

      <!-- Mobile Menu Button -->
      <button id="mobileMenuBtn" class="md:hidden text-3xl">☰</button>
    </div>
  </div>
</header>

<!-- Mobile Navigation -->
<div id="mobileNav" class="md:hidden px-4 pb-4 hidden">
  <!-- Home Link -->
  <a href="#home" class="block py-1">Home</a>

  <!-- About Us Dropdown -->
  <div class="relative group">
    <button class="block py-1">About us+</button>
    <ul class="absolute hidden group-hover:block bg-white shadow-md rounded-md mt-2 p-2 w-56 border border-gray-100 z-10">
      <li><a href="#vision" class="block px-3 py-1 hover:bg-gray-50">Our vision for a just world</a></li>
      <li><a href="#ethos" class="block px-3 py-1 hover:bg-gray-50">Ethos</a></li>
      <li><a href="#team" class="block px-3 py-1 hover:bg-gray-50">Team</a></li>
      <li><a href="#supporters" class="block px-3 py-1 hover:bg-gray-50">Supporters</a></li>
      <li><a href="#annual-report" class="block px-3 py-1 hover:bg-gray-50">Annual report & accounts</a></li>
      <li><a href="#contact" class="block px-3 py-1 hover:bg-gray-50">Contact</a></li>
    </ul>
  </div>

  <!-- Our Work Dropdown -->
  <div class="relative group">
    <button class="block py-1">Our work+</button>
    <ul class="absolute hidden group-hover:block bg-white shadow-md rounded-md mt-2 p-2 w-48 border border-gray-100 z-10">
      <li><a href="#projects" class="block px-3 py-1 hover:bg-gray-50">Projects</a></li>
      <li><a href="#events" class="block px-3 py-1 hover:bg-gray-50">Events</a></li>
      <li><a href="#training" class="block px-3 py-1 hover:bg-gray-50">Training</a></li>
      <li><a href="#news" class="block px-3 py-1 hover:bg-gray-50">News</a></li>
    </ul>
  </div>

  <!-- Get Involved Dropdown -->
  <div class="relative group">
    <button class="block py-1">Get involved+</button>
    <ul class="absolute hidden group-hover:block bg-white shadow-md rounded-md mt-2 p-2 w-48 border border-gray-100 z-10">
      <li><a href="#donate" class="block px-3 py-1 hover:bg-gray-50">Donate</a></li>
      <li><a href="#volunteer" class="block px-3 py-1 hover:bg-gray-50">Volunteer</a></li>
      <li><a href="#partner" class="block px-3 py-1 hover:bg-gray-50">Partner with us</a></li>
    </ul>
  </div>
</div>

