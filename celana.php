<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
	 <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
   <style>
    .navbar {
        background-color: #030303;
      }

      .navbar a:hover {
        color: #6f7177 !important;
        text-decoration: underline;
      }

      body {
        padding-top: 60px;
      }

      
   </style>
</head>
<body>
     
    <nav class="navbar navbar-default navbar-fixed-top">
      <div class="container">
        <div class="navbar-header">
          <a class="navbar-brand" href="index.php">afrizal fashion</a>
        </div>
        <ul class="nav navbar-nav navbar-right">
         <ul class="nav navbar-nav navbar-right">
         <li ><a href="index.php">Home<span class="glyphicon glyphicon-home"></span></a></li>
          <li><a href="about.php">T-shirt<span class="glyphicon glyphicon-shopping-cart"></span></a></a></li>
          <li><a href="hoodie.php">Hoodie<span class="glyphicon glyphicon-shopping-cart"></span></a></li>
          <li class="active"><a href="celana.php">celana<span class="glyphicon glyphicon-shopping-cart"></span></a></li>
          <li><a href="form-pesanan.php">Pemesanan<span class="glyphicon glyphicon-shopping-cart"></span></a></li>
          <li><a href="kontak.php">Contact<span class="glyphicon glyphicon-phone-alt"></span></a></a></li>
          <li><a href="tampilbarang.php">Produk<span class="glyphicon glyphicon-phone-alt"></span></a></a></li>
          <li><a href="login.php">Admin<span class="glyphicon glyphicon-phone-alt"></span></a></a></li>
      </ul>
      </div>
	</nav>
  <div class="container">
		<div class="row">
			<div class="col-md-4">
			<img src="images/celana2.jpg" class="img-thumbnail img-responsive" height="500" width="300">
			<h4><li><p>Teliti sebelum membeli</p>
        <p>Lp = 80</p>
        <p>P = 105</p>
        <p>Lb = 23</p>
            <p class="price">Rp. 80.000 - 100.000</li></h4>
				<a href="form-pesanan.php" class="btn btn-success" target="_blank">Order </a>
				 <a href="celana.php"></a> 
             <a href="celana1.php" >Lihat Detail</a>
			</div>
			
			<div class="col-md-4">
			<img src="images/celana1.jpg" class="img-thumbnail img-responsive" height="500" width="300">
			<h4><li><p>Teliti sebelum membeli</p>
        <p>Lp = 82</p>
        <p>P = 100</p>
        <p>Lb = 25</p>
            <p class="price">Rp. 80.000 - 100.000</li></h4>
				<a href="form-pesanan.php" class="btn btn-success" target="_blank">Order </a>
				  <a href="celana.php"></a> 
             <a href="celana2.php" >Lihat Detail</a>
			</div>

			
		</div>
		</div>
            
</body>
</html>