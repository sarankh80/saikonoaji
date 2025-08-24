<!DOCTYPE html>
<html lang="km">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Saikonoaji</title>
    <link rel="icon" href="image/faicon.ico" />
    <!-- Tailwind CSS CDN -->
    <script src="js/style.js"></script>
    <!-- Google Fonts - Inter -->
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;700&display=swap"
      rel="stylesheet"
    />

    <style>
      body {
        font-family: "Inter", "Battambang", sans-serif;
        /* ...rest of your styles */
      }
      .font-khmer {
        font-family: "Battambang", "Inter", sans-serif;
      }
    </style>
    <style>
      body {
        font-family: "Inter", sans-serif;
        background-color: #f3f4f6; /* Light gray background */
      }
      /* Custom styles for the slider */
      .mySlides {
        display: none; /* Hide slides by default */
      }
      .dot {
        cursor: pointer;
        height: 15px;
        width: 15px;
        margin: 0 4px;
        background-color: #bbb;
        border-radius: 50%;
        display: inline-block;
        transition: background-color 0.6s ease;
      }
      .active-dot,
      .dot:hover {
        background-color: #717171;
      }
      /* Smooth scrolling for navigation */
      html {
        scroll-behavior: smooth;
      }

      /* Mobile menu specific styles */
      .mobile-menu-hidden {
        display: none;
      }
      @media (min-width: 768px) {
        /* md breakpoint for Tailwind */
        .mobile-menu-hidden {
          display: flex !important; /* Always show on desktop */
        }
      }
    </style>
  </head>
  <body class="flex flex-col min-h-screen">
    <!-- Header -->
    <!-- <header
      class="from-blue-600 to-blue-800 text-white p-6 shadow-lg rounded-b-xl sticky top-0 z-50"
    >
      <div
        class="container mx-auto flex flex-col md:flex-row items-center justify-between"
      >
       
        < <h1 class="text-3xl font-bold mb-2 md:mb-0">saikonoaji</h1> -->

    <!-- <button
          id="mobile-menu-button"
          class="md:hidden text-white focus:outline-none"
        >
          <svg
            class="w-8 h-8"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16"
            ></path>
          </svg>
        </button>

        <nav
          id="main-nav"
          class="mobile-menu-hidden w-full md:w-auto mt-4 md:mt-0"
        >
          <ul
            class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-4 text-lg items-center"
          >
            <li>
              <a
                href="#home"
                class="hover:text-blue-200 transition duration-300 block py-2 px-4 rounded-lg md:inline-block"
                >ទំព័រដើម</a
              >
            </li>
            <li>
              <a
                href="#products"
                class="hover:text-blue-200 transition duration-300 block py-2 px-4 rounded-lg md:inline-block"
                >ផលិតផល</a
              >
            </li>
            <li>
              <a
                href="#about"
                class="hover:text-blue-200 transition duration-300 block py-2 px-4 rounded-lg md:inline-block"
                >អំពីពួកយើង</a
              >
            </li>
          </ul>
        </nav> 
      </div>
    </header> -->

    <!-- Main Content -->
    <main class="flex-grow">
      <div
        style="
          padding-top: 20px;
          text-align: center;
          margin: 0 auto;
          width: 200px;
        "
      >
        <img src="image/logo.svg" alt="" class="w-100" />
      </div>
      <!-- Product Listing Section -->
      <section
        id="products"
        class="bg-white p-8 rounded-xl shadow-xl max-w-6xl mx-auto my-12"
      >
        <h2
          class="text-4xl font-extrabold text-center text-gray-800 mb-10 font-khmer"
        >
          ផលិតផលរបស់យើង
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Product Card 1 -->
          <div
            class="bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 cursor-pointer"
            data-product-id="msg-500g"
          >
            <img
              src="image/MSG 250g back mockups.jpg"
              alt="ប៊ីចេង 500g"
              class="w-full h-80 object-cover"
            />
            <div class="p-5">
              <h3 class="text-2xl font-bold text-gray-900 mb-2 font-khmer">
                ប៊ីចេង 250g
              </h3>
              <p class="text-gray-700 text-base mb-4 font-khmer">
                ប៊ីចេងកញ្ចប់តូច ល្អសម្រាប់ប្រើប្រាស់ប្រចាំថ្ងៃក្នុងគ្រួសារ។
              </p>
              <!-- <div class="flex items-center justify-between mb-4">
                <span class="text-3xl font-extrabold text-green-600"
                  >$5.99</span
                >
                <span class="text-lg text-gray-500 line-through">$7.50</span>
              </div>
              <button
                class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow-md transition-all duration-300"
              >
                បន្ថែមទៅរទេះ
              </button> -->
            </div>
          </div>

          <!-- Product Card 2 -->
          <div
            class="bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 cursor-pointer"
            data-product-id="msg-1kg"
          >
            <img
              src="image/MSG 500g back mockups.jpg"
              alt="ប៊ីចេង 1Kg"
              class="w-full h-80 object-cover"
            />
            <div class="p-5">
              <h3 class="text-2xl font-bold text-gray-900 mb-2 font-khmer">
                ប៊ីចេង 500g
              </h3>
              <p class="text-gray-700 text-base mb-4 font-khmer">
                ទំហំសន្សំសំចៃ ល្អសម្រាប់អ្នកដែលប្រើប្រាស់ច្រើន។
              </p>
              <!-- <div class="flex items-center justify-between mb-4">
                <span class="text-3xl font-extrabold text-green-600"
                  >$9.99</span
                >
                <span class="text-lg text-gray-500 line-through">$12.00</span>
              </div>
              <button
                class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow-md transition-all duration-300"
              >
                បន្ថែមទៅរទេះ
              </button> -->
            </div>
          </div>

          <!-- Product Card 3 -->
          <div
            class="bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 cursor-pointer"
            data-product-id="msg-bulk"
          >
            <img
              src="image/white rice bag 25 kg.jpg"
              alt="ប៊ីចេង លក់ដុំ"
              class="w-full h-80 object-cover"
            />
            <div class="p-5">
              <h3 class="text-2xl font-bold text-gray-900 mb-2 font-khmer">
                ប៊ីចេង លក់ដុំ
              </h3>
              <p class="text-gray-700 text-base mb-4 font-khmer">
                សម្រាប់អាជីវកម្ម ឬភោជនីយដ្ឋាន ក្នុងតម្លៃពិសេស។
              </p>
              <!-- <div class="flex items-center justify-between mb-4">
                <span class="text-3xl font-extrabold text-green-600"
                  >$45.00</span
                >
                <span class="text-lg text-gray-500 line-through">$50.00</span>
              </div>
              <button
                class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow-md transition-all duration-300"
              >
                បន្ថែមទៅរទេះ
              </button> -->
            </div>
          </div>
        </div>
      </section>

      <!-- About Us Section -->
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white p-6 mt-8 rounded-t-xl">
      <div class="container mx-auto text-center text-gray-300">
        <p class="font-khmer">&copy; រក្សាសិទ្ធិគ្រប់យ៉ាង។</p>
        <p class="mt-2 font-khmer">ទំនាក់ទំនង: info@saikonoaji.com</p>
      </div>
    </footer>

    <!-- Product Detail Modal (Popup) -->
    <div
      id="product-detail-modal"
      class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4 z-50"
    >
      <div
        class="bg-white rounded-xl shadow-2xl p-6 w-full max-w-xl max-h-[90vh] overflow-y-auto relative transform transition-all duration-300 scale-95 opacity-0"
      >
        <!-- Close button -->
        <button
          class="absolute top-4 right-4 text-gray-500 hover:text-gray-800 text-3xl font-bold"
          onclick="hideProductDetail()"
        >
          &times;
        </button>
        <div class="flex flex-col md:flex-row items-center md:space-x-6">
          <!-- Modal Product Image -->
          <div class="md:w-1/2 mb-6 md:mb-0">
            <img
              id="modal-product-image"
              src=""
              alt="Product Image"
              class="rounded-lg shadow-md w-full h-auto object-cover"
            />
          </div>
          <!-- Modal Product Details -->
          <div class="md:w-1/2 text-center md:text-left">
            <h3
              id="modal-product-name"
              class="text-3xl font-bold text-gray-900 mb-4"
            ></h3>
            <p
              id="modal-product-description"
              class="text-gray-700 text-lg leading-relaxed mb-6"
            ></p>
            <div class="flex items-center justify-center md:justify-start mb-6">
              <span
                id="modal-product-price"
                class="text-5xl font-extrabold text-green-600 mr-3"
              ></span>
              <span
                id="modal-original-price"
                class="text-xl text-gray-500 line-through"
              ></span>
            </div>
            <button
              class="bg-green-500 hover:bg-green-700 text-white font-bold py-4 px-8 rounded-full shadow-lg transform transition-transform duration-300 hover:scale-105 active:scale-95 focus:outline-none focus:ring-4 focus:ring-green-300"
            >
              បន្ថែមទៅរទេះ
            </button>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
