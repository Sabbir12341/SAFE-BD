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
        <li><a href="home" class="hover:text-green-600">Home</a></li>
        <li class="relative">
          <button class="hover:text-green-600" onclick="toggleDropdown('aboutDropdown')">About us+</button>
          <ul id="aboutDropdown" class="absolute hidden bg-white shadow-md rounded-md mt-2 p-2 w-56 border border-gray-100 z-10">
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="vision">Our vision for a just world</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="ethos">Ethos</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Team</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Supporters</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Annual report & accounts</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Contact</a></li>
          </ul>
        </li>

        <li class="relative">
          <button class="hover:text-green-600" onclick="toggleDropdown('workDropdown')">Our work+</button>
          <ul id="workDropdown" class="absolute hidden bg-white shadow-md rounded-md mt-2 p-2 w-48 border border-gray-100 z-10">
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Projects</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Events</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">Training</a></li>
            <li><a class="block px-3 py-1 hover:bg-gray-50" href="#">News</a></li>
          </ul>
        </li>

        <li class="relative">
          <button class="hover:text-green-600" onclick="toggleDropdown('involvedDropdown')">Get involved+</button>
          <ul id="involvedDropdown" class="absolute hidden bg-white shadow-md rounded-md mt-2 p-2 w-48 border border-gray-100 z-10">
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
      <button id="mobileMenuBtn" class="md:hidden text-3xl" onclick="toggleMobileMenu()">☰</button>
    </div>
  </div>
</header>

<!-- Mobile Navigation -->
<div id="mobileNav" class="md:hidden px-4 pb-4 hidden">
  <!-- Home Link -->
  <a href="home" class="block py-1">Home</a>

  <!-- About Us Dropdown -->
  <div class="relative">
    <button class="block py-1" onclick="toggleMobileDropdown('mobileAboutDropdown')">About us+</button>
    <ul id="mobileAboutDropdown" class="absolute hidden bg-white shadow-md rounded-md mt-2 p-2 w-56 border border-gray-100 z-10">
      <li><a href="vision" class="block px-3 py-1 hover:bg-gray-50">Our vision for a just world</a></li>
      <li><a href="ethos" class="block px-3 py-1 hover:bg-gray-50">Ethos</a></li>
      <li><a href="#team" class="block px-3 py-1 hover:bg-gray-50">Team</a></li>
      <li><a href="#supporters" class="block px-3 py-1 hover:bg-gray-50">Supporters</a></li>
      <li><a href="#annual-report" class="block px-3 py-1 hover:bg-gray-50">Annual report & accounts</a></li>
      <li><a href="#contact" class="block px-3 py-1 hover:bg-gray-50">Contact</a></li>
    </ul>
  </div>

  <!-- Our Work Dropdown -->
  <div class="relative">
    <button class="block py-1" onclick="toggleMobileDropdown('mobileWorkDropdown')">Our work+</button>
    <ul id="mobileWorkDropdown" class="absolute hidden bg-white shadow-md rounded-md mt-2 p-2 w-48 border border-gray-100 z-10">
      <li><a href="#projects" class="block px-3 py-1 hover:bg-gray-50">Projects</a></li>
      <li><a href="#events" class="block px-3 py-1 hover:bg-gray-50">Events</a></li>
      <li><a href="#training" class="block px-3 py-1 hover:bg-gray-50">Training</a></li>
      <li><a href="#news" class="block px-3 py-1 hover:bg-gray-50">News</a></li>
    </ul>
  </div>

  <!-- Get Involved Dropdown -->
  <div class="relative">
    <button class="block py-1" onclick="toggleMobileDropdown('mobileInvolvedDropdown')">Get involved+</button>
    <ul id="mobileInvolvedDropdown" class="absolute hidden bg-white shadow-md rounded-md mt-2 p-2 w-48 border border-gray-100 z-10">
      <li><a href="#donate" class="block px-3 py-1 hover:bg-gray-50">Donate</a></li>
      <li><a href="#volunteer" class="block px-3 py-1 hover:bg-gray-50">Volunteer</a></li>
      <li><a href="#partner" class="block px-3 py-1 hover:bg-gray-50">Partner with us</a></li>
    </ul>
  </div>
</div>

<script>
  // Function to toggle a desktop dropdown
  function toggleDropdown(id) {
    // Hide all dropdowns first
    const dropdowns = document.querySelectorAll('.relative ul');
    dropdowns.forEach(dropdown => {
      if (dropdown.id !== id) {
        dropdown.classList.add('hidden');
      }
    });

    // Toggle the selected dropdown
    const dropdown = document.getElementById(id);
    dropdown.classList.toggle('hidden');
  }

  // Function to toggle a mobile dropdown
  function toggleMobileDropdown(id) {
    // Hide all other mobile dropdowns
    const mobileDropdowns = document.querySelectorAll('#mobileNav .relative ul');
    mobileDropdowns.forEach(dropdown => {
      if (dropdown.id !== id) {
        dropdown.classList.add('hidden');
      }
    });

    // Toggle the selected mobile dropdown
    const dropdown = document.getElementById(id);
    dropdown.classList.toggle('hidden');
  }

  // Close all dropdowns if the click is outside of a dropdown or dropdown button
  document.addEventListener('click', function(event) {
    // Check if the click was outside of any dropdown or dropdown button
    const dropdownButtons = document.querySelectorAll('.relative button');
    const dropdowns = document.querySelectorAll('.relative ul');

    let clickedInsideDropdown = false;

    dropdownButtons.forEach(button => {
      if (button.contains(event.target)) {
        clickedInsideDropdown = true;
      }
    });

    dropdowns.forEach(dropdown => {
      if (dropdown.contains(event.target)) {
        clickedInsideDropdown = true;
      }
    });

    // If the click was outside of the dropdowns or dropdown buttons, hide all dropdowns
    if (!clickedInsideDropdown) {
      dropdowns.forEach(dropdown => {
        dropdown.classList.add('hidden');
      });
    }
  });
</script>

