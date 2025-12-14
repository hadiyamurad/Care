<?php 
session_start();
$title = 'Testimonials | Care';
include 'header.php'; 
?>
    <!-- Page Title -->
    <div class="page-title">
      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
            <li class="breadcrumb-item active current">Testimonials</li>
          </ol>
        </nav>
      </div>

      <div class="title-wrapper px-2">
        <h1>What Our Patients Say</h1>
        <p>Thousands of patients trust <strong>Care</strong> to find the right doctor, book appointments with ease, and receive the best healthcare experience. Here’s what they have to say.</p>
      </div>
    </div><!-- End Page Title -->

    <!-- Featured Testimonials Section -->
    <section id="featured-testimonials" class="featured-testimonials section light-background">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="testimonials-slider swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "slidesPerView": 1,
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "navigation": {
                "nextEl": ".swiper-button-next",
                "prevEl": ".swiper-button-prev"
              }
            }
          </script>

          <div class="swiper-wrapper">

            <!-- Featured Testimonial 1 -->
            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="row">
                  <div class="col-lg-8">
                    <h2>“Booking a doctor was never this easy!”</h2>
                    <p>
                      I was able to find a cardiologist in my city within minutes. The appointment booking process was so smooth, and I got reminders before my visit.
                    </p>
                    <p>
                      Care saved me a lot of time compared to calling clinics. I’ll definitely keep using it whenever I or my family need to see a doctor.
                    </p>
                    <div class="profile d-flex align-items-center">
                      <img src="../assets/img/person/person-m-7.webp" class="profile-img" alt="">
                      <div class="profile-info">
                        <h3>Saul Goodman</h3>
                        <span>Patient</span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 d-none d-lg-block">
                    <div class="featured-img-wrapper">
                      <img src="../assets/img/person/person-m-7.webp" class="featured-img" alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Testimonial Item -->

            <!-- Featured Testimonial 2 -->
            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="row">
                  <div class="col-lg-8">
                    <h2>“Trusted doctors at my fingertips”</h2>
                    <p>
                      I recently moved to a new city and didn’t know where to go for healthcare. Through Care, I easily found a verified gynecologist near me and booked a same-day appointment. 
                    </p>
                    <p>
                      The reviews from other patients helped me choose the right doctor. It felt reassuring to know I was in safe hands.
                    </p>
                    <div class="profile d-flex align-items-center">
                      <img src="../assets/img/person/person-f-8.webp" class="profile-img" alt="">
                      <div class="profile-info">
                        <h3>Sara Wilsson</h3>
                        <span>Patient</span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 d-none d-lg-block">
                    <div class="featured-img-wrapper">
                      <img src="../assets/img/person/person-f-8.webp" class="featured-img" alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Testimonial Item -->

            <!-- Featured Testimonial 3 -->
            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="row">
                  <div class="col-lg-8">
                    <h2>“Quick, simple and reliable”</h2>
                    <p>
                      I used Care to book an appointment with a dermatologist for my son. The platform showed all available time slots and even allowed me to reschedule when needed.
                    </p>
                    <p>
                      No long waiting calls or confusion – just straightforward healthcare booking. Highly recommended!
                    </p>
                    <div class="profile d-flex align-items-center">
                      <img src="../assets/img/person/person-m-9.webp" class="profile-img" alt="">
                      <div class="profile-info">
                        <h3>Matt Brandon</h3>
                        <span>Father & Care User</span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 d-none d-lg-block">
                    <div class="featured-img-wrapper">
                      <img src="../assets/img/person/person-m-9.webp" class="featured-img" alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Testimonial Item -->

          </div>

          <div class="swiper-navigation w-100 d-flex align-items-center justify-content-center">
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
          </div>

        </div>

      </div>

    </section><!-- /Featured Testimonials Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-4">
          <!-- Testimonial Item 1 -->
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <div class="testimonial-item">
              <div class="stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p>“I booked an ENT specialist in just a few clicks. No waiting lines, no hassle. I love how simple Care makes healthcare.”</p>
              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <img src="../assets/img/person/person-m-3.webp" alt="Author" class="img-fluid rounded-circle" loading="lazy">
                  <div>
                    <h5>Michael Anderson</h5>
                    <span>Patient</span>
                  </div>
                </div>
                <div class="quote-icon"><i class="bi bi-quote"></i></div>
              </div>
            </div>
          </div><!-- End Testimonial Item -->

          <!-- Testimonial Item 2 -->
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <div class="testimonial-item">
              <div class="stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p>“Being able to search by department and city is so helpful. I found a pediatrician nearby for my daughter instantly.”</p>
              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <img src="../assets/img/person/person-f-5.webp" alt="Author" class="img-fluid rounded-circle" loading="lazy">
                  <div>
                    <h5>Sophia Martinez</h5>
                    <span>Mother</span>
                  </div>
                </div>
                <div class="quote-icon"><i class="bi bi-quote"></i></div>
              </div>
            </div>
          </div><!-- End Testimonial Item -->

          <!-- Testimonial Item 3 -->
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
            <div class="testimonial-item">
              <div class="stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p>“Care reminded me about my appointment a day before. Very professional service and easy to use platform.”</p>
              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <img src="../assets/img/person/person-m-7.webp" alt="Author" class="img-fluid rounded-circle" loading="lazy">
                  <div>
                    <h5>David Wilson</h5>
                    <span>Patient</span>
                  </div>
                </div>
                <div class="quote-icon"><i class="bi bi-quote"></i></div>
              </div>
            </div>
          </div><!-- End Testimonial Item -->

          <!-- Testimonial Item 4 -->
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
            <div class="testimonial-item">
              <div class="stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p>“Earlier I had to call multiple hospitals to confirm availability. Now I just check Care and book instantly.”</p>
              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <img src="../assets/img/person/person-f-9.webp" alt="Author" class="img-fluid rounded-circle" loading="lazy">
                  <div>
                    <h5>Emily Johnson</h5>
                    <span>Patient</span>
                  </div>
                </div>
                <div class="quote-icon"><i class="bi bi-quote"></i></div>
              </div>
            </div>
          </div><!-- End Testimonial Item -->

          <!-- Testimonial Item 5 -->
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="500">
            <div class="testimonial-item">
              <div class="stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p>“I’m an entrepreneur and barely have time. Care helped me schedule my health checkup quickly without disturbing my work.”</p>
              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <img src="../assets/img/person/person-f-11.webp" alt="Author" class="img-fluid rounded-circle" loading="lazy">
                  <div>
                    <h5>Olivia Thompson</h5>
                    <span>Entrepreneur</span>
                  </div>
                </div>
                <div class="quote-icon"><i class="bi bi-quote"></i></div>
              </div>
            </div>
          </div><!-- End Testimonial Item -->

          <!-- Testimonial Item 6 -->
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="600">
            <div class="testimonial-item">
              <div class="stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p>“Great platform! I could filter doctors by specialty and city. It saved me the headache of searching on my own.”</p>
              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <img src="../assets/img/person/person-m-12.webp" alt="Author" class="img-fluid rounded-circle" loading="lazy">
                  <div>
                    <h5>James Taylor</h5>
                    <span>Patient</span>
                  </div>
                </div>
                <div class="quote-icon"><i class="bi bi-quote"></i></div>
              </div>
            </div>
          </div><!-- End Testimonial Item -->

        </div>

      </div>

    </section><!-- /Testimonials Section -->
<?php include 'footer.php'; ?>
