<section class="relative w-full h-[70vh] overflow-hidden">
  <!-- Slideshow images -->
  <div id="slideshow" class="w-full h-full relative">
    <img src="image/demo-house-2.jpg" alt="SAFE Housing Project"
         class="absolute inset-0 w-full h-full object-contain opacity-100 transition-opacity duration-700">
    <img src="image/singing.jpg" alt="Community Workshop"
         class="absolute inset-0 w-full h-full object-contain opacity-0 transition-opacity duration-700">
    <img src="image/4.png" alt="Tree Planting Activity"
         class="absolute inset-0 w-full h-full object-contain opacity-0 transition-opacity duration-700">
  </div>

  <!-- Slideshow controls -->
  <div class="absolute inset-0 flex justify-between items-center px-6">
    <button id="prev" class="text-white bg-black/40 px-4 py-2 rounded text-3xl hover:bg-black/60">‹</button>
    <button id="next" class="text-white bg-black/40 px-4 py-2 rounded text-3xl hover:bg-black/60">›</button>
  </div>
</section>

<main>
  <main class="max-w-6xl mx-auto px-3 py-12 space-y-12">
    <!-- Your sections here (e.g., SAFE aims, Practical Workshops, etc.) -->
     <main class="max-w-6xl mx-auto px-3 py-12 space-y-12">



<section class="space-y-4">
  <h2 class="text-3xl font-bold text-slate-800">SAFE aims to:</h2>
  <p class="text-slate-700 font-medium text-[15px] tracking-wide">
    ‘Reduce the vulnerability of low income households to environmental hazards such as flooding and strong winds’. 
    We do this through promoting improved house building techniques and environmental initiatives such as tree planting.
    Our building program is aimed at increasing community self reliance by creating skilled and informed local builders, craftsmen and house owners. 
    There is no need to make major changes in building technology; this should actually be resisted since Bangladesh and many hazard prone countries are littered with failed projects aimed at fundamental change. 
    Instead we will promote tried and tested techniques that build on existing construction practices.
  </p>
</section>


<section class="space-y-4">
  <h2 class="text-3xl font-bold text-slate-800">Practical Workshops & Environmental Work</h2>
  <p class="text-slate-700 font-medium text-[15px] tracking-wide">
    We show people why these techniques are important through practical workshops and use traditional song to reinforce these messages. 
    We build demonstration houses so that people can see and experience our ideas first.
    Our environmental work focuses on raising awareness of the importance of a diverse environment and includes tree planting initiatives with local schools and communities.
  </p>
</section>



 <!-- Grid of Images -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
      <div class="bg-white rounded shadow-md overflow-hidden">
        <img src="{{ asset('image/2.png') }}" 
             alt="SAFE Housing Project" 
             class="w-full h-64 object-cover">
        <div class="p-4">
          <p class="text-slate-600 text-sm">Demonstration of improved housing techniques.</p>
        </div>
      </div>

      <div class="bg-white rounded shadow-md overflow-hidden">
        <img src="{{ asset('image/3.png') }}"
             alt="Community Workshop" 
             class="w-full h-64 object-cover">
        <div class="p-4">
          <p class="text-slate-600 text-sm">Community workshop to demonstrate building techniques.</p>
        </div>
      </div>

      <div class="bg-white rounded shadow-md overflow-hidden">
        <img src="{{ asset('image/4.png') }}"
             alt="Tree Planting Activity" 
             class="w-full h-64 object-cover">
        <div class="p-4">
          <p class="text-slate-600 text-sm">Tree planting workshop with local students.</p>
        </div>
      </div>
    </div>



  </section>

  
 

  <!-- Subscription & Volunteer
  <section class="space-y-6">
    <h2 class="text-3xl font-bold text-slate-800">Stay Updated & Get Involved</h2>

    <div class="space-y-2">
      <p>Enter your email address to subscribe to updates and news from SAFE by email.</p>
      <input type="email" placeholder="Email Address" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
      <button class="mt-2 px-6 py-2 bg-emerald-600 text-white rounded font-semibold hover:bg-emerald-700 transition">
        Join 45 other subscribers
      </button>
    </div> -->

   <div>
  <h3 class="text-2xl font-semibold mt-6 mb-2 font-medium text-[15px] tracking-wide">Get Involved</h3>
  <p class="font-medium text-[15px] tracking-wide">
    Interested in the environment, low-cost housing, or just want to experience living in a beautiful part of Bangladesh? 
    Come and volunteer with us – all disciplines welcome. 
    <a href="#" class="text-green-600 hover:underline">Contact us</a>.
  </p>
</div>
  <!-- </section> -->


   <section class="max-w-6xl mx-auto px-4 py-12">
  <h2 class="text-3xl font-bold text-slate-800 mb-6">What We Are Working On</h2>

  <!-- Grid of work items -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6" id="workGrid">
    <div class="bg-white rounded shadow-md overflow-hidden cursor-pointer hover:shadow-lg transition" 
         data-title="SAFE Housing Project" 
         data-desc="Demonstration of improved housing techniques." 
         data-img="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1200&q=60">
      <img src="image/2.png" 
           alt="SAFE Housing Project" 
           class="w-full h-64 object-cover">
      <div class="p-4">
  <h3 class="font-medium text-[20px] tracking-wide">SAFE Housing Project</h3>
  <p class="font-medium text-[15px] text-slate-600 mt-1 tracking-wide line-clamp-2">Demonstration of improved housing techniques.</p>
</div>

    </div>

    <div class="bg-white rounded shadow-md overflow-hidden cursor-pointer hover:shadow-lg transition" 
         data-title="Community Workshop" 
         data-desc="Workshops for local builders and communities." 
         data-img="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1200&q=60">
      <img src="image/3.png" 
           alt="Community Workshop" 
           class="w-full h-64 object-cover">
      <div class="p-4">
  <h3 class="font-medium text-[20px] tracking-wide">Community Workshop</h3>
  <p class="font-medium text-[15px] text-slate-600 mt-1 tracking-wide line-clamp-2">Workshops for local builders and communities.</p>
</div>

    </div>

    <div class="bg-white rounded shadow-md overflow-hidden cursor-pointer hover:shadow-lg transition" 
         data-title="Tree Planting Activity" 
         data-desc="Tree planting initiatives with schools and communities." 
         data-img="https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=1200&q=60">
      <img src="image/4.png" 
           alt="Tree Planting Activity" 
           class="w-full h-64 object-cover">
      <div class="p-4">
<h3 class="font-medium text-[20px] tracking-wide">Tree Planting Activity</h3>
<p class="font-medium text-[15px] text-slate-600 mt-1 tracking-wide line-clamp-2">Tree planting initiatives with schools and communities.</p>
      </div>
    </div>
  </div>
</section>

<!-- Modal for details -->
<div id="workModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center p-4">
  <div class="bg-white rounded shadow-lg max-w-3xl w-full overflow-auto max-h-[90vh]">
    <header class="p-4 border-b flex justify-between items-center">
      <h3 id="modalTitle" class="text-xl font-bold"></h3>
      <button id="modalClose" class="px-3 py-1">Close</button>
    </header>
    <div class="p-4">
      <img id="modalImage" alt="" class="w-full h-64 object-cover rounded mb-4">
      <p id="modalDesc" class="text-slate-700"></p>
    </div>
  </div>
</div>
  </main>
</main>

