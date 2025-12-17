<!DOCTYPE HTML>
<html>
	<head>
	<title>TASTYFOOD - Makanan & Minuman Lezat</title>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Rokkitt:100,300,400,700" rel="stylesheet">

	<link rel="stylesheet" href="{{ asset('assets_customer/css/animate.css') }}">
	<link rel="stylesheet" href="{{ asset('assets_customer/css/icomoon.css') }}">
	<link rel="stylesheet" href="{{ asset('assets_customer/css/ionicons.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets_customer/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets_customer/css/magnific-popup.css') }}">
	<link rel="stylesheet" href="{{ asset('assets_customer/css/flexslider.css') }}">
	<link rel="stylesheet" href="{{ asset('assets_customer/css/owl.carousel.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets_customer/css/owl.theme.default.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets_customer/css/bootstrap-datepicker.css') }}">
	<link rel="stylesheet" href="{{ asset('assets_customer/fonts/flaticon/font/flaticon.css') }}">

	<link rel="stylesheet" href="{{ asset('assets_customer/css/style.css') }}">

	</head>
	<body>
		
	<div class="colorlib-loader"></div>

	<div id="page">
		<nav class="colorlib-nav" role="navigation">
      <div class="top-menu">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-sm-3 col-md-3">
				<div id="colorlib-logo" style="display: flex; align-items: center; gap: 8px;">
					<img src="{{ asset('assets_customer/images/logo.jpg') }}" style="height: 40px;">
					<a href="{{route('homepage')}}" style="text-decoration: none; font-weight: bold; color: black;font-size:14px">
						TASTYFOOD
					</a>
				</div>

            </div>
            <div class="col-sm-9 col-md-9 text-left menu-1 d-flex justify-content-end menu-bg">
              <ul class="list-unstyled mb-0 d-flex align-items-center">
                <li class="{{ request()->routeIs('homepage') ? 'active' : '' }}" style="margin-right:15px;"><a href="{{route('homepage')}}">Home</a></li>
                <li class="{{ request()->routeIs('about') ? 'active' : '' }}" style="margin-right:15px;"><a href="{{route('about')}}">Tentang</a></li>
                <li class="{{ request()->routeIs('produk_customer') ? 'active' : '' }}" style="margin-right:15px;"><a href="{{route('produk_customer')}}">Menu</a></li>

                @auth
                  <li class="{{ $title=='Cart' ? 'active' : '' }}" style="margin-right:15px;"><a href="{{route('checkout')}}">Keranjang [{{ $cart }}]</a></li>
                  <li class="{{ $title=='History' ? 'active' : '' }}" style="margin-right:15px;"><a href="{{route('history')}}">Riwayat</a></li>
                  <li><a href="{{route('logout')}}">Logout</a></li>
                @endauth

                @guest
                  <li>
                    <a class="btn btn-primary text-white" style="background-color:#ff5722; border:0;" href="{{route('login')}}">Login</a>
                  </li>
                @endguest
              </ul>
            </div>
          </div>
        </div>
      </div>
    </nav>

		@yield('content')

		<footer id="colorlib-footer" role="contentinfo">
			<div class="container">
				<div class="row row-pb-md">
					
					<div class="col footer-col colorlib-widget">
						<h4>TastyFood</h4>
						<p>Buka Setiap Hari<br>09:00 - 22:00 WIB</p>
						<p>
							Jl. Makanan Enak No.10, Kota Rasa Nikmat, Indonesia
						</p>
					</div>

					<div class="col footer-col colorlib-widget">
						<h4>Menu</h4>
						<ul class="colorlib-footer-links">
							<li><a href="{{route('produk_customer')}}">Semua Menu</a></li>
							<li><a href="#">Promo</a></li>
							<li><a href="#">Paket Hemat</a></li>
						</ul>
					</div>

					<div class="col footer-col colorlib-widget">
						<h4>Bantuan</h4>
						<ul class="colorlib-footer-links">
							<li><a href="#">Cara Order</a></li>
							<li><a href="#">Hubungi Kami</a></li>
							<li><a href="#">Pengiriman</a></li>
						</ul>
					</div>

					<div class="col footer-col colorlib-widget">
						<h4>Berlangganan</h4>
						<p>Dapatkan info promo menarik setiap minggu.</p>
						<form class="form-inline">
							<div class="form-group">
								<input type="email" class="form-control" placeholder="Email">
								<button type="submit" class="btn btn-primary">Kirim</button>
							</div>
						</form>
					</div>

				</div>
			</div>
		</footer>
	</div>

	<div class="gototop js-top">
		<a href="#" class="js-gotop"><i class="ion-ios-arrow-up"></i></a>
	</div>

	<script src="{{ asset('assets_customer/js/jquery.min.js') }}"></script>
	<script src="{{ asset('assets_customer/js/popper.min.js') }}"></script>
	<script src="{{ asset('assets_customer/js/bootstrap.min.js') }}"></script>
	<script src="{{ asset('assets_customer/js/jquery.easing.1.3.js') }}"></script>
	<script src="{{ asset('assets_customer/js/jquery.waypoints.min.js') }}"></script>
	<script src="{{ asset('assets_customer/js/jquery.flexslider-min.js') }}"></script>
	<script src="{{ asset('assets_customer/js/owl.carousel.min.js') }}"></script>
	<script src="{{ asset('assets_customer/js/jquery.magnific-popup.min.js') }}"></script>
	<script src="{{ asset('assets_customer/js/bootstrap-datepicker.js') }}"></script>
	<script src="{{ asset('assets_customer/js/jquery.stellar.min.js') }}"></script>
	<script src="{{ asset('assets_customer/js/main.js') }}"></script>
	@yield('scripts')
	</body>
</html>
