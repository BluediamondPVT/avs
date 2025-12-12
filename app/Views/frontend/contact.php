<?= $this->include('frontend/layout/header') ?>

<main class="main">


    <!-- Page Title -->
    <div class="page-title">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-start">
            <div class="col-lg-8" >
              <h1 class="heading-title">Contact</h1>
              <p class="mb-0">
              </p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.html">Home</a></li>
            <li class="current">Contact</li>
          </ol>
        </div>
      </nav>
    </div>
    <!-- End Page Title -->



    <!-- Contact Section -->
    <section id="contact" class="contact section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span class="description-title">Contact</span>
        <h2>Contact</h2>
        <p>We're Here to Help Your Business Stay Compliant</p>
      </div>
      <!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-5">
          <div class="col-lg-6">
            <div class="content" data-aos="fade-up" data-aos-delay="200">
              <div class="section-category mb-3">Contact US</div>
              <h2 class="display-5 mb-4">Let's Discuss Your Compliance Needs</h2>
              <p class="lead mb-4">Connect with AVS for Professional Legal Guidance</p>

              <div class="contact-info mt-5">
                <div class="info-item d-flex mb-3" data-aos="fade-up" data-aos-delay="300">
                  <i class="bi bi-envelope-at me-3"></i>
                  <span>info@avsassociates.co.in</span>
                </div>
                <div class="info-item d-flex mb-3" data-aos="fade-up" data-aos-delay="300">
                  <i class="bi bi-linkedin me-3"></i>
                  <span><a href="http://www.linkedin.com/in/avs-and-associates-82359a394" target="_blank">LinkedIn</a></span>
                </div>

                <div class="info-item d-flex mb-3" data-aos="fade-up" data-aos-delay="400">
                  <i class="bi bi-telephone me-3"></i>
                  <span>022-48012494</span>
                </div>

                <div class="info-item d-flex mb-4" data-aos="fade-up" data-aos-delay="500">
                  <i class="bi bi-geo-alt me-3"></i>
                  <span>305, 3rd Floor, Building No. 2, Sector 1, Millennium Business Park, Mahape,
                    Navi Mumbai – 400710, Maharashtra, India</span>
                </div>


                
               


                <!-- Integrated Map -->
              <div class="map-container" data-aos="zoom-in" data-aos-delay="250">
                <iframe 
                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.921035350327!2d73.01469347749327!3d19.111119787818208!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c1ab681456bf%3A0x6402946a94fc2c43!2sAVS%20and%20Associates%2C%20Company%20Secretaries!5e0!3m2!1sen!2sin!4v1765432239961!5m2!1sen!2sin"
                  width="100%" 
                  height="300" 
                  style="border:0; border-radius: 16px;" 
                  allowfullscreen="" 
                  loading="lazy" 
                  referrerpolicy="no-referrer-when-downgrade">
                </iframe>
                <!-- <div class="map-overlay-label">
                  <i class="bi bi-geo-alt-fill"></i>
                  <span>AVS & Associates</span>
                </div> -->
              </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="contact-form card" data-aos="fade-up" data-aos-delay="300">
              <div class="card-body p-4 p-lg-5">

                <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="600">
                  <div class="row gy-4">

                    <div class="col-12">
                      <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                    </div>

                    <div class="col-12 ">
                      <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                    </div>

                    <div class="col-12">
                      <input type="text" class="form-control" name="subject" placeholder="Subject" required="">
                    </div>

                    <div class="col-12">
                      <textarea class="form-control" name="message" rows="6" placeholder="Message" required=""></textarea>
                    </div>

                    <div class="col-12 text-center">
                      <div class="loading">Loading</div>
                      <div class="error-message"></div>
                      <div class="sent-message">Your message has been sent. Thank you!</div>

                      <button type="submit" class="btn btn-submit w-100">Submit Message</button>
                    </div>

                  </div>
                </form>

              </div>
            </div>
          </div>

        </div>

      </div>

    </section>
    <!-- /Contact Section -->


  </main>


  <?= $this->include('frontend/layout/footer') ?>