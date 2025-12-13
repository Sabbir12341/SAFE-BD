<!-- Vision Section -->
<div class="section" style="background: url('{{ asset('image/ethos1.jpg') }}') no-repeat center center/cover; height: 400px; color: white; display: flex; justify-content: center; align-items: center; text-align: center; font-family: 'Arial', sans-serif; position: relative;">

  <!-- Transparent Overlay -->
  <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>

  <!-- Heading -->
  <h1 style="font-size: 2.5rem; position: relative; z-index: 1; padding-top: 125px;">Ethos</h1>
</div>

<section class="px-6 py-12" style="font-family: 'Arial', sans-serif;">
  <div class="flex justify-between items-center space-x-12">
    <!-- Left Side: Poverty Exists Section -->
    <div style="flex: 1; padding: 20px;">
      <h2 class="text-4xl font-semibold text-gray-800">Poverty exists. Fact.</h2>
      <p class="text-lg text-gray-700 mt-4">
        We all have a duty to create a fairer world. SAFEBD believes in the power of design to achieve this. Do you?
      </p>
      <p class="text-lg text-gray-700 mt-2">
        Support us so we can bring dignified design to those in need.
      </p>
      <a href="#" class="hidden md:block border border-green-600 text-green-700 font-semibold tracking-wider px-6 py-2 rounded hover:bg-green-400 transition" style="width: 30%;">
        DONATE TODAY
      </a>
    </div>

    <!-- Right Side: SAFEBD Meaning Section -->
    <div style="flex: 1; padding: 20px;">
      <p class="text-2xl font-semibold text-gray-800">
        SAFEBD means 'all of humanity' in an endangered language of the DRC – symbolises our belief in design democracy.
      </p>
    </div>
  </div>
</section>

<!-- Image Section (Who and What) -->
<div class="image-grid" style="display: flex; justify-content: center; gap: 10px; margin-top: 10px; text-align: center; flex-wrap: wrap; padding: 0 140px; font-family: 'Arial', sans-serif;">

  <div style="display: flex; justify-content: center; gap: 10px; margin-top: 20px; text-align: center;">
    <div style="flex: 1 1 45%; text-align: center;">
      <img src="{{ asset('image/ethos2.jpg') }}" alt="Image 1" 
           style="width: 100%; max-width: 500px; height: auto; margin: 0 auto 15px; display: block;">
      <h1 style="font-size: 2rem; font-weight: bold; color: #333; margin-bottom: 10px;">Who?</h1>
      <h3 style="font-size: 1.2rem; font-weight: normal; color: #555;">Our aim is to alleviate poverty through sustainable development. We work alongside disadvantaged communities in the UK and Bangladesh to improve living conditions.
      <br>
      <a href="#" style="color: green; text-decoration: underline;">Meet our team.</a></h3>
    </div>

    <div style="flex: 1 1 45%; text-align: center;">
      <img src="{{ asset('image/ethos3.jpg') }}" alt="Image 2" 
           style="width: 100%; max-width: 500px; height: auto; margin: 0 auto 15px; display: block;">
      <h1 style="font-size: 2rem; font-weight: bold; color: #333; margin-bottom: 10px;">What?</h1>
      <h3 style="font-size: 1.2rem; font-weight: normal; color: #555;">Our projects are human-centred.
        <br> We provide insight into current conditions, offer visions for the future, and support communities to improve their own environments. We design spaces and services.
        <br>Find out more about <a href="#" style="color: green; text-decoration: underline;">our projects.</a></h3>
    </div>
  </div>
</div>
