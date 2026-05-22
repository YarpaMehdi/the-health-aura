<?php
/**
 * Template Name: Contact Us
 *
 * @package Reta
 */

get_header();
?>

<div class="contact-page">
  <!-- HERO SECTION -->
  <section class="contact-hero">
    <div class="container">
      <div class="contact-hero-inner">
        <div class="badge-forest">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
          </svg>
          Get In Touch
        </div>
        <h1>Connect with our team.<br /><span>We're here to help.</span></h1>
        <p>Whether you have a question about our products, need assistance with your order, or want to discuss clinical standards, our team is ready to assist you.</p>
      </div>
    </div>
  </section>

  <!-- CONTACT INFO CARDS -->
  <section class="contact-info-section">
    <div class="container">
      <div class="contact-info-grid">
        <!-- Card 1: Support -->
        <div class="info-card reveal">
          <div class="info-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          </div>
          <h3>Customer Support</h3>
          <p>For order inquiries, tracking, and product questions.</p>
          <div class="info-details">
            <a href="mailto:support@thehealthaura.com" class="info-link">support@thehealthaura.com</a>
            <span class="info-subtext">Mon - Fri: 9:00 AM - 6:00 PM EST</span>
          </div>
        </div>

        <!-- Card 2: Medical/Science -->
        <div class="info-card reveal reveal-d1">
          <div class="info-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
          </div>
          <h3>Clinical & Medical</h3>
          <p>For scientific research, medical board, or product formulation inquiries.</p>
          <div class="info-details">
            <a href="mailto:clinical@thehealthaura.com" class="info-link">clinical@thehealthaura.com</a>
            <span class="info-subtext">Reviewed by our medical experts</span>
          </div>
        </div>

        <!-- Card 3: Head Office -->
        <div class="info-card reveal reveal-d2">
          <div class="info-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          </div>
          <h3>Headquarters</h3>
          <p>Our corporate office and laboratory administration.</p>
          <div class="info-details">
            <span class="info-link">100 Science Parkway, Suite 400</span>
            <span class="info-subtext">Boston, MA 02110</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FORM & FAQ SECTION -->
  <section class="contact-form-section">
    <div class="container">
      <div class="contact-form-grid">
        <!-- Form Column -->
        <div class="form-container reveal">
          <h2>Send a Message</h2>
          <p class="form-desc">Fill out the form below, and a representative will get back to you within 24 business hours.</p>

          <form action="#" method="POST" class="theme-contact-form">
            <div class="form-row-grid">
              <div class="form-field">
                <label for="contact-name">Full Name</label>
                <input type="text" id="contact-name" name="name" required placeholder="John Doe" class="theme-input" />
              </div>
              <div class="form-field">
                <label for="contact-email">Email Address</label>
                <input type="email" id="contact-email" name="email" required placeholder="john@example.com" class="theme-input" />
              </div>
            </div>

            <div class="form-field">
              <label for="contact-subject">Subject</label>
              <select id="contact-subject" name="subject" class="theme-select">
                <option value="general">General Inquiry</option>
                <option value="order">Order & Shipping</option>
                <option value="medical">Medical & Formulation Science</option>
                <option value="partnership">Business Partnership</option>
              </select>
            </div>

            <div class="form-field">
              <label for="contact-message">Message</label>
              <textarea id="contact-message" name="message" rows="5" required placeholder="How can we help you?" class="theme-textarea"></textarea>
            </div>

            <button type="submit" class="btn-forest btn-full">
              <span>Send Message</span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
          </form>
        </div>

        <!-- FAQ Column -->
        <div class="faq-container reveal reveal-d1">
          <h2>Frequently Asked Questions</h2>
          <p class="faq-desc">Quick answers to common questions about our ordering and shipping process.</p>

          <div class="contact-faqs">
            <div class="faq-item">
              <h4>How long does shipping take?</h4>
              <p>We process all orders within 24 hours. Standard shipping takes 3-5 business days, and express shipping takes 1-2 business days.</p>
            </div>
            <div class="faq-item">
              <h4>Are the ingredients third-party tested?</h4>
              <p>Yes. Every batch undergoes comprehensive independent laboratory analysis to verify compound purity and dosage accuracy before shipping.</p>
            </div>
            <div class="faq-item">
              <h4>Can I change my order after placing it?</h4>
              <p>If you need to change or cancel your order, please email support@thehealthaura.com immediately. Once en route, orders cannot be modified.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php
get_footer();
