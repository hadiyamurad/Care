<?php
session_start();
if(!(isset($_SESSION['user-email']))){
    header('location: ../../login/pages/login.php');
    exit();
};
$title = "AI Health Assistant - Care Group";
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?php echo $title ?></title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link rel="icon" type="image/svg+xml" href="../../Assets/logo/care-logo.svg">

  <!-- font awesome cdn -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">


  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../assets/css/main.css" rel="stylesheet">

  <link rel="stylesheet" href="chatbot.css">

  <style>
    .search-for input,
    .search-for select {
      transition: all ease 0.3;
      padding: 10px 20px;
    }

    .search-for input:focus,
    .search-for select:focus {
      box-shadow: none;
      outline: none;
      border: 1px solid #29ACC5;
    }

    .logo-svg {
      height: 80px;
      width: auto;
      margin-right: 10px;
      display: inline-block;
    }
  </style>
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div
      class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="../pages/index.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="40" height="40">
          <defs>
            <linearGradient id="pulseGrad" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#29ACC5" />
              <stop offset="100%" stop-color="#0072FF" />
            </linearGradient>
          </defs>
          <circle cx="256" cy="256" r="200" fill="none" stroke="url(#pulseGrad)" stroke-width="20" />
          <path d="M120 256h80l32-64 48 128 32-64h80" fill="none" stroke="url(#pulseGrad)" stroke-width="18"
            stroke-linecap="round" stroke-linejoin="round" />
        </svg>

        <h1 class="sitename">Care Group</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="../pages/index.php"
              class="<?php echo $current_page == '../pages/index.php' ? 'active' : ''; ?>">Home</a>
          </li>
          <li><a href="chatbot.php" class="<?php echo $current_page == 'chatbot.php' ? 'active' : ''; ?>">AI</a>
          </li>
          <li><a href="../pages/about.php"
              class="<?php echo $current_page == '../pages/about.php' ? 'active' : ''; ?>">About</a></li>
          <li><a href="../pages/departments.php"
              class="<?php echo $current_page == '../pages/departments.php' ? 'active' : ''; ?>">Departments</a>
          </li>
          <li><a href="../pages/diseases.php"
              class="<?php echo $current_page == '../pages/diseases.php' ? 'active' : ''; ?>">Diseases</a>
          </li>
          <li><a href="../pages/doctors.php"
              class="<?php echo $current_page == '../pages/doctors.php' ? 'active' : ''; ?>">Doctors</a>
          </li>
          <li><a href="../pages/news.php"
              class="<?php echo $current_page == '../pages/news.php' ? 'active' : ''; ?>">News</a>
          </li>
          <li><a href="../pages/contact.php"
              class="<?php echo $current_page == '../pages/contact.php' ? 'active' : ''; ?>">Contact</a>
          </li>
          <li class="dropdown"><a href="#"><span>More Pages</span> <i
                class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="../pages/profile.php">My Profile</a></li>
              <li><a href="../pages/testimonials.php">Testimonials</a></li>
              <li><a href="../pages/faq.php">Frequently Asked Questions</a></li>
              <li><a href="../pages/terms.php">Terms & Conditions</a></li>
              <li><a href="../pages/privacy.php">Privacy Policy</a></li>
            </ul>
          </li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="../pages/appointment.php">Appointment</a>

    </div>
  </header>

  <main class="main">

    <body>
      <main class="chat-container">
        <header class="chat-header">
          <h1>Care — AI Health Assistant</h1>
          <p class="sub">Ask about diseases, symptoms, or anything health-related.</p>
        </header>

        <section id="messages" class="messages">
          <div class="model">
            <p>👋 Hi, I’m your AI assistant. How can I help you today?</p>
          </div>
        </section>

        <form id="chat-form" class="input-area" autocomplete="off">
          <input id="chat-input" type="text" placeholder="Type your message..." />
          <button type="submit "><i class="fa-regular fa-paper-plane"></i></button>
        </form>
      </main>

      <!-- Load Marked.js for Markdown support -->
      <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

      <script>
        const API_BASE = "http://localhost:9000/api/chat"; // Node backend URL

        const messagesEl = document.getElementById("messages");
        const form = document.getElementById("chat-form");
        const input = document.getElementById("chat-input");

        function appendMessage(role, text) {
          const wrapper = document.createElement("div");
          wrapper.className = role === "user" ? "user" : "model";

          if (role === "model") {
            wrapper.innerHTML = marked.parse(text);
          } else {
            const p = document.createElement("p");
            p.textContent = text;
            wrapper.appendChild(p);
          }

          messagesEl.appendChild(wrapper);
          messagesEl.scrollTop = messagesEl.scrollHeight;
        }

        form.addEventListener("submit", async (e) => {
          e.preventDefault();
          const prompt = input.value.trim();
          if (!prompt) return;
          appendMessage("user", prompt);
          input.value = "";

          const typing = document.createElement("div");
          typing.className = "model typing";
          typing.innerHTML = "<p>Typing...</p>";
          messagesEl.appendChild(typing);
          messagesEl.scrollTop = messagesEl.scrollHeight;

          try {
            const res = await fetch(API_BASE, {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify({ prompt })
            });
            const data = await res.json();
            typing.remove();
            if (res.ok) {
              appendMessage("model", data.output || "No response");
            } else {
              appendMessage("model", "Error: " + (data.error || res.statusText));
            }
          } catch (err) {
            typing.remove();
            appendMessage("model", "Network error: " + err.message);
          }
        });
      </script>

  </main>

  <footer id="footer" class="footer position-relative light-background">

    <div class="container footer-top">
      <div class="row gy-4">

        <!-- About -->
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.php" class="logo d-flex align-items-center">
            <span class="sitename">Care</span>
          </a>
          <div class="footer-contact pt-3">
            <p>Aptech Metro Stargate</p>
            <p>Karachi, Pakistan</p>
            <p class="mt-3"><strong>Phone:</strong> <span>+92 300 1234567</span></p>
            <p><strong>Email:</strong> <span>care.group321@gmail.com</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href="#"><i class="bi bi-twitter-x"></i></a>
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <!-- Useful Links -->
        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="../pages/index.php">Home</a></li>
            <li><a href="../pages/about.php">About Us</a></li>
            <li><a href="../pages/diseases.php">Disease</a></li>
            <li><a href="../pages/news.php">News</a></li>
            <li><a href="../pages/appointment.php">Appointment</a></li>
            <li><a href="../pages/contact.php">Contact</a></li>
          </ul>
        </div>

        <!-- Our Services -->
        <div class="col-lg-3 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li class="footer-text">Doctor Consultation</li>
            <li class="footer-text">Appointment Booking</li>
            <li class="footer-text">Emergency Care</li>
            <li class="footer-text">Health Checkups</li>
            <li class="footer-text">Patient Support</li>
          </ul>
        </div>

        <!-- Extra Info -->
        <div class="col-lg-3 col-md-3 footer-links">
          <h4>Why Choose Care?</h4>
          <ul>
            <li class="footer-text">Trusted &
              Verified Doctors</li>
            <li class="footer-text">Easy Online Booking</li>
            <li class="footer-text">24/7 Availability</li>
            <li class="footer-text">Secure & Private</li>
            <li class="footer-text">Patient-Centered Service</li>
          </ul>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Care</strong> <span>All Rights Reserved</span></p>
    </div>

  </footer>

  <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
  </a>

  <div id="preloader"></div>

  <style>
    .footer-text {
      color: color-mix(in srgb, var(--default-color), transparent 30%);
    }
  </style>

  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/vendor/php-email-form/validate.js"></script>
  <script src="../assets/vendor/aos/aos.js"></script>
  <script src="../assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="../assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="../assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="../assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="../assets/vendor/glightbox/js/glightbox.min.js"></script>

  <script src="../assets/js/main.js"></script>

</body>

</html>