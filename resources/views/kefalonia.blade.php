@extends('layouts.app')

@section('title', 'Kefalonia')

@section('content')

<!-- Hero Section -->
<section class="relative bg-cover bg-center" style="background-image: url('/images/aboutus.jpg');">
    <div class="absolute inset-0 "></div>
  
    <!-- Breadcrumbs -->
    <div class="container mx-auto px-4 py-4 relative z-10">
      <nav class="text-white text-sm mb-4">
        <ol class="flex space-x-2">
          <li><a href="{{ route('home') }}" class="text-black hover:text-gray-600">{{ __('messages.home') }}</a></li>
          <li class="text-gray-500">/</li>
          <li class="text-primary-500 font-bold">{{ __('messages.Kefalonia') }}</li>
        </ol>
      </nav>
    </div>
  
    <!-- Hero Content -->
    <div class="container mx-auto px-4 py-20 relative z-10">
      <h1 class="text-5xl md:text-6xl font-bold text-primary-500 mb-4">{{ $cmsSections['kefalonia']->title ?? 'Explore Kefalonia' }}</h1>
      <div class="text-lg font-medium md:text-xl text-gray-700 mb-8 font-maven">
      <p>
        {!! $cmsSections['kefalonia']->text ?? 'Unveil the magic of the Ionian Seas largest island — rich in beauty, history, and culture.' !!}
      </p>
      </div>
      <a href="#history" class="inline-block bg-primary-500 text-white py-3 px-6 rounded-lg text-lg font-semibold hover:bg-primary-600 transition">
        {{ __('messages.discover_kefalonia') }}
      </a>
    </div>
</section>

<section id="geography" class="py-16 bg-gray-50">
    <div class="container mx-auto px-6 font-lato">
        <h2 class="text-4xl font-bold text-left mb-4 text-primary-500 font-lato">{{ $cmsSections['kefalonia_geography']->title ?? 'Geography' }}</h2>
        <span class="block w-20 h-1 bg-primary-500 mb-8 rounded-full"></span>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="text-gray-700 text-lg space-y-4">
            @if (!empty($cmsSections['kefalonia_geography']->text))
              {!! $cmsSections['kefalonia_geography']->text !!}
            @else
              <p>Kefalonia (Cephalonia) is one of the most beautiful islands of Greece.</p>
              <p>Located in the center of the Ionian Sea, in the western part of the country. It is the largest island of the Ionian Islands (also known as the Seven Islands).</p>
              <p>Neighboring islands are Ithaca, Zakynthos (Zante), Lefkada (Lefkas), and a variety of smaller islands. To the north, the Seven Islands also include Paxos and Corfu, while Kithira lies to the south.</p>
              <p>The island covers an area of approximately 781 square kilometers and has a population of about 39,000 residents.</p>
              <p>The natural terrain is mostly mountainous, with the highest mountain being Aenos, reaching an altitude of 1628 meters.</p>
              <p>The capital of Kefalonia is Argostoli, which is home to around 9,000 residents. Other major towns and ports include Lixouri, Sami, and Poros.</p>
              <p>Apart from the towns mentioned, the island's most important tourist resorts include Skala, Lassi, Fiskardo, Assos, Agia Efimia, Katelios, Lourdata, Trapezaki, Svoronata, and many more!</p>
            @endif
          </div>
          
            <div>
                <img src="{{ $cmsSections['kefalonia_geography']->picture ? asset('storage/' . $cmsSections['kefalonia_geography']->picture) : asset('/images/45.jpg') }}" alt="Geography of Kefalonia" class="w-full rounded-lg shadow-lg">
            </div>
        </div>
    </div>
</section>

