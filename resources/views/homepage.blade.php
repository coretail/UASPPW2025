@extends('layouts.app_customer')

@section('content')
    <aside id="colorlib-hero">
			<div class="flexslider">
				<ul class="slides">
			   	<li style="background-image: url({{ asset('assets_customer/images/food_1.jpg') }});">
			   		<div class="overlay"></div>
			   		<div class="container-fluid">
			   			<div class="row">
				   			<div class="col-sm-6 offset-sm-3 text-center slider-text">
				   				<div class="slider-text-inner">
				   					<div class="desc">
					   					<h1 class="head-1">Rasanya Bikin Ketagihan!</h1>
					   					<p class="category"><span>Nikmati aneka makanan dan minuman lezat yang dibuat fresh setiap hari.</span></p>
				   					</div>
				   				</div>
				   			</div>
				   		</div>
			   		</div>
			   	</li>
			   	<li style="background-image: url({{ asset('assets_customer/images/food_2.jpg') }});">
			   		<div class="overlay"></div>
			   		<div class="container-fluid">
			   			<div class="row">
				   			<div class="col-sm-6 offset-sm-3 text-center slider-text">
				   				<div class="slider-text-inner">
				   					<div class="desc">
					   					<h1 class="head-1">Makanan Lezat, Harga Bersahabat</h1>
					   					<p class="category"><span>Pesan menu favoritmu dengan mudah dan cepat, siap diantar kapan saja.</span></p>
				   					</div>
				   				</div>
				   			</div>
				   		</div>
			   		</div>
			   	</li>
			   	<li style="background-image: url({{ asset('assets_customer/images/food_3.jpg') }});">
			   		<div class="overlay"></div>
			   		<div class="container-fluid">
			   			<div class="row">
				   			<div class="col-sm-6 offset-sm-3 text-center slider-text">
				   				<div class="slider-text-inner">
				   					<div class="desc">
					   					<h1 class="head-1">Hanya Menu Terbaik untuk Kamu</h1>
					   					<p class="category"><span>Dari makanan ringan, minuman segar, hingga hidangan spesial – semua tersedia di sini.</span></p>
				   					</div>
				   				</div>
				   			</div>
				   		</div>
			   		</div>
			   	</li>
			  	</ul>
		  	</div>
		</aside>

		<div class="colorlib-about">
			<div class="container">
				<div class="row row-pb-lg">
					<div class="col-sm-6 mb-3">
						<div class="video colorlib-video" style="background-image: url({{ asset('assets_customer/images/about_food.jpg') }});">
						</div>
					</div>
					<div class="col-sm-6">
              <div class="about-wrap">
                  <h2>TastyFood - Rekomendasi Makanan & Minuman Terbaik</h2>
                  <p>Selamat datang di <strong>TastyFood</strong>, tempat terbaik untuk menemukan makanan dan minuman lezat dengan harga terjangkau. Semua menu dibuat dengan bahan berkualitas dan rasa yang dijamin bikin nagih!</p>
                  <p>Kami menghadirkan berbagai pilihan menu, mulai dari makanan ringan, menu berat, cemilan, hingga minuman segar. Pesan dan nikmati makanan favoritmu kapan saja!</p>
              </div>
          </div>

				</div>
			</div>
		</div>

		<div class="colorlib-product">
			<div class="container">
				<div class="row">
					<div class="col-sm-8 offset-sm-2 text-center colorlib-heading">
						<h2>Menu Terlaris</h2>
					</div>
				</div>
				<div class="row row-pb-md">
          @foreach($produks as $produk)
            <div class="col-lg-3 mb-4 text-center">
              <div class="product-entry border p-2">
                  <a href="#" data-toggle="modal" data-target="#produkModal{{ $produk->id_produk }}" class="prod-img">
                      <img src="{{ asset('storage/' . $produk->foto_cover) }}" class="img-fluid" style="height:300px">
                  </a>
                  <div class="desc mt-2">
                      <h2><a href="#">{{ $produk->nama_produk }}</a></h2>
                      <span class="price d-block mb-2">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>

                      <form action="{{ route('cart') }}" method="POST" class="d-flex justify-content-center align-items-center gap-2">
                          @csrf
                          <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
                          <input type="number" name="qty" value="1" min="1" class="form-control form-control-sm text-center" style="width: 60px;">
                          <button type="submit" class="btn btn-sm btn-primary">Tambah</button>
                      </form>
                  </div>
              </div>
          </div>

          <!-- MODAL (INLINE) -->
          <div class="modal fade" id="produkModal{{ $produk->id_produk }}" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
              <div class="modal-content">
                <div class="modal-body row">

                  <!-- Carousel -->
                  <div class="col-md-6">
                    <div id="carouselProduk{{ $produk->id_produk }}" class="carousel slide" data-ride="carousel">
                      <div class="carousel-inner">
                        @php $fotos = json_decode($produk->foto, true); @endphp
                        @foreach($fotos as $i => $foto)
                          <div class="carousel-item {{ $i==0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/' . $foto) }}" class="d-block w-100">
                          </div>
                        @endforeach
                      </div>
                      <a class="carousel-control-prev" href="#carouselProduk{{ $produk->id_produk }}" data-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                      </a>
                      <a class="carousel-control-next" href="#carouselProduk{{ $produk->id_produk }}" data-slide="next">
                        <span class="carousel-control-next-icon"></span>
                      </a>
                    </div>
                  </div>

                  <!-- Detail -->
                  <div class="col-md-6">
                    <h4>{{ $produk->nama_produk }} <small class="text-muted">({{ $produk->kategori->nama_kategori ?? '-' }})</small></h4>
                    <p>{{ $produk->deskripsi }}</p>
                    <h5 class="text-danger">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h5>

                    <form action="{{ route('cart') }}" method="POST" class="d-flex align-items-center gap-2">
                      @csrf
                      <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
                      <input type="number" name="qty" value="1" min="1" class="form-control form-control-sm text-center" style="width: 60px;">
                      <button type="submit" class="btn btn-sm btn-primary">Tambah ke Keranjang</button>
                    </form>
                  </div>

                </div>
              </div>
            </div>
          </div>
          @endforeach
					
				</div>
				<div class="row">
					<div class="col-md-12 text-center">
						<p><a href="{{route('produk_customer')}}" class="btn btn-primary btn-lg">Lihat Semua Menu</a></p>
					</div>
				</div>
			</div>
		</div>
@endsection
