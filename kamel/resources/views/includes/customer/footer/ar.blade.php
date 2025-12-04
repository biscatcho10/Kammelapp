<footer class="text-lg-start pt-3 mt-2" id="contact" style="background-color: black;">
   
    <!-- Section: Links  -->
    <section class="">
      <div class="container text-md-start ">
        <!-- Grid row -->
        <div class="row mt-3">
          <!-- Grid column -->
          <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4">
            <!-- Content -->
            <img src="{{$info['footer_logo']}}" style="height: 47px; width: auto; margin-left: -20px; margin-bottom: 10px;">
            <p style="color: #fef899;">
              {{$info["about_us_ar"]}}
            </p>
          </div>
          <!-- Grid column -->
  
  

          <!-- Grid column -->
          <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
            <!-- Links -->
            <h6 class="text-uppercase fw-bold mb-4" style="color: #f3c142;">تواصل معنا</h6>
            <p style="color: #fef899;"><i class="fas fa-home me-3" style="color:#f3c142;"></i> <span style="margin-left:8px">{{$info['company_address']}}</span></p>
            <p style="color: #fef899;">
              <i class="fas fa-envelope me-3" style="color:#f3c142"></i>
              <span style="margin-left:8px">{{$info['company_email']}}</span>
            </p>
            <p style="color: #fef899;"><i class="fas fa-phone me-3" style="color:#f3c142"></i> <span style="margin-left:8px">{{$info["company_phone"]}}</span></p>
            <p style="color: #fef899;"><i class="fas fa-print me-3" style="color:#f3c142"></i> <span style="margin-left:8px">{{$info["company_landline"]}}</span></p>
          </div>
          <!-- Grid column -->

          
          <!-- Grid column -->
          <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
            <!-- Links -->
            <h6 class="text-uppercase fw-bold mb-4" style="color: #f3c142;">عناويننا</h6>
            <p style="color: #fef899;"><i class="fas fa-home me-3" style="color:#f3c142;"></i> <span style="margin-left:8px">{{$info['company_address']}}</span></p>
            <p style="color: #fef899;"><i class="fas fa-home me-3" style="color:#f3c142;"></i> <span style="margin-left:8px">{{$info['company_address']}}</span></p>

          </div>
          <!-- Grid column -->

          <!-- Grid column -->
          <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mb-4 d-flex pb-4">
            
            
            @if($info["company_instagram"])
            <p>
              <a class="fab fa-instagram fa-xl" href="{{$info['company_instagram']}}" style="color: #fef899;"></a>
            </p>
            @endif
            
            @if($info["company_facebook"])
            <p>
              <a class="fab fa-facebook mr-3 fa-xl" href="{{$info['company_facebook']}}" style="color: #fef899;"></a>
            </p>
            @endif

            @if($info["company_twitter"])
            <p>
              <a class="fab fa-twitter mr-3 fa-xl" href="{{$info['company_twitter']}}" style="color: #fef899;"></a>
            </p>
            @endif

            @if($info["company_whatsapp"])
            <p>
              <a class="fab fa-whatsapp mr-3 fa-xl" href="{{$info['company_whatsapp']}}" style="color: #fef899;"></a>
            </p>
            @endif
          </div>
          <!-- Grid column -->
  
        </div>
        <!-- Grid row -->
      </div>
    </section>
    <!-- Section: Links  -->
  
   
  </footer>