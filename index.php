<?php
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/navbar_public.php';
?>

<!-- Hero / Home Section -->
<section id="home" class="hero-section">
  <div class="hero-content">
    <h1>Welcome to iLoveVet 🐾</h1>
    <h2>Veterinary and Pet Health Management System</h2>
    <p>Your trusted partner in pet health and veterinary care.</p>
    <a href="pages/register.php" class="btn-primary">Get Started</a>
  </div>
</section>

<!-- About Section -->
<section id="about" class="about-section">
  <div class="container">
    <h2>About Us</h2>
    <div class="about-content">
      <div class="about-text">
        <p>iLoveVet is a modern veterinary and pet health management system designed to make quality veterinary care accessible, organized, and stress-free. We understand that pets are part of the family — and we’re here to help keep them healthy and happy.</p>
        <p>Our veterinary clinic has a dedicated team of experienced veterinarians and staff who are passionate about animal care. Whether it’s a routine check-up or an emergency, we ensure your pets receive the attention and treatment they deserve.</p>
        <p>With iLoveVet, you can schedule appointments online, track vaccination history, manage treatment records, and get reminders — all in one platform. We aim to provide both excellent medical care and convenient digital tools for responsible pet owners.</p>
      </div>
      <div class="about-images">
        <img src="/iLoveVet/assets/images/about1.jpg" alt="Vet with cat">
        <img src="/iLoveVet/assets/images/about2.jpg" alt="Clinic interior">
      </div>
    </div>
  </div>
</section>

<!-- Services Section -->
<section id="services" class="services-section">
  <div class="container">
    <h2>Our Services</h2>
    <p class="section-intro">
      We offer a complete range of veterinary services designed to keep your pets healthy throughout their life.
      From preventive care to specialized treatments, our team provides compassionate and expert care for your furry friends.
    </p>

    <div class="services-grid">
      <div class="service-card">
        <img src="/iLoveVet/assets/images/service-checkup.jpg" alt="Pet checkup">
        <h3>🐶 Pet Check-ups</h3>
        <p>Routine wellness exams to keep your pets healthy and happy. Our vets will check weight, heart rate, teeth, and overall health to catch early signs of illness.</p>
      </div>
      <div class="service-card">
        <img src="/iLoveVet/assets/images/service-vaccine.jpg" alt="Pet vaccination">
        <h3>💉 Vaccinations</h3>
        <p>We provide complete and safe vaccination schedules tailored to each pet’s age and needs to protect them from common diseases.</p>
      </div>
      <div class="service-card">
        <img src="/iLoveVet/assets/images/service-treatment.jpg" alt="Pet treatment">
        <h3>🩺 Treatments & Diagnostics</h3>
        <p>Accurate diagnoses and effective treatment plans, with access to modern diagnostic tools, ensuring your pets receive proper medical attention.</p>
      </div>
      <div class="service-card">
        <img src="/iLoveVet/assets/images/service-appointment.jpg" alt="Online appointment">
        <h3>📅 Online Appointments</h3>
        <p>Book and manage veterinary appointments easily online through your iLoveVet account — no more long waiting lines.</p>
      </div>
    </div>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="contact-section">
  <div class="container">
    <h2>Contact Us</h2>
    <div class="contact-row">
      <div class="contact-box">
        <i>📍</i>
        <div>
          <strong>Address</strong>
          <p>123 Paw Street, Petville City, Philippines</p>
        </div>
      </div>

      <div class="contact-box">
        <i>📞</i>
        <div>
          <strong>Phone</strong>
          <p>0997-352-6296 / (02) 123-4567</p>
        </div>
      </div>

      <div class="contact-box">
        <i>✉️</i>
        <div>
          <strong>Email</strong>
          <p>iLoveVet@gmail.com</p>
        </div>
      </div>

      <div class="contact-box">
        <i>📘</i>
        <div>
          <strong>Facebook</strong>
          <p><a href="https://facebook.com/iLoveVetClinic" target="_blank">@iLoveVetClinic</a></p>
        </div>
      </div>
    </div>
  </div>
</section>


<?php require_once __DIR__ . '/includes/footer.php'; ?>

<!-- Smooth Scroll Script -->
<script>
document.querySelectorAll('nav a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    document.querySelector(this.getAttribute('href')).scrollIntoView({
      behavior: 'smooth'
    });
  });
});
</script>
