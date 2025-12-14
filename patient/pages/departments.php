<?php
session_start();
$title = "Departments | Care";
include 'header.php'; ?>
<!-- Page Title -->
<div class="page-title">
  <div class="breadcrumbs">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active current">Departments</li>
      </ol>
    </nav>
  </div>

  <div class="title-wrapper px-2">
    <h1>Departments</h1>
    <p>Our specialized departments bring together expert doctors, advanced technology, and compassionate care to ensure
      the best outcomes for our patients.</p>
  </div>
</div><!-- End Page Title -->

<!-- Search Bar -->
<section class="search-for section mb-4" style="padding: 0px;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-12">
        <div class="search-container text-center">
          <div class="row g-3">
            <div class="col-md-6 mx-auto">
              <input type="text" class="form-control" id="department-search" placeholder="Search for a department...">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- END Search Bar -->

<!-- Departments Section -->
<section id="departments" class="departments section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4" data-aos="zoom-in" data-aos-delay="200">

      <!-- Cardiology 1-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon">
              <i class="bi bi-heart-pulse"></i>
            </div>
            <h3>Cardiology</h3>
            <p class="department-subtitle">Heart &amp; Vascular Care</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/cardiology-2.webp" alt="Cardiology" class="img-fluid" loading="lazy">

          </div>
          <div class="department-content">
            <p>Our Cardiology department provides comprehensive care for heart diseases, from prevention to advanced
              treatments, ensuring healthier and stronger hearts.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Advanced Cardiac Surgery</li>
              <li><i class="bi bi-check2"></i> Interventional Cardiology</li>
              <li><i class="bi bi-check2"></i> Heart Rhythm Management</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Dermatology 2-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon">
              <i class="bi bi-shield-plus"></i>
            </div>
            <h3>Dermatology</h3>
            <p class="department-subtitle">Skin Health Experts</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/dermatology-3.webp" alt="Dermatology" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>From acne and eczema to skin cancer detection and cosmetic treatments, our dermatologists provide
              advanced and personalized skin care solutions.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Cosmetic Dermatology</li>
              <li><i class="bi bi-check2"></i> Skin Cancer Treatment</li>
              <li><i class="bi bi-check2"></i> Laser Therapy</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Orthopedics 3-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon">
              <i class="bi bi-bandaid"></i>
            </div>
            <h3>Orthopedics</h3>
            <p class="department-subtitle">Bone &amp; Joint Care</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/orthopedics-4.webp" alt="Orthopedics" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>Our Orthopedics team specializes in treating fractures, joint replacements, sports injuries, and spine
              disorders using minimally invasive techniques.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Joint Replacement</li>
              <li><i class="bi bi-check2"></i> Sports Medicine</li>
              <li><i class="bi bi-check2"></i> Spine Surgery</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Pediatrics 4-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon">
              <i class="bi bi-emoji-smile"></i>
            </div>
            <h3>Pediatrics</h3>
            <p class="department-subtitle">Children's Health</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/pediatrics-2.webp" alt="Pediatrics" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>We offer specialized medical care for infants, children, and adolescents, ensuring their growth and
              development in a healthy environment.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Newborn Care</li>
              <li><i class="bi bi-check2"></i> Child Development</li>
              <li><i class="bi bi-check2"></i> Vaccination Programs</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Neurology 5-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon">
              <i class="bi bi-diagram-3"></i>
            </div>
            <h3>Neurology</h3>
            <p class="department-subtitle">Brain &amp; Nervous System</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/neurology-4.webp" alt="Neurology" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>Our Neurology experts diagnose and treat conditions like stroke, epilepsy and neurodegenerative diseases
              with advanced therapies.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Brain Imaging</li>
              <li><i class="bi bi-check2"></i> Epilepsy Care</li>
              <li><i class="bi bi-check2"></i> Stroke Treatment</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Oncology 6-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon"><i class="bi bi-activity"></i></div>
            <h3>Oncology</h3>
            <p class="department-subtitle">Cancer Care</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/oncology-dep.jpg" alt="Oncology Department - Cancer Care" class="img-fluid"
              loading="lazy">
          </div>
          <div class="department-content">
            <p>Multidisciplinary cancer treatment including surgery, chemo, and radiation. We support patients with
              personalized care and emotional support.</p>
            <ul class="department-highlights">
              <ul class="department-highlights">
                <li><i class="bi bi-check2"></i> Chemotherapy</li>
                <li><i class="bi bi-check2"></i> Radiation Therapy</li>
                <li><i class="bi bi-check2"></i> Surgical Oncology</li>
              </ul>
          </div>
        </div>
      </div>

      <!-- Radiology 7-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon">
              <i class="fa-solid fa-x-ray"></i>
            </div>
            <h3>Radiology</h3>
            <p class="department-subtitle">Diagnostic Imaging</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/radiology-dep.jpg" alt="Radiology" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>Our Radiology unit provides state-of-the-art imaging services including MRI, CT scans, X-rays, and
              ultrasounds with advanced equipments.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> MRI &amp; CT Scan</li>
              <li><i class="bi bi-check2"></i> Ultrasound</li>
              <li><i class="bi bi-check2"></i> Digital X-rays</li>
            </ul>
          </div>
        </div>
      </div>


      <!-- Gynecology 8-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon">
              <i class="bi bi-gender-female"></i>
            </div>
            <h3>Gynecology</h3>
            <p class="department-subtitle">Women's Health</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/gynecology-dep.jpg" alt="Gynecology" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>Our Gynecology team provides expert women’s health care, including reproductive health, pregnancy
              support, and advanced surgical procedures.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Maternity Care</li>
              <li><i class="bi bi-check2"></i> Fertility Treatments</li>
              <li><i class="bi bi-check2"></i> Menopause Care</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Ophthalmology 9-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon">
              <i class="bi bi-eye"></i>
            </div>
            <h3>Ophthalmology</h3>
            <p class="department-subtitle">Eye Care</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/ophthalmology-dep.jpg" alt="Ophthalmology" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>Our Ophthalmology department provides expert eye care, offering vision correction, cataract surgery,
              glaucoma treatment, and routine eye exams.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> LASIK Surgery</li>
              <li><i class="bi bi-check2"></i> Cataract Surgery</li>
              <li><i class="bi bi-check2"></i> Glaucoma Management</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Psychiatry 10-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon">
              <i class="fa-solid fa-brain"></i>
            </div>
            <h3>Psychiatry</h3>
            <p class="department-subtitle">Mental Health</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/psychiatry-dep.jpg" alt="Psychiatry" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>Our Psychiatry department provides compassionate mental health care, addressing anxiety, depression,
              stress, and other psychological conditions.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Counseling</li>
              <li><i class="bi bi-check2"></i> Addiction Treatment</li>
              <li><i class="bi bi-check2"></i> Anxiety &amp; Depression</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- ENT 11-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon">
              <i class="bi bi-ear"></i>
            </div>
            <h3>ENT</h3>
            <p class="department-subtitle">Ear, Nose &amp; Throat</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/ent-dep.jpg" alt="ENT" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>Our ENT specialists diagnose and treat ear, nose, throat, and sinus conditions, ensuring effective care
              for infections, allergies, and hearing issues.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Sinus Surgery</li>
              <li><i class="bi bi-check2"></i> Hearing Aids</li>
              <li><i class="bi bi-check2"></i> Tonsillectomy</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Nephrology 12-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon">
              <i class="bi bi-droplet"></i>
            </div>
            <h3>Nephrology</h3>
            <p class="department-subtitle">Kidney Care</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/nephrology-dep.jpg" alt="Nephrology" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>Our Nephrology specialists provide expert care for kidney disorders, including chronic kidney disease,
              dialysis support, and management of kidney stones.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Dialysis</li>
              <li><i class="bi bi-check2"></i> Kidney Transplant</li>
              <li><i class="bi bi-check2"></i> Hypertension Control</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Gastroenterology 13-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon">
              <i class="bi bi-capsule"></i>
            </div>
            <h3>Gastroenterology</h3>
            <p class="department-subtitle">Digestive Health</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/gastroenterology-dep.jpg" alt="Gastroenterology" class="img-fluid"
              loading="lazy">
          </div>
          <div class="department-content">
            <p>Our Gastroenterology unit manages digestive system disorders, liver disease
              care, and treatment for gastric problems.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Endoscopy</li>
              <li><i class="bi bi-check2"></i> Colonoscopy</li>
              <li><i class="bi bi-check2"></i> Liver Disease</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Dentistry 14-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon">
              <i class="bi bi-braces"></i>
            </div>
            <h3>Dentistry</h3>
            <p class="department-subtitle">Oral Health</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/dentistry-dep.jpg" alt="Dentistry" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>Complete dental care including preventive checkups, root canals, orthodontics, oral surgery, and
              smile-enhancing cosmetic dentistry.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Root Canal</li>
              <li><i class="bi bi-check2"></i> Braces &amp; Aligners</li>
              <li><i class="bi bi-check2"></i> Teeth Whitening</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Pulmonology 15-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon"><i class="bi bi-cloud"></i></div>
            <h3>Pulmonology</h3>
            <p class="department-subtitle">Lung &amp; Respiratory</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/pulmonology-dep.jpg" alt="Pulmonology" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>Care for asthma, COPD, infections, and sleep-related breathing disorders with pulmonary rehab and
              bronchoscopy services.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Asthma &amp; COPD</li>
              <li><i class="bi bi-check2"></i> Bronchoscopy</li>
              <li><i class="bi bi-check2"></i> Sleep Studies</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Urology 16-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon"><i class="bi bi-droplet"></i></div>
            <h3>Urology</h3>
            <p class="department-subtitle">Urinary &amp; Male Health</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/urology-dep.jpg" alt="Urology" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>Expert management of urinary tract, bladder, kidney, and male reproductive conditions with minimally
              invasive surgery.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Stone Clinic</li>
              <li><i class="bi bi-check2"></i> Prostate Care</li>
              <li><i class="bi bi-check2"></i> Incontinence</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Endocrinology 17-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon"><i class="bi bi-graph-up"></i></div>
            <h3>Endocrinology</h3>
            <p class="department-subtitle">Hormone &amp; Metabolism</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/endo-dep.jpg" alt="Endocrinology" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>Specialized care for diabetes, thyroid, obesity, and metabolic disorders with individualized lifestyle
              and medication plans.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Diabetes Clinic</li>
              <li><i class="bi bi-check2"></i> Thyroid Disorders</li>
              <li><i class="bi bi-check2"></i> Metabolic Care</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Rheumatology 18-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon"><i class="bi bi-activity"></i></div>
            <h3>Rheumatology</h3>
            <p class="department-subtitle">Autoimmune &amp; Joints</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/rheumatology-dep.jpg" alt="Rheumatology" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>Diagnosis and treatment of arthritis, lupus, and autoimmune conditions using modern biologics and
              personalized rehabilitation.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Arthritis Clinic</li>
              <li><i class="bi bi-check2"></i> Autoimmune Care</li>
              <li><i class="bi bi-check2"></i> Pain Management</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Physiotherapy 19-->
      <div class="col-lg-4">
        <div class="department-card">
          <div class="department-header">
            <div class="department-icon"><i class="bi bi-universal-access"></i></div>
            <h3>Physiotherapy</h3>
            <p class="department-subtitle">Rehab &amp; Mobility</p>
          </div>
          <div class="department-image-wrapper">
            <img src="../assets/img/health/physio-dep.jpg" alt="Physiotherapy" class="img-fluid" loading="lazy">
          </div>
          <div class="department-content">
            <p>Rehabilitation for injuries and post-surgery recovery, improving mobility, strength, and function with
              tailored therapy plans.</p>
            <ul class="department-highlights">
              <li><i class="bi bi-check2"></i> Post-op Rehab</li>
              <li><i class="bi bi-check2"></i> Sports Rehab</li>
              <li><i class="bi bi-check2"></i> Pain Relief</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="search-message text-center">

      </div>



    </div>

  </div>

</section><!-- /Departments Section -->

<script>

  document.getElementById("department-search").addEventListener("keyup", function () {
    let query = this.value.trim();
    let departments = document.querySelectorAll(".department-card");
    let found = false;

    if (query === "") {
      departments.forEach(function (card) {
        card.parentElement.style.display = "block";
      });
      return;
    }

    departments.forEach(function (card) {
      let title = card.querySelector("h3").textContent.toLowerCase();

      if (title.includes(query)) {
        card.parentElement.style.display = "block";
        found = true;
      } else {
        card.parentElement.style.display = "none";
      }
    });

    if (!found) {
      document.querySelector('.search-message').innerHTML = "Department not found!";
    } else {
      document.querySelector('.search-message').innerHTML = "";
    }

  });
</script>

<?php include 'footer.php'; ?>