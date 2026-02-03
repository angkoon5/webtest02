<!DOCTYPE html>
<html lang="en">

<head>

  <!-- Basic Page Needs
  ================================================== -->
  <meta charset="utf-8">
  <title>webtest</title>

  <!-- Mobile Specific Metas
  ================================================== -->
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Construction Html5 Template">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta name="author" content="Themefisher">
  <meta name="generator" content="Themefisher Constra HTML Template v1.0">

  <!-- Themefisher Icon font -->
  <link rel="stylesheet" href="plugins/themefisher-font/style.css">
  <!-- bootstrap.min css -->
  <link rel="stylesheet" href="plugins/bootstrap/css/bootstrap.min.css">

  <!-- Animate css -->
  <link rel="stylesheet" href="plugins/animate/animate.css">
  <!-- Slick Carousel -->
  <link rel="stylesheet" href="plugins/slick/slick.css">
  <link rel="stylesheet" href="plugins/slick/slick-theme.css">

  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="css/style.css">

</head>

<body id="body" background="img/bg2.jpg">

  <section class="signin-page account">
    <div class="container">
      <div class="row">
        <div class="col-md-6 col-md-offset-3">
          <div class="block text-center">
            <h2 class="text-center">Create Your Account</h2>
            <form name="register" method="post" action="actionregister.php">
              <div class="row">
                <div class="form-group">
                  <label class="col-sm-3 control-label no-padding-right" for="txtUsername"> ชื่อผู้ใช้ </label>
                  <div class="col-sm-9">
                    <input type="text" name="txtUsername" id="txtUsername" placeholder="Username" class="form-control" value="" required />
                  </div>
                </div>
              </div>
              <br>
              <div class="row">
                <div class="form-group">
                  <label class="col-sm-3 control-label no-padding-right" for="txtPassword"> รหัสผ่าน </label>
                  <div class="col-sm-9">
                    <input type="password" name="txtPassword" id="txtPassword" placeholder="Password" class="form-control" value="" required />
                  </div>
                </div>
              </div>
              <br>
              <div class="row">
                <div class="form-group">
                  <label class="col-sm-3 control-label no-padding-right" for="txtConPassword"> ยืนยันรหัสผ่าน </label>
                  <div class="col-sm-9">
                    <input type="password" name="txtConPassword" id="txtConPassword" placeholder="Password" class="form-control" value="" required />
                  </div>
                </div>
              </div>
              <br>
              <div class="row">
                <div class="form-group">
                  <label class="col-sm-3 control-label" for="title"> คำนำหน้า </label>
                  <div class="col-sm-9">
                    <select name="title" id="title" class="form-control">
                      <option value="นาย">นาย</option>
                      <option value="นางสาว">นางสาว</option>
                      <option value="นาง">นาง</option>
                    </select>
                  </div>
                </div>
              </div>
              <br>
              <div class="row">
                <div class="form-group">
                  <label class="col-sm-3 control-label " for="txtfirstname"> ชื่อ </label>
                  <div class="col-sm-9">
                    <input type="text" name="txtfirstname" id="txtfirstname" placeholder="Firstname" class="form-control" value="" required />
                  </div>
                </div>
              </div>
              <br>
              <div class="row">
                <div class="form-group">
                  <label class="col-sm-3 control-label " for="txtsurname"> นามสกุล </label>
                  <div class="col-sm-9">
                    <input type="text" name="txtsurname" id="txtsurname" placeholder="Surname" class="form-control" value="" required />
                  </div>
                </div>
              </div>
              <br>
              <div class="row">
                <div class="form-group">
                  <label class="col-sm-3 control-label " for="phone">เบอร์โทรศัพท์</label>
                  <div class="col-sm-9">
                    <input type="text" name="phone" id="phone" placeholder="Phone" class="form-control" value="" required />
                  </div>
                </div>
              </div>
              <br>
              <div class="row">
                <div class="form-group">
                  <label class="col-sm-3 control-label no-" for="txtemail"> อีเมลล์ </label>
                  <div class="col-sm-9">
                    <input type="text" name="txtemail" id="txtemail" placeholder="Email" class="form-control" value="" required />
                  </div>
                </div>
              </div>
              <br>
              <div class="text-center">
                <button type="submit" class="btn btn-main text-center">Sign In</button>
              </div>
            </form>
            <p class="mt-20">Already hava an account ?<a href="login.php"> Login</a></p>

          </div>
        </div>
      </div>
  </section>

  <!-- 
    Essential Scripts
    =====================================-->

  <!-- Main jQuery -->
  <script src="plugins/jquery/dist/jquery.min.js"></script>
  <!-- Bootstrap 3.1 -->
  <script src="plugins/bootstrap/js/bootstrap.min.js"></script>
  <!-- Bootstrap Touchpin -->
  <script src="plugins/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.min.js"></script>
  <!-- Instagram Feed Js -->
  <script src="plugins/instafeed/instafeed.min.js"></script>
  <!-- Video Lightbox Plugin -->
  <script src="plugins/ekko-lightbox/dist/ekko-lightbox.min.js"></script>
  <!-- Count Down Js -->
  <script src="plugins/syo-timer/build/jquery.syotimer.min.js"></script>

  <!-- slick Carousel -->
  <script src="plugins/slick/slick.min.js"></script>
  <script src="plugins/slick/slick-animation.min.js"></script>

  <!-- Google Mapl -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCC72vZw-6tGqFyRhhg5CkF2fqfILn2Tsw"></script>
  <script type="text/javascript" src="plugins/google-map/gmap.js"></script>

  <!-- Main Js File -->
  <script src="js/script.js"></script>



</body>