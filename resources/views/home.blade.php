@extends('layouts.layout')

@section('title', 'Produk Atribut')

@section('content')

    <!-- Bundle Pionir Section-->
    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
            <h2 class="mb-4 text-center">Bundle Pionir</h2>
            <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                <div class="col mb-5">
                    <div class="card h-100">
                        <img class="card-img-top" src="uploads/"/>
                        <div class="card-body p-4">
                            <div class="text-center">
                                <h5 class="fw-bolder"></h5>
                                <p class="product-description"></p>
                                <p class="product-price">Rp </p>
                                <p class="product-rating">Rating:</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Atribut Pionir Section-->
    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
            <h2 class="mb-4 text-center">Atribut Pionir</h2>
            <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                <div class="col mb-5">
                    <div class="card h-100">
                        <img class="card-img-top" src="uploads/"/>
                        <div class="card-body p-4">
                            <div class="text-center">
                                <h5 class="fw-bolder"></h5>
                                <p class="product-description"></p>
                                <p class="product-price">Rp </p>
                                <p class="product-rating">Rating: </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
