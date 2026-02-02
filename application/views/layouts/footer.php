<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!-- footer section Start-->
<footer>
    <!-- footer Top Start-->
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-sm-6 col-md-3">
                    <h3 class="footer-heading">Quick Link</h3>
                    <ul class="quick-links">
                        <li><a href="<?= base_url(); ?>">Home</a></li>
                        <li><a href="<?= base_url(); ?>about-us">About Us</a></li>
                        <li><a href="<?= base_url(); ?>products">Product</a></li>
                        <li><a href="<?= base_url(); ?>career">career</a></li>
                        <li><a href="<?= base_url(); ?>enquiry">Enquiry</a></li>
                        <li><a href="<?= base_url(); ?>news">News</a></li>
                        <li><a href="<?= base_url(); ?>contact-us">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-sm-6 col-md-3">
                    <h3 class="footer-heading">Product Category</h3>
                    <ul class="quick-links">
                        <li><a href="<?= base_url(); ?>product-category/ulv-cold-fogging-machine" class="active">Ulv/Cold Fogging Machine</a></li>
                        <li><a href="<?= base_url(); ?>product-category/thermal-fogging-machine">Thermal Fogging Machine</a></li>
                        <li><a href="<?= base_url(); ?>product-category/garden-sprayers">Garden Sprayer</a></li>
                        <li><a href="<?= base_url(); ?>product-category/power-weeder-and-tillers" class="active">Power Weeder and Tiller</a></li>
                        <li><a href="<?= base_url(); ?>product-category/knapsack-sprayers">Knapsack Sprayer</a></li>
                        <li><a href="<?= base_url(); ?>product-category/petrol-operated-power-sprayer">Petrol Operated Power Sprayer</a></li>
                        <li><a href="<?= base_url(); ?>product-category/brush-cutter-and-chain-saw" class="active">Brush Cutter And Chain Saw</a></li>
                        <li><a href="<?= base_url(); ?>product-category/tractor-mountable-mist-blowers">Tractor Mountable Mist Blowers</a></li>
                        <li><a href="<?= base_url(); ?>product-category/diaphragm-operated-power-sprayer">Diaphragm Operated Power Sprayer</a></li>
                        <li><a href="<?= base_url(); ?>product-category/industrial-sprayer" class="active">Industrial Sprayer</a></li>
                        <li><a href="<?= base_url(); ?>product-category/nozzles-spray-guns-and-other-accessories">Nozzles, Spray Guns and Other Accessories</a></li>
                    </ul>
                </div>
                <div class="col-sm-6 col-md-3">
                    <h3 class="footer-heading">Corporate & Sales Office</h3>
                    <address>
                        <p><i class="fa fa-location" ></i> 313 Growhitam, Plot no 14 B, Sector 19., Vashi., Navi Mumbai. India- 400 705</p>
                    </address>
                    <ul class="footer-ul">
                        <li><a href="#"><i class="fa fa-phone" ></i>+91-93228 32766.</a></li>
                        <li><a href="#"> <i class="fa fa-mobile" ></i> 91-22 4077 44 55.</a></li>
                        <li><a href="#"><i class="fa fa-envelope-o" aria-hidden="true"></i>sales@foggersindia.com</a></li>
                        <li><a target="_blank" href="https://flipbookpdf.net/web/site/2436d6d141cf228475d838772398c7c1e3fae698202306.pdf.html">Click Here for All Product Booklet</a></li>
                    </ul>
                </div>
                <div class="col-sm-6 col-md-3">
                    <h3 class="footer-heading">Regd. Office:</h3>
                    <address>
                        <p><i class="fa fa-location" ></i> 94, Dr. Ambedkar Road, Byculla , Mumbai 400 027. India.</p>
                    </address>
                </div>
            </div>
        </div>
    </div>
    <!-- footer Top End-->
    <!-- footer bottom Start-->
    <div class="footer-bottom">
        <div class="Copyright-bg"></div>
        <div class="container">
            <div class="row">
                <div class="Copyright">
                    <p> Copyright @ 2021 Foggers by magicweb. All rights reserved.</p>
                    <ul class="social-ul">
                        <li><a target="_blank" href="https://www.facebook.com/FoggersIndia"><img src="<?= base_url(); ?>assets/images/social-icon/facebook.png" alt="facebook"></a></li>
                        <li><a target="_blank" href="https://www.youtube.com/channel/UCIGmrCtFaXAw88M4j-a5VUA"><img src="<?= base_url(); ?>assets/images/social-icon/youtube.png" alt="youtube"></a></li>
                        <li><a target="_blank" href="https://www.instagram.com/foggers_india/"><img width="22px" height="22px" src="<?= base_url(); ?>assets/images/social-icon/instagram.png" alt="Instagram"></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- footer bottom End-->
