<?php
include 'koneksi.php';
$produk = mysqli_query($conn, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="en">
 
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Automotive Style</title> 

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gallery</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/reseps.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <header class="header">

    <a href="#" class="logo"> <span>Crumbly</span>Co</a>

  <div class="container">
    <form class="d-flex ms-auto search-bar" role="search">
      <input class="form-control me-2" type="search" placeholder="Search images..." aria-label="Search"/>
      <button class="btn btn-outline-primary" type="submit"><i class="fa fa-search"></i></button>
    </form>
  </div>


        <div id="menu-btn" class="fas fa-bars"></div>
        
        <a href="dashboard.php">
            <div id="login-btn">
                <button class="btn">Back</button>
                <i class="bi bi-people"></i>
            </div>
        </a>
    </header>

    <section class="home" id="home">
        <img class="home-parallax" data-speed="5" src="img/awal.jpg" alt="">
    </section>

    <!--icon section-->

    <section class="icons-container">
        <div class="icons">
            <i class="bi bi-shop-window"></i>
            <div class="content">
                <h3>150+</h3>
                <p>bakeries</p>
            </div>
        </div>
    </section>

    <!--icon section end-->

<script>
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.querySelector('.search-bar input[type="search"]');
  const cols = document.querySelectorAll('.gallery-container .col');

  searchInput.addEventListener('input', function() {
    const query = this.value.toLowerCase();
    cols.forEach(col => {
      const card = col.querySelector('.card');
      const title = card.querySelector('.card-title').textContent.toLowerCase();
      if (title.includes(query)) {
        col.style.display = '';
      } else {
        col.style.display = 'none';
      }
    });
  });

  // Prevent form submit to avoid page reload
  document.querySelector('.search-bar').addEventListener('submit', function(e) {
    e.preventDefault();
  });
});
</script>

<div class="container gallery-container">
  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
    <?php foreach ($produk as $mhs): ?>
    <div class="col">
      <div class="card h-100">
        <img src="img/<?= htmlspecialchars($mhs['img']); ?>" class="card-img-top" alt="<?= htmlspecialchars($mhs['nama_produk']) ?>">
        <div class="card-body">
          <h5 class="card-title"><?= htmlspecialchars($mhs['nama_produk']) ?></h5>
          <p><?= $mhs['deskripsi']; ?></p>
        </div>
        <div class="card-footer">
          <div class="stars">
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-half"></i>
          </div>
        <a href="tutorial.php?id=<?= $mhs['id_produk']; ?>" class="btn btn-view" target="_blank">
            <i class="fa fa-eye"></i> Read More 
          </a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<section class="icons-container">
        
    </section>


<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<!--custom js-->
<script src="js/script.js"></script>

</body>
</html>