<section id="history" class="py-20 bg-white">
    <div class="container mx-auto px-6 font-lato">
      <div class="text-center mb-14">
        <h2 class="text-4xl font-extrabold text-primary-500 relative inline-block font-lato">
          {{ $cmsSections['kefalonia_brief_history']->title ?? 'Brief History' }}
          <span class="block w-24 h-1 bg-primary-500 mx-auto mt-2 rounded-full"></span>
        </h2>
      </div>
  
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <!-- Image Left -->
        @php
          $pictures = [];
          if (!empty($cmsSections['kefalonia_brief_history']->picture)) {
              $pictures = explode(',', $cmsSections['kefalonia_brief_history']->picture);
          }
        @endphp
      
        @if (!empty($pictures))
          <div class="lg:col-span-5 space-y-6">
            @foreach ($pictures as $picture)
              <div class="rounded-3xl overflow-hidden shadow-xl transform hover:scale-105 transition duration-500 border border-gray-200 mt-4">
                <img 
                  src="{{ asset('storage/' . trim($picture)) }}" 
                  alt="History of Kefalonia" 
                  class="w-full h-full object-cover" 
                />
              </div>
            @endforeach
          </div>
        @endif
  
        <!-- Original Content Right -->
        
        <div class="lg:col-span-7 space-y-6 text-gray-800 text-lg leading-relaxed">
          <div class="space-y-6">
          {!! $cmsSections['kefalonia_brief_history']->text ?? '
          <p>Kefalonia  has been continuously inhabited since the Stone Age. The first known inhabitants were “Leleges” who inhabited the island around the 15th century. B.C. .</p>
  
          <p>The island got its name from the mythical  Kefalos, who arrived on the island as a refugee from Athens or (according to others) from the Greek tribe of Kefalonians or Kefallanians.</p>
  
          <p>In ancient times  four cities flourished , which were independent States. Their names were  “Krani”, “Pronnoi”, “Sami” and “Palli”. The island was later conquered by the Romans and during the Middle Ages was part of the Byzantine Empire.</p>
  
          <p>During the 14th century A.D. it was conquered by the Normans, Venetians and for a few years by the Ottomans. It returned to the sovereignty of Venice in 1500 AD until 1797 AD, when it was occupied by the French. A few years later it was occupied by  the British.</p>
  
          <p>Britons invested in the islands infrastructure, roads, bridges and ports. They founded the Ionian State, retaining themselves in the role of supervisor. In 1864 the Ionian Islands were United with Greece. The Unions anniversary is celebrated every year on the 21st of  May.</p>
  
          <p>During the First World War the island was occupied for a short time by the French Naval Forces.</p>
  
          <p>In World War II, the island was initially occupied by the Italians, who aimed at integrating the Ionian Islands with Italy by establishing a  monetary and economic Union. After the Italian capitulation in 1943, the Germans occupied Cephalonia.</p>
  
          <p>In modern times the island enjoys its freedom and follows the destiny of Greece as a member of the European Union!</p>
          ' !!}
        </div>
      </div>
    </div>
  </section>
    

    <!-- The People of Kefalonia Section -->
    <section id="people" class="relative bg-gradient-to-br from-[#EFF6FF] to-white py-20 font-lato overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-6xl mx-auto bg-white shadow-2xl rounded-3xl overflow-hidden grid md:grid-cols-2">
            <!-- Left Side: Text Content -->
            <div class="p-8 sm:p-12 flex flex-col justify-center">
            <h2 class="text-3xl font-bold text-primary-500 font-lato">{{ $cmsSections['kefalonia_people']->title ?? 'The People of Kefalonia' }}</h2>
            <span class="block w-32 h-1 bg-primary-500 mt-2 mb-6 rounded-full"></span>
            <div class="text-gray-700 text-lg space-y-4">
              @if (!empty($cmsSections['kefalonia_people']->text))
                {!! $cmsSections['kefalonia_people']->text !!}
              @else
                <p>Kefalonians are social, active, spiritual and very intelligent people. They like art, education and they love dancing and singing.</p>
                <p>Throughout their history they have been very much connected with the sea. Therefore, a lot of them are still traveling as sailors around the world. They are also very good Traders.</p>
                <p>A lot of Kefalonians became very acclaimed Scientists, Intellectuals, Politicians and very successful Businessmen.</p>
                <p>For those living on the island their main source of income was Farming and Agriculture. The last few years after a rapid Tourism growth, more and more people are involved in the tourist industry.</p>
              @endif
            </div>
            </div>
    
            <!-- Right Side: Image -->
            <div class="relative">
            <img src="{{ $cmsSections['kefalonia_people']->picture ? asset('storage/' . $cmsSections['kefalonia_people']->picture) : asset('/images/12.jpg') }}" alt="People of Kefalonia" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-emerald-800 bg-opacity-10 mix-blend-multiply"></div>
            </div>
        </div>
        </div>
    </section>
  
<section id="history" class="py-20 bg-white">
    <div class="container mx-auto px-6 font-lato">
       
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <!-- Image Left -->
        <div class="lg:col-span-5">
            <!-- First Image -->
            <div class="rounded-3xl overflow-hidden shadow-xl transform hover:scale-105 transition duration-500 border border-gray-200 mt-4">
              <img src="{{ $cmsSections['kefalonia_earthquake']->picture ? asset('storage/' . $cmsSections['kefalonia_earthquake']->picture) : asset('/images/breif_history.jpg') }}" alt="History of Kefalonia" class="w-full h-full object-cover">
            </div>
          </div>
  
        <!-- Original Content Right -->
        
        <div class="lg:col-span-7 space-y-6 text-gray-800 text-lg leading-relaxed">
            <div>
                <h2 class="text-4xl font-lato font-extrabold text-primary-500 relative inline-block">
                  {{ $cmsSections['kefalonia_earthquake']->title ?? 'kefalonia_earthquake' }}
                    <span class="block w-32 h-1 bg-primary-500 mt-2 rounded-full"></span>
                </h2>
            </div>
          <div class="text-gray-700 text-lg space-y-5">
            @if (!empty($cmsSections['kefalonia_earthquake']->text))
              {!! $cmsSections['kefalonia_earthquake']->text !!}
            @else
            <p>The island of  Kefalonia is located in one of the  most seismic regions of Europe.</p>
    
            <p>Over the centuries, there were many large and destructive earthquakes that marked both the history and demography of the island. The last destructive earthquakes were recorded in August 1953, when they leveled almost all the buildings on the island.</p>
    
            <p>Nevertheless Kefalonians, have learned to coexist with earthquakes.</p>

            <p>The modern buildings now are  made with the the highest anti- earthquake standards and without any exaggeration they are  the strongest and safest in Europe!</p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="relative bg-[#EFF6FF] pb-12">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
      <img src="{{ asset('/images/background3.jpg') }}" alt="Beach Image" class="w-full h-[500px] object-cover object-center">
    </div>
    
    <!-- Glass Effect Content Box -->
    <div class="relative z-10 flex items-center justify-center py-20">
      <div class="bg-white/20 backdrop-blur-md border border-white/20 rounded-2xl p-7 max-w-3xl text-center shadow-lg">
        <h2 class="text-3xl font-bold text-white mb-4">{{ $cmsSections['kefalonia_beaches']->title ?? 'Highlights & Beaches' }}</h2>
        <div class="text-white text-lg space-y-5">
          @if (!empty($cmsSections['kefalonia_beaches']->text))
                {!! $cmsSections['kefalonia_beaches']->text !!}
          @else
          <p class="text-white text-lg mb-2 font-lato">The entire island of Kefalonia is beautiful. Its topography is amazing and the constant changes of its landscape make the whole island a unique attraction.</p>
          <p class="text-white text-lg">Here are some of the island’s highlights and nice beaches, in each area.</p>
          @endif
        </div>
      </div>
    </div>
  
    <!-- Highlighted Areas -->
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
    
            <!-- Area A - Argostoli -->
            <div class="bg-white/70 backdrop-blur-md border border-white/30 rounded-2xl p-8 shadow-xl font-lato">
                <h3 class="text-2xl font-semibold text-primary-500 mb-4 flex items-center">
                    <div class="bg-primary-200 p-2 rounded-full mr-3">
                    <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 2C8.134 2 5 5.134 5 8c0 1.5.5 2.9 1.3 4.1l3.7 5.7c.2.3.5.3.7 0l3.7-5.7C18.5 10.9 19 9.5 19 8c0-2.866-3.134-6-7-6zM12 14l-3.6-5.6C8.3 7.8 9.6 7 12 7c2.4 0 3.7.8 3.6 1.4L12 14z" />
                    </svg>
                    </div>
                    {{ $cmsSections['kefalonia_beaches_1']->title ?? 'In the area of Argostoli, one could visit:' }}
                </h3>


                @if (!empty($cmsSections['kefalonia_beaches_1']->text))
                            {!! $cmsSections['kefalonia_beaches_1']->text !!}
                @else
                  <ul class="list-none pl-5 text-gray-700">
                  <li class="flex items-center mb-4">
                      <div class="bg-primary-200 p-1 rounded-full mr-3">
                          <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                              viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                          </svg>
                      </div>
                      <span><strong>“Katavothres”,</strong> where an amazing geological phenomenon takes place. With the same opportunity, you can also visit the neighboring Lighthouse of “Agioi Theodoroi”.</span>
                  </li>
                  <li class="flex items-center mb-4">
                      <div class="bg-primary-200 p-1 rounded-full mr-3">
                          <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                          viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                      </svg>
                      </div>
                      <span>The lagoon of “Koutavos” (Nature reserve at the borders of the town).</span>
                  </li>
                  <li class="flex items-center mb-4">
                      <div class="bg-primary-200 p-1 rounded-full mr-3">
                          <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                          viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                      </svg>
                      </div>
                      <span>“The Bridge” (The stone bridge provides a pedestrian crossing that connects the sides of the gulf, aged more than 200 years old).</span>
                  </li>
                  <li class="flex items-center mb-4">
                      <div class="bg-primary-200 p-1 rounded-full mr-3">
                          <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                          viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                      </svg>
                      </div>
                      <span>The Archaeological Museum, the Folk Museum, the Library, the Botanical garden, the Garden of Napier, etc. (all located in town).</span>
                  </li>
                  <li class="flex items-center mb-4">
                      <div class="bg-primary-200 p-1 rounded-full mr-3">
                          <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                              viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                          </svg>
                      </div>
                      <span>The Castle of St. George (the old capital of the island) with a great history and an amazing view (6 km from Argostoli).</span>
                  </li>
                  <li class="flex items-center mb-4">
                      <div class="bg-primary-200 p-1 rounded-full mr-3">
                          <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                              viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                          </svg>
                      </div>
                      <span>The Mycenaean tombs in Mazarakata (6 km from Argostoli).</span>
                  </li>
                  <li class="flex items-center mb-4">
                      <div class="bg-primary-200 p-1 rounded-full mr-3">
                          <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                              viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                          </svg>
                      </div>
                      <span>The monastery of St. Gerasimos (patron saint of the island) (12 km from Argostoli).</span>
                  </li>
                  <li class="flex items-center mb-4">
                      <div class="bg-primary-200 p-1 rounded-full mr-3">
                          <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                              viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                          </svg>
                      </div>
                      <span>The National Park of Mount Aenos with the unique black pine trees (Abies Cephalonica) (35 km from Argostoli or 28 km from Sami).</span>
                  </li>
                  </ul>
                  <div class="space-y-4">
                      <p class="mt-4 text-gray-700">The visitor can enjoy swimming at one of the nearby beaches such as:</p>
                      <p>"Makris -Gialos", "Platis Gialos" in the Lassi area,</p>
                      <p> "Ammes", "Ai Helis", "Avithos", and "Spasmata" in the Svoronata area,</p>
                      <p> "Trapezaki", "Lourdas" to the south or "Agia Kyriaki" as the nearest to the north.</p>
                  </div>
                @endif
            </div>
            
            <div class="space-y-12">
            <!-- Area B - Poros/Skala -->
                <div class="bg-white/70 backdrop-blur-md border border-white/30 rounded-2xl p-8 shadow-xl font-lato">
                    <!-- Heading with Icon -->
                    <div class="flex items-center mb-4">
                        <div class="bg-primary-200 p-1 rounded-full mr-3">
                            <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 2C8.134 2 5 5.134 5 8c0 3.4 5 10 7 10s7-6.6 7-10c0-2.866-3.134-6-7-6zm0 8c-1.657 0-3-1.343-3-3s1.343-3 3-3 3 1.343 3 3-1.343 3-3 3z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold text-primary-500">{{ $cmsSections['kefalonia_beaches_2']->title ?? 'In the area of Poros/Skala, one could visit:' }}</h3>
                    </div>

                    <!-- List with Arrow Icon -->

                    @if (!empty($cmsSections['kefalonia_beaches_2']->text))
                            {!! $cmsSections['kefalonia_beaches_2']->text !!}
                    @else
                      <ul class="list-none pl-5 text-gray-700 space-y-4">
                          <li class="flex items-center mb-2">
                              <div class="bg-primary-200 p-1 rounded-full mr-3">
                                  <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                      viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                                  </svg>
                              </div>
                              The ancient Mycenaean tomb in Tzanata (2 km. from Poros)
                          </li>
                          <li class="flex items-center mb-2">
                              <div class="bg-primary-200 p-1 rounded-full mr-3">
                                  <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                      viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                                  </svg>
                              </div>
                              The ancient Roman Villa in Skala
                          </li>
                          <li class="flex items-center mb-2">
                              <div class="bg-primary-200 p-1 rounded-full mr-3">
                                  <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                      viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                                  </svg>
                              </div>
                              The pre-earthquake settlement in Old Skala (2 km. from Skala)
                          </li>
                          <li class="flex items-center mb-2">
                              <div class="bg-primary-200 p-1 rounded-full mr-3">
                                  <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                      viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                                  </svg>
                              </div>
                              The church of the Virgin Mary (Fidousa) with the little snakes, in Markopoulo (12 km. from Skala or Poros or 28 km from Argostoli)
                          </li>
                      </ul>

                      <!-- Additional Information -->
                      <p class="mt-4 text-gray-700">The visitor can enjoy swimming at one of the nearby beaches such as Skala, Katelios, Poros, Limenia, Potamakia, and more.</p>
                      <p class="mt-2 text-gray-700">The beaches of “Skala”, “Katelios”, “Poros”, "Limenia", "Potamakia", "Mounda" (the last two neighboring beaches are also known as the “Turtle Beach” because the turtles “Caretta-Caretta” lay their eggs in the sand here, every year during June).</p>
                    @endif
                  </div>

                <!-- Area D - Northern Kefalonia -->
                <div class="bg-white/70 backdrop-blur-md border border-white/30 rounded-2xl p-8 shadow-xl">
                    <h3 class="text-2xl font-semibold text-primary-500 mb-4">{{ $cmsSections['kefalonia_beaches_3']->title ?? 'In Northern Kefalonia, one could visit:' }}</h3>
                    
                    @if (!empty($cmsSections['kefalonia_beaches_3']->text))
                      {!! $cmsSections['kefalonia_beaches_3']->text !!}
                    @else
                      <ul class="list-disc pl-5 text-gray-700 space-y-4 font-lato">
                          <li class="flex items-center">
                              <div class="bg-primary-200 p-1 rounded-full mr-3">
                                  <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                      viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                                  </svg>
                              </div>
                              The cosmopolitan picturesque Fiscardo, a traditional village that survived the devastating earthquake of 1953.
                          </li>
                          <li class="flex items-center">
                              <div class="bg-primary-200 p-1 rounded-full mr-3">
                                  <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                      viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                                  </svg>
                              </div>
                              The traditional and enchanting village of Assos and its Venetian castle.
                          </li>
                      </ul>
                      <p class="mt-4 text-gray-700 font-lato">The visitor can enjoy swimming at one of the nearby beaches such as:</p>
                      <p class="mt-2 text-gray-700 font-lato"> Emplisi, Dafnoudi, Foki, Agia Jerousalem, and Assos beach.</p>
                    @endif
                </div>
            </div>
        </div>
    
        <!-- Additional Highlighted Areas -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mt-12">
    
            <!-- Area C - Sami/Agia Efimia -->
            <div class="bg-white/70 backdrop-blur-md border border-white/30 rounded-2xl p-8 shadow-xl font-lato">
                <h3 class="text-2xl font-semibold text-primary-500 mb-4">{{ $cmsSections['kefalonia_beaches_4']->title ?? 'In Sami/Agia Efimia and surrounding area one could visit:' }}</h3>
                @if (!empty($cmsSections['kefalonia_beaches_4']->text))
                  {!! $cmsSections['kefalonia_beaches_4']->text !!}
                @else
                  <ul class="list-disc pl-5 text-gray-700 space-y-4">
                      <li class="flex items-center">
                          <div class="bg-primary-200 p-1 rounded-full mr-3">
                              <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                  viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                              </svg>
                          </div>
                          The famous Underground Lake of “Melissani” (on the outskirts of Karavomylos village just 2 km from Sami)
                      </li>
                      <li class="flex items-center">
                          <div class="bg-primary-200 p-1 rounded-full mr-3">
                              <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                  viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                              </svg>
                          </div>
                          The imposing Cave “Drogarati” (3 km from Sami to the south)
                      </li>
                      <li class="flex items-center">
                          <div class="bg-primary-200 p-1 rounded-full mr-3">
                              <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                  viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                              </svg>
                          </div>
                          The Acropolis of the Ancient Sami and the ruins of the monastery of “Agioi Fanentes” (3 km from Sami to the east)
                      </li>
                      <li class="flex items-center">
                          <div class="bg-primary-200 p-1 rounded-full mr-3">
                              <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                  viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                              </svg>
                          </div>
                          The famous “Myrtos Beach” (8 km from Agia Efimia) for incredible photos
                      </li>
                  </ul>
                  <div class="mt-4 text-gray-700 space-y-2">
                      <p>The visitor can enjoy swimming at one of the nearby beaches such as,</p>
                      <p><b> Myrtos Beach</b>, the most beautiful and famous beach of the island,</p>
                      <p><b>Antisamos</b> a unique beach near Sami (3km to the east) or at</p>
                      <p> Sami Beach,Karavomilos beach, Agia Paraskevi Beach, Agia Efimia, etc.</p>
                  </div>
                @endif
            </div>


            <!-- Area E - Lixouri -->
            <div class="bg-white/70 backdrop-blur-md border border-white/30 rounded-2xl p-8 shadow-xl font-lato">
                <h3 class="text-2xl font-semibold text-primary-500 mb-4">{{ $cmsSections['kefalonia_beaches_5']->title ?? 'In Lixouri area and the peninsula of Paliki:' }}</h3>
                @if (!empty($cmsSections['kefalonia_beaches_5']->text))
                  {!! $cmsSections['kefalonia_beaches_5']->text !!}
                @else
                  <ul class="list-disc pl-5 text-gray-700 space-y-4">
                      <li class="flex items-center">
                          <div class="bg-primary-200 p-1 rounded-full mr-3">
                              <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                  viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                              </svg>
                          </div>
                          The Iakovatos Library in the town of Lixouri.
                      </li>
                      <li class="flex items-center">
                          <div class="bg-primary-200 p-1 rounded-full mr-3">
                              <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                  viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                              </svg>
                          </div>
                          The Monastery of Kipouria, at a breathtaking location at the western part of the island. (15 km from Lixouri)
                      </li>
                      <li class="flex items-center">
                          <div class="bg-primary-200 p-1 rounded-full mr-3">
                              <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                  viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                              </svg>
                          </div>
                          The Monastery of Koronato (5 km from Lixouri)
                      </li>
                      <li class="flex items-center">
                          <div class="bg-primary-200 p-1 rounded-full mr-3">
                              <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                  viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 19l7-7-7-7" />
                              </svg>
                          </div>
                          The famous “Kounopetra” (also known as the “moving rock”) (14 km from Lixouri)
                      </li>
                  </ul>
                  <div class="mt-4 text-gray-700 space-y-2">
                      <p>The visitor can enjoy swimming at one of the nearby beaches like</p>
                      <p><b>Lepeda</b> (3 km from Lixouri),</p>  
                      <p><b>Xi Beach</b> (famous for the red colour sand) (11 km from Lixouri),</p>
                      <p><b>Megas Lakkos</b> (10 km from Lixouri),</p>
                      <p><b>Petani Beach</b> which is probably the most beautiful beach in this area (about 18 km from Lixouri),</p>
                      <p><b>Porto Atheras</b> a picturesque beach about 20 km to the north of Lixouri,</p> 
                      <p><b>Platia Ammos</b> For the more adventurous and those who have strength or can combine walking and climbing to and from the beach. (near Kipouria Monastery)</p>
                  </div>
                @endif
            </div>

        </div>
    
    </div>
  </section>
  
  

    <!-- Cuisine Section -->
    <section id="cuisine" class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-14">
                <h2 class="text-4xl font-extrabold text-primary-500 relative inline-block font-lato">
                  {{ $cmsSections['kefalonia_cuisine']->title ?? 'Traditional Cuisine' }}
                  <span class="block w-24 h-1 bg-primary-500 mx-auto mt-2 rounded-full"></span>
                </h2>
              </div>
            
            <!-- Cuisine Content -->
            <div class="grid md:grid-cols-2 gap-8 items-center font-lato">
                <!-- Text Content -->
                <div class="text-gray-700 text-lg space-y-5">
                  @if (!empty($cmsSections['kefalonia_cuisine']->text))
                    {!! $cmsSections['kefalonia_cuisine']->text !!}
                  @else
                    <div class="text-center md:text-left font-lato">
                        <p class="text-lg text-gray-700 mb-6">
                            In Kefalonia, one can enjoy the traditional Greek cuisine and also gourmet dishes from the International cuisine.
                        </p>
                        
                        <p class="text-lg text-gray-700 mb-6">
                            Before anyone leaves the island we suggest to taste the “Kefalonian meat-pie” and drink “Robola” (the famous Kefalonian wine). Also take with you "Mantoles" and "Mantolato" (Traditional Kefalonian sweets).
                        </p>
                    </div>
                  @endif
                </div>
                <!-- Image -->
                <div class="relative">
                    <img src="{{ $cmsSections['kefalonia_cuisine']->picture ? asset('storage/' . $cmsSections['kefalonia_cuisine']->picture) : asset('/images/cover_dining_inner.jpg') }}" alt="Kefalonian Cuisine" class="rounded-xl shadow-lg w-full object-cover">
                    <div class="absolute inset-0 bg-primary-100 opacity-25 rounded-xl"></div>
                </div>
            </div>
        </div>
    </section>


    <!-- Travel Information Section -->
    <section id="travel" class="py-16 bg-[#EFF6FF]">
        <div class="container mx-auto px-6 font-lato">
            <!-- Section Title -->
            <div class="text-center mb-14">
                <h2 class="text-4xl font-extrabold text-primary-500 relative inline-block font-lato">
                  {{ $cmsSections['kefalonia_get_to_kefalonia']->title ?? 'How to get to Kefalonia' }}
                <span class="block w-24 h-1 bg-primary-500 mx-auto mt-2 rounded-full"></span>
                </h2>
            </div>
            
            <!-- Travel Options List -->
            @if (!empty($cmsSections['kefalonia_get_to_kefalonia']->text))
            {!! nl2br($cmsSections['kefalonia_get_to_kefalonia']->text) !!}
            @else
            <div class="space-y-4">
                <!-- Travel Option 1: By Plane -->
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0 text-blue-600 bg-white p-3 rounded-full shadow-md">
                        <i class="fas fa-plane fa-lg"></i>
                    </div>
                    <p class="text-lg text-gray-600">By Plane: Kefalonia has an international airport with regular flights.</p>
                </div>

                <!-- Travel Option 2: By Boat -->
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0 text-blue-600 bg-white p-3 rounded-full shadow-md">
                        <i class="fas fa-ship fa-lg"></i>
                    </div>
                    <p class="text-lg text-gray-600">By Boat: Ferries are available from various ports in Greece.</p>
                </div>
            </div>
            @endif
        </div>
    </section>



<!-- Alpine.js -->
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<!-- Gallery Section -->
<section class="py-16 bg-gray-50">
  <div class="container mx-auto px-6">
    <div
      x-data="gallerySlider()"
      x-init="startAutoplay(); updateItemsPerView(); window.addEventListener('resize', updateItemsPerView);"
      class="relative px-4 md:px-12"
    >
      <!-- Slider -->
      <div class="overflow-hidden w-full">
        <div
          class="flex transition-transform duration-700 ease-in-out"
          :style="`transform: translateX(-${currentIndex * (100 / itemsPerView)}%); width: ${images.length * (100 / itemsPerView)}%;`"
        >
          <template x-for="(image, index) in images" :key="index">
            <div
              class="flex-shrink-0 px-2 transform transition-all duration-500 hover:scale-105 hover:shadow-2xl rounded-lg"
              :style="`width: ${100 / itemsPerView}%`"
            >
              <img
                :src="image"
                class="w-full h-64 object-cover rounded-lg shadow-md transition-transform duration-500"
              />
            </div>
          </template>
        </div>
      </div>

      <!-- Controls -->
      <button
        @click="prev()"
        class="absolute top-1/2 -left-6 transform -translate-y-1/2 bg-gradient-to-r from-blue-500 to-blue-700 text-white w-10 h-10 rounded-full flex items-center justify-center shadow-xl hover:from-blue-600 hover:to-blue-800 transition"
      >
        ‹
      </button>
      <button
        @click="next()"
        class="absolute top-1/2 -right-6 transform -translate-y-1/2 bg-gradient-to-r from-blue-500 to-blue-700 text-white w-10 h-10 rounded-full flex items-center justify-center shadow-xl hover:from-blue-600 hover:to-blue-800 transition"
      >
        ›
      </button>
    </div>
  </div>
</section>

<script>
  function gallerySlider() {
    return {
      currentIndex: 0,
      itemsPerView: 8,
      autoplayInterval: null,
      images: [
            '{{ asset('/images/2b.jpg') }}',
            '{{ asset('/images/12.jpg') }}',
            '{{ asset('/images/45.jpg') }}',
            '{{ asset('/images/b6.jpg') }}',
            '{{ asset('/images/87.jpg') }}',
            '{{ asset('/images/gallery1.jpg') }}',
            '{{ asset('/images/gallery2.jpg') }}',
            '{{ asset('/images/gallery3.jpeg') }}',
            '{{ asset('/images/gallery4.jpg') }}',
            '{{ asset('/images/2b.jpg') }}',
            '{{ asset('/images/12.jpg') }}'
        ],
      updateItemsPerView() {
        this.itemsPerView = window.innerWidth < 768 ? 2 : 8;
        this.currentIndex = 0; // Reset to start to avoid overflow issues
      },
      next() {
        if (this.currentIndex < this.images.length - this.itemsPerView) {
          this.currentIndex++;
        } else {
          this.currentIndex = 0;
        }
      },
      prev() {
        if (this.currentIndex > 0) {
          this.currentIndex--;
        } else {
          this.currentIndex = this.images.length - this.itemsPerView;
        }
      },
      startAutoplay() {
        this.autoplayInterval = setInterval(() => {
          this.next();
        }, 3000);
      }
    };
  }
</script>


<style>
  .gallery-image:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
  }

  .image-caption {
    color: #333;
    font-size: 1.1rem;
    margin-top: 8px;
    transition: color 0.3s;
  }

  .gallery-image:hover .image-caption {
    color: #1d4ed8;
  }
</style>



@endsection
