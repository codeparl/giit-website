<x-page page="academic">
  <!-- Load Animate.css for scroll animations -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
  />

  <style>
    /* Custom floating animation */
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }
    .animate-float {
      animation: float 6s ease-in-out infinite;
    }
    .bg-hero-gradient {
      background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 50%, #06b6d4 100%);
    }
    .wave-bg {
      background: url('https://assets.website-files.com/62d4a5d4f8b3cf646c475c4b/62d4a5d4f8b3cf3d0d475d7c_wave-bg.svg') no-repeat bottom;
      background-size: 100% 80px;
      background-position: bottom;
    }
  </style>

  <div class="font-sans antialiased text-gray-800">
    <!-- Main Content -->
    <div class="container mx-auto px-6 py-16 -mt-10 relative z-20">

      <!-- Degree Programs -->
      <section class="mb-20">
        <div class="text-center mb-12">
          <h2 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-indigo-700 bg-clip-text text-transparent">
            Degree Programmes
          </h2>
          <p class="text-lg text-gray-600 mt-4">Start with a strong foundation or advance your expertise.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-10">
          <!-- Undergraduate -->
          <div class="bg-white/80 backdrop-blur-sm p-8 rounded-2xl shadow-xl border border-white/30 transform hover:scale-105 transition-all duration-300 animate__animated animate__fadeInLeft">
            <div class="flex items-center mb-5">
              <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full font-semibold text-lg">🎓 Undergraduate</div>
            </div>
            <ul class="space-y-3 text-gray-700">
              @foreach(['Bachelor of Science in Computer Science', 'Bachelor of Business Administration', 'Bachelor of Arts in Education', 'Bachelor of Engineering'] as $prog)
                <li class="flex items-center gap-3">
                  <i class="fas fa-check text-green-500"></i> {{ $prog }}
                </li>
              @endforeach
            </ul>
          </div>

          <!-- Postgraduate -->
          <div class="bg-white/80 backdrop-blur-sm p-8 rounded-2xl shadow-xl border border-white/30 transform hover:scale-105 transition-all duration-300 animate__animated animate__fadeInRight">
            <div class="flex items-center mb-5">
              <div class="bg-purple-100 text-purple-800 px-4 py-2 rounded-full font-semibold text-lg">📈 Postgraduate</div>
            </div>
            <ul class="space-y-3 text-gray-700">
              @foreach(['Master of Science in Data Analytics', 'Master of Business Administration', 'PhD in Educational Leadership', 'Master of Public Health'] as $prog)
                <li class="flex items-center gap-3">
                  <i class="fas fa-check text-green-500"></i> {{ $prog }}
                </li>
              @endforeach
            </ul>
          </div>
        </div>
      </section>

      <!-- Diploma Programs -->
      <section class="mb-20">
        <div class="text-center mb-12">
          <h2 class="text-4xl font-bold bg-gradient-to-r from-indigo-600 to-purple-700 bg-clip-text text-transparent">
            Diploma Programmes
          </h2>
          <p class="text-lg text-gray-600 mt-4">Fast-track your career with professional diplomas.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
          @foreach([
            ['title' => 'Diploma in IT', 'desc' => '2-year professional diploma in Information Technology', 'color' => 'blue'],
            ['title' => 'Diploma in Business', 'desc' => 'Comprehensive business management training', 'color' => 'emerald'],
            ['title' => 'Diploma in Health Sciences', 'desc' => 'Foundation for healthcare careers', 'color' => 'rose']
          ] as $index => $diploma)
            <div class="bg-gradient-to-br from-{{ $diploma['color'] }}-50 to-white p-6 rounded-2xl shadow-lg border border-{{ $diploma['color'] }}-100 hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 animate__animated animate__fadeInUp" style="animation-delay: {{ 0.3 + $index * 0.2 }}s">
              <h3 class="text-xl font-bold text-{{ $diploma['color'] }}-800">{{ $diploma['title'] }}</h3>
              <p class="text-gray-600 mt-2 text-sm leading-relaxed">{{ $diploma['desc'] }}</p>
            </div>
          @endforeach
        </div>
      </section>

      <!-- Certificate Programs -->
      <section class="mb-20 text-center">
        <h2 class="text-4xl font-bold bg-gradient-to-r from-teal-600 to-cyan-700 bg-clip-text text-transparent mb-6">
          Certificate Programmes
        </h2>
        <p class="text-lg text-gray-600 mb-8">Short-term, high-impact courses to boost your skills.</p>
        <div class="flex flex-wrap justify-center gap-4">
          @foreach(['Web Development', 'Digital Marketing', 'Graphic Design', 'Project Management', 'Cybersecurity', 'AI Fundamentals', 'UX/UI Design', 'Data Science'] as $cert)
            <span class="px-5 py-3 bg-gradient-to-r from-teal-400 to-cyan-500 text-white font-semibold rounded-full shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-200 animate__animated animate__bounceIn">
              {{ $cert }}
            </span>
          @endforeach
        </div>
      </section>

      <!-- Bridging Course -->
      <section class="mb-20 bg-gradient-to-r from-blue-50 to-indigo-50 p-8 rounded-2xl border border-blue-200 text-center animate__animated animate__fadeIn">
        <h2 class="text-3xl font-bold text-blue-800 flex justify-center items-center gap-3 mb-4">
          <i class="fas fa-exchange-alt"></i> Bridging Course (HEC)
        </h2>
        <p class="text-blue-700 text-lg mb-6 max-w-2xl mx-auto">
          Our HEC-recognized bridging courses help students meet requirements for advanced programs.
        </p>
        <button class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-full shadow-lg hover:shadow-xl transform transition-all duration-200 animate-pulse">
          View Bridging Courses
        </button>
      </section>

      <!-- Schedules Grid -->
      <section class="mb-20">
        <h2 class="text-4xl font-bold text-center mb-12 bg-gradient-to-r from-gray-700 to-gray-900 bg-clip-text text-transparent">
          Flexible Schedules
        </h2>
        <div class="grid md:grid-cols-2 gap-10">
          <!-- Holiday Schedule -->
          <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-shadow duration-300 animate__animated animate__fadeInLeft">
            <h3 class="text-2xl font-bold text-orange-700 flex items-center gap-3 mb-4">
              <i class="far fa-calendar-alt"></i> Holiday/In-service
            </h3>
            <p class="text-gray-600 mb-4">Perfect for professionals and seasonal learners.</p>
            <div class="bg-orange-100 text-orange-800 px-4 py-2 rounded-lg font-medium inline-block">
              Next session: June 15 – July 10, 2023
            </div>
          </div>

          <!-- Weekend Schedule -->
          <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-shadow duration-300 animate__animated animate__fadeInRight">
            <h3 class="text-2xl font-bold text-green-700 flex items-center gap-3 mb-4">
              <i class="fas fa-calendar-week"></i> Weekend Classes
            </h3>
            <p class="text-gray-600 mb-4">Designed for working professionals.</p>
            <ul class="space-y-2 text-gray-700">
              <li>📅 Saturdays: 9AM – 4PM</li>
              <li>📅 Sundays: 10AM – 2PM</li>
            </ul>
          </div>
        </div>
      </section>

      <!-- Day & Evening Table -->
      <section class="mb-20 bg-white shadow-xl rounded-2xl overflow-hidden animate__animated animate__fadeInUp">
        <div class="bg-gradient-to-r from-gray-800 to-gray-900 px-6 py-5">
          <h2 class="text-2xl font-bold text-white flex items-center gap-3">
            <i class="far fa-clock"></i> Day and Evening Schedules
          </h2>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left">
            <thead class="bg-gray-100">
              <tr>
                <th class="py-4 px-6 font-semibold text-gray-800">Program</th>
                <th class="py-4 px-6 font-semibold text-green-700">Day Time</th>
                <th class="py-4 px-6 font-semibold text-blue-700">Evening Time</th>
              </tr>
            </thead>
            <tbody class="divide-y">
              <tr class="hover:bg-gray-50 transition-colors">
                <td class="py-4 px-6 font-medium">Computer Science</td>
                <td class="py-4 px-6 text-green-600">8:00 AM – 3:00 PM</td>
                <td class="py-4 px-6 text-blue-600">5:00 PM – 9:00 PM</td>
              </tr>
              <tr class="hover:bg-gray-50 transition-colors">
                <td class="py-4 px-6 font-medium">Business Administration</td>
                <td class="py-4 px-6 text-green-600">9:00 AM – 2:00 PM</td>
                <td class="py-4 px-6 text-blue-600">4:00 PM – 8:00 PM</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Distance Learning -->
      <section class="mb-16 text-center">
        <h2 class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent mb-6">
          Distance Learning
        </h2>
        <p class="text-lg text-gray-600 mb-10">Learn anytime, anywhere with our digital platforms.</p>

        <div class="grid md:grid-cols-2 gap-10">
          <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-8 rounded-2xl shadow-lg border border-purple-200 animate__animated animate__fadeInLeft">
            <h3 class="text-2xl font-bold text-purple-800 mb-4">🌐 Online Programs</h3>
            <ul class="text-gray-700 space-y-2 text-left max-w-sm mx-auto">
              <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Fully accredited</li>
              <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> 24/7 access</li>
              <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Live tutorials</li>
            </ul>
          </div>

          <div class="bg-gradient-to-br from-blue-50 to-teal-50 p-8 rounded-2xl shadow-lg border border-blue-200 flex flex-col justify-center animate__animated animate__fadeInRight">
            <h3 class="text-2xl font-bold text-blue-800 mb-4">🔁 Hybrid Learning</h3>
            <p class="text-gray-600 mb-5">Blend online and in-person for maximum flexibility.</p>
            <button class="px-6 py-3 bg-gradient-to-r from-teal-500 to-blue-600 hover:from-teal-600 hover:to-blue-700 text-white font-bold rounded-full shadow transition-all duration-200 self-center">
              Explore Options
            </button>
          </div>
        </div>
      </section>

    </div>

    <!-- Floating Icons -->
    <div class="fixed bottom-10 right-10 space-y-4 text-2xl opacity-30">
      <i class="fas fa-book-open animate-float"></i>
      <i class="fas fa-chalkboard-teacher animate-float" style="animation-delay: 1s"></i>
      <i class="fas fa-laptop-code animate-float" style="animation-delay: 2s"></i>
    </div>

  </div>

  <!-- Font Awesome + Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</x-page>