</footer>
<!-- footer section End-->     
<div class="contact-btn">
    <h3 data-toggle="modal" data-target="#contact-content"><span><i class="fa fa-user" aria-hidden="true"></i> </span>Quick Login</h3>
</div>
<!-- contact-content Start -->
<div id="contact-content" class="modal fade contact-content" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Quick Login</h4>
            </div>
            <div class="modal-body">
                <form method="post" action="#">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="input-field">
                                <label ><i class="fa fa-user"></i></label>
                                <input type="text" name="name" placeholder="User Name" required="">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="input-field">
                                <label ><i class="fa fa-envelope-o"></i></label>
                                <input type="text" name="Eamil" placeholder="Email Id" required="">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="input-field">
                                <label ><i class="fa fa-mobile"></i></label>
                                <input type="text" name="Mobile" placeholder="Mobile Number" required="">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="input-field">
                                <label ><i class="fa fa-key"></i></label>
                                <input type="password" name="password" placeholder="Password" required="">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="text-center">
                                <input type="submit" name="Submit" class="btn submit_btn" value="Submit">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- contact-content End -->
<!-- javascript code -->
<!-- <script  type="text/javascript" src="<?= base_url(); ?>assets/js/jquery.min.js"></script> -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.11.3/jquery.min.js" integrity="sha512-ju6u+4bPX50JQmgU97YOGAXmRMrD9as4LE05PdC3qycsGQmjGlfm041azyB1VfCXpkpt1i9gqXCT6XuxhBJtKg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script  type="text/javascript" src="<?= base_url(); ?>assets/bootstrap/js/bootstrap.js"></script>
<script  type="text/javascript" src="<?= base_url(); ?>assets/js/jquery.easy-ticker.js"></script>
<script  type="text/javascript" src="<?= base_url(); ?>assets/js/jquery.colorbox.js"></script>
<!-- <script  type="text/javascript" src="<?= base_url(); ?>assets/OwlCarousel/owl.carousel.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.0/owl.carousel.min.js" integrity="sha512-yG5avRhg8AWY1BsP/N//3vL3l74jbsQHivqAXOx7KB3agFQzFbeubQr9zYBinQ8+Iwsebv2s2+muvA9fMw/Ebg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script  type="text/javascript" src="<?= base_url(); ?>assets/js/project.js"></script>
<script>
    $(document).ready(function () {
        var i = 1;
        $("#add_row").click(function () {
            $('#addr' + i).html('<td>' + (i + 1) + "</td><td><input name='product" + i + "' type='text' placeholder='Product' class='form-control input-md'  /> </td><td><input  name='code" + i + "' type='text' placeholder='Code'  class='form-control input-md'></td><td><input  name='price" + i + "' type='text' placeholder='Price'  class='form-control input-md'></td><td><input  name='quantity" + i + "' type='text' placeholder='Quantity'  class='form-control input-md'></td>");

            $('#tab_logic').append('<tr id="addr' + (i + 1) + '"></tr>');
            i++;
        });
        $("#delete_row").click(function () {
            if (i > 1) {
                $("#addr" + (i - 1)).html('');
                i--;
            }
        });
        
        $(".youtube").click(function () {
            $("#yt")[0].src += "?autoplay=1";
            setTimeout(function () {
                $("#yt").show();
            }, 200);
        });
    });
</script>

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4746879276016932"
     crossorigin="anonymous"></script>
<!-- Load Facebook SDK for JavaScript -->
      <div id="fb-root"></div>
      <script>
        window.fbAsyncInit = function() {
          FB.init({
            xfbml            : true,
            version          : 'v8.0'
          });
        };

        (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
      }(document, 'script', 'facebook-jssdk'));</script>

      <!-- Your Chat Plugin code -->
      <div class="fb-customerchat"
        attribution=setup_tool
        page_id="210922939008409">
      </div>
</body>
</html>