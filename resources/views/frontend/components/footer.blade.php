 <!-- Footer Section Start -->
       <footer class="footer-section fix bg-cover" style="background-image: url('{{ asset('assets/img/bg/footer.jpg') }}');">
          <div class="footer-info-area">
            <div class="container">
              <div class="footer-info-top">
                <div class="info-item wow fadeInUp" data-wow-delay=".2s">
                  <div class="icon">
                    <img
                      src="{{ url ('assets/img/home-1/icon/footer-icon-1.svg') }}"
                      alt="img"
                    />
                  </div>
                  <div class="content">
                    <h2 class="info-title">Contact us:</h2>
                    <p>
                      <a href="tel:+483939993900">+91 7657999786</a>
                    </p>
                    <p class="mt-2">
                      <a href="mailto:info@thebossmedia.co.in"
                        >info@thebossmedia.co.in</a
                      >
                    </p>
                  </div>
                </div>
                <div class="info-item wow fadeInUp" data-wow-delay=".4s">
                  <div class="icon">
                    <img
                      src="{{ url ('assets/img/home-1/icon/footer-icon-2.svg') }}"
                      alt="img"
                    />
                  </div>
                  <div class="content">
                    <h2 class="info-title">Our Location:</h2>
                    <p align="justify">
                      Office No. B1, D-185, Phase 8B, <br>
Industrial Area, Sector 74, Sahibzada Ajit <br>
Singh Nagar (Mohali)
                    </p>
                  </div>
                </div>
                <div class="info-item wow fadeInUp" data-wow-delay=".6s">
                  <div class="icon">
                    <img
                      src="{{ url ('assets/img/home-1/icon/footer-icon-3.svg') }}"
                      alt="img"
                    />
                  </div>
                  <div class="content">
                    <h2 class="info-title">Working Time:</h2>
                    <p>
                      Mon - Fri: 10:00am - 6.30pm <br />
                      Saturday - Sunday: Closed
                     
                    </p>
                  </div>
                </div>
                <div class="social-icon-list wow fadeInUp" data-wow-delay=".8s">
                  <h2 class="info-title">Follow Us:</h2>
                  <div class="social-icon">
                    <a href="https://www.facebook.com/thebossmedia.in/" target="_blank"
                      ><i class="fab fa-facebook-f"></i
                    ></a>
                    <a href="https://www.instagram.com/thebossmedia.official/" target="_blank"
                      ><i class="fab fa-instagram"></i
                    ></a>
                    <a href="https://www.linkedin.com/company/thebossmedia/" target="_blank"
                      ><i class="fab fa-linkedin"></i
                    ></a>
                    <a href="https://in.pinterest.com/thebossmediadigital/" target="_blank"
                      ><i class="fab fa-pinterest-p"></i
                    ></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="container">
            <div class="footer-widget-wrapper-1">
              <div class="row justify-content-between">
                <div
                  class="col-xl-4 col-lg-5 col-md-7 wow fadeInUp"
                  data-wow-delay=".2s"
                >
                  <div class="footer-widget-items">
                    <div class="widget-head">
                      <a href="{{ route('home') }}">
                        <img src="{{ url ('assets/img/logo/boss-logo.webp') }}" alt="img" />
                      </a>
                    </div>
                    <div class="footer-content">
                      <p>
                        From powerful digital solutions to creative strategies, we’re here to turn your vision into impact and help your business grow. 
                      </p>
                      <div class="award-icon d-flex align-items-center">
                        <div class="icon">
                          <img
                            src="{{ url ('assets/img/home-1/footer-icon-1.png') }}"
                            alt="img"
                          />
                        </div>
                        <div class="icon">
                          <img
                            src="{{ url ('assets/img/home-1/footer-icon-2.png') }}"
                            alt="img"
                          />
                        </div>
                        <div class="icon">
                          <img
                            src="{{ url ('assets/img/home-1/footer-icon-3.png') }}"
                            alt="img"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div
                  class="col-xl-2 col-lg-3 col-md-5 col-sm-6 wow fadeInUp"
                  data-wow-delay=".4s"
                >
                  <div class="footer-widget-items">
                    <div class="widget-head">
                      <h3>Useful Link</h3>
                    </div>
                    <ul class="list-area">
                      <li>
                        <a href="{{ route('about-us') }}">
                          <i class="fa-regular fa-chevrons-right"></i> About
                          Us
                        </a>
                      </li>
                      <li>
                        <a href="{{ route('our-team') }}">
                          <i class="fa-regular fa-chevrons-right"></i> Our Team
                        </a>
                      </li>
                      <li>
                        <a href="{{ route('our-work') }}">
                          <i class="fa-regular fa-chevrons-right"></i> Our 
                          Work
                        </a>
                      </li>
                      <li>
                        <a href="{{ route('contact-us') }}">
                          <i class="fa-regular fa-chevrons-right"></i> Contact
                          Us
                        </a>
                      </li>
                      
                    
                    </ul>
                  </div>
                </div>
                <div
                  class="col-xl-3 col-lg-4 col-md-6 col-sm-6 wow fadeInUp"
                  data-wow-delay=".6s"
                >
                  <div class="footer-widget-items">
                    <div class="widget-head">
                      <h3>Our Services</h3>
                    </div>
                    <ul class="list-area">
                      <li>
                        <a href="{{ route('performance-marketing') }}">
                          <i class="fa-regular fa-chevrons-right"></i> Performance Marketing
                        </a>
                      </li>
                      <li>
                        <a href="{{ route('social-media-marketing') }}">
                          <i class="fa-regular fa-chevrons-right"></i> Social Media Marketing
                        </a>
                      </li>
                      <li>
                        <a href="{{ route('seo-and-aeo') }}">
                          <i class="fa-regular fa-chevrons-right"></i> SEO and AEO
                        </a>
                      </li>
                      <li>
                        <a href="{{ route('website-development') }}">
                          <i class="fa-regular fa-chevrons-right"></i> Website Development
                        </a>
                      </li>
                     
                    </ul>
                  </div>
                </div>
                <div
                  class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp"
                  data-wow-delay=".8s"
                >
                  <div class="footer-widget-items">
                    <div class="footer-form-items">
                      <h3 class="subscribe-text">
                        Subscribe to Our Newsletter.
                      </h3>
                      <form action="#">
                        <input
                          type="email"
                          id="email12"
                          placeholder="Enter your email"
                        />
                        <button class="icon-btn" type="submit">
                          <i class="fas fa-paper-plane"></i>
                        </button>
                      </form>
                      <div class="form-check">
                        <input
                          class="form-check-input"
                          type="radio"
                          name="exampleRadios"
                          id="exampleRadios2"
                          value="option2"
                        />
                        <label class="form-check-label" for="exampleRadios2">
                          Agree to Our
                          <a href="{{ route('contact-us') }}">Terms & Condition</a>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="footer-bottom wow fadeInUp" data-wow-delay=".3s">
            <div class="container">
              <p class="text-1">
                © 2026 <a href="{{ route('home') }}">The Boss Media</a> All Rights Reserved
              </p>
            </div>
          </div>
        </footer>