<?php

?>

<html>
<head>
<title>MOVIE</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light"style="background-color: #72ffd6 !important;">
  <div class="container-fluid">
    <a class="navbar-brand" href="./">Movie eiei</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">หน้าแรก</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">ยอดฮิต</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            หมวดหมู่
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="#">ซีรีย์เกาหลี</a></li>
            <li><a class="dropdown-item" href="#">อนิเมะ</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">ทั้งหมด</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#" >ติดต่อเรา</a>
        </li>
      </ul>
      <form class="d-flex">
        <input class="form-control me-2" type="search" placeholder="ค้นหา" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">ค้นหา</button>
      </form>
    </div>
  </div>
</nav>
<!-- End menu -->
<div class="album py-5 bg-light"style="background-color: #91aaff !important;">
    <div class="container">
    <style>
  .breadcrumb {
    border: 1px solidrgb(0, 0, 0);
    padding: 0.7rem 0.5rem;
    background-color:rgb(219, 219, 219);
  }
</style>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">หน้าแรก</a></li>
        <li class="breadcrumb-item active" aria-current="page">ล่าสุด</li>
    </ol>
</nav>

      <div class="row row-cols-1 row-cols-sm-4 row-cols-md-4 g-3">
        <?php for($i=1;$i<=12;$i++){ ?>
        <div class="col md-4">
          <div class="card mb-4 shadow-sm">
            <a href="./">
              <img src="img/01.jpg" while ="100%" hight="380" class="card-img-top"/>
              <div class="card-body">
                <p class="card-text text-center">Beloved of summer</p>
              </div>
        </a>
          </div>
        </div>
<?php 
} ?>

      </div>
          <div class="btn-toolbar text-center" role="toolbar" aria-label="Toolbar with button groups" style="display: block;">
      <div class="btn-group me-2" role="group" aria-label="First group">
        <button type="button" class="btn btn-secondary">1</button>
        <button type="button" class="btn btn-secondary">2</button>
        <button type="button" class="btn btn-secondary">3</button>
        <button type="button" class="btn btn-secondary">4</button>
        <button type="button" class="btn btn-secondary">5</button>
        <button type="button" class="btn btn-secondary">6</button>
        <button type="button" class="btn btn-secondary">7</button>
        <button type="button" class="btn btn-secondary">8</button>
      </div>
    </div>
    </div>
  </div>

<footer class="blog-footer text-center"style="padding: 15px;background-color: #6c757d;">
  <p style="margin:0; color:#fff;">Movie online <a href="./"style="margin:0; color:#07ff5d;">Movie eiei</a></p>
</footer>

</body>
</html>