@extends('layouts.app')
@section('content')
<div class="container-fluid mb-20">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         @include('components.viewHeader')

         <section class="wishlist-section">
            <div class="container">
               <div class="row">
                  <div class="col-12">
                        <div class="wishlist-table bg-white">
                           <table class="w-100">
                              <thead>
                                    <tr>
                                       <th class="text-center">Image</th>
                                       <th class="text-center">Product Name</th>
                                       <th class="text-center">Stock Status</th>
                                       <th class="text-center">Unit Price</th>
                                    </tr>
                              </thead>
                              <tbody>
                                    <tr>
                                       <td class="text-center thumbnail">
                                          <img src="assets/img/products/thumb-sm-1.png" alt="product-thumb" class="img-fluid">
                                       </td>
                                       <td>
                                          <span class="fw-bold text-secondary fs-xs">Vegetable</span>
                                          <h6 class="mb-1 mt-1">Three Carrot Vegetables Peruvian Cuisine</h6>
                                          <div class="star-rating">
                                                <ul class="rating-fields fs-xs text-warning d-inline-flex align-items-center">
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="far fa-star"></i></li>
                                                </ul>
                                                <span class="fs-xs">( 3 reviews )</span>
                                          </div>
                                       </td>
                                       <td class="text-center">
                                          <span class="stock-btn text-dark fw-bold fs-xxs d-inline-block rounded-pill">In Stock</span>
                                       </td>
                                       <td class="text-end">
                                          <span class="price fw-bold text-dark">$918.00</span>
                                          <a href="#" class="btn btn-secondary btn-sm ms-5 rounded-1">Add to Cart</a>
                                          <a href="#" class="close-btn ms-3"><i class="fas fa-close"></i></a>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td class="text-center thumbnail">
                                          <img src="assets/img/products/thumb-sm-1.png" alt="product-thumb" class="img-fluid">
                                       </td>
                                       <td>
                                          <span class="fw-bold text-secondary fs-xs">Vegetable</span>
                                          <h6 class="mb-1 mt-1">Three Carrot Vegetables Peruvian Cuisine</h6>
                                          <div class="star-rating">
                                                <ul class="rating-fields fs-xs text-warning d-inline-flex align-items-center">
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="far fa-star"></i></li>
                                                </ul>
                                                <span class="fs-xs">( 3 reviews )</span>
                                          </div>
                                       </td>
                                       <td class="text-center">
                                          <span class="stock-btn text-dark fw-bold fs-xxs d-inline-block rounded-pill">In Stock</span>
                                       </td>
                                       <td class="text-end">
                                          <span class="price fw-bold text-dark">$918.00</span>
                                          <a href="#" class="btn btn-secondary btn-sm ms-5 rounded-1">Add to Cart</a>
                                          <a href="#" class="close-btn ms-3"><i class="fas fa-close"></i></a>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td class="text-center thumbnail">
                                          <img src="assets/img/products/thumb-sm-1.png" alt="product-thumb" class="img-fluid">
                                       </td>
                                       <td>
                                          <span class="fw-bold text-secondary fs-xs">Vegetable</span>
                                          <h6 class="mb-1 mt-1">Three Carrot Vegetables Peruvian Cuisine</h6>
                                          <div class="star-rating">
                                                <ul class="rating-fields fs-xs text-warning d-inline-flex align-items-center">
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="far fa-star"></i></li>
                                                </ul>
                                                <span class="fs-xs">( 3 reviews )</span>
                                          </div>
                                       </td>
                                       <td class="text-center">
                                          <span class="stock-btn text-dark fw-bold fs-xxs d-inline-block rounded-pill">In Stock</span>
                                       </td>
                                       <td class="text-end">
                                          <span class="price fw-bold text-dark">$918.00</span>
                                          <a href="#" class="btn btn-secondary btn-sm ms-5 rounded-1">Add to Cart</a>
                                          <a href="#" class="close-btn ms-3"><i class="fas fa-close"></i></a>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td class="text-center thumbnail">
                                          <img src="assets/img/products/thumb-sm-1.png" alt="product-thumb" class="img-fluid">
                                       </td>
                                       <td>
                                          <span class="fw-bold text-secondary fs-xs">Vegetable</span>
                                          <h6 class="mb-1 mt-1">Three Carrot Vegetables Peruvian Cuisine</h6>
                                          <div class="star-rating">
                                                <ul class="rating-fields fs-xs text-warning d-inline-flex align-items-center">
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="far fa-star"></i></li>
                                                </ul>
                                                <span class="fs-xs">( 3 reviews )</span>
                                          </div>
                                       </td>
                                       <td class="text-center">
                                          <span class="stock-btn text-dark fw-bold fs-xxs d-inline-block rounded-pill">In Stock</span>
                                       </td>
                                       <td class="text-end">
                                          <span class="price fw-bold text-dark">$918.00</span>
                                          <a href="#" class="btn btn-secondary btn-sm ms-5 rounded-1">Add to Cart</a>
                                          <a href="#" class="close-btn ms-3"><i class="fas fa-close"></i></a>
                                       </td>
                                    </tr>
                                    <tr>
                                       <td class="text-center thumbnail">
                                          <img src="assets/img/products/thumb-sm-1.png" alt="product-thumb" class="img-fluid">
                                       </td>
                                       <td>
                                          <span class="fw-bold text-secondary fs-xs">Vegetable</span>
                                          <h6 class="mb-1 mt-1">Three Carrot Vegetables Peruvian Cuisine</h6>
                                          <div class="star-rating">
                                                <ul class="rating-fields fs-xs text-warning d-inline-flex align-items-center">
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="fas fa-star"></i></li>
                                                   <li><i class="far fa-star"></i></li>
                                                </ul>
                                                <span class="fs-xs">( 3 reviews )</span>
                                          </div>
                                       </td>
                                       <td class="text-center">
                                          <span class="stock-btn text-dark fw-bold fs-xxs d-inline-block rounded-pill">In Stock</span>
                                       </td>
                                       <td class="text-end">
                                          <span class="price fw-bold text-dark">$918.00</span>
                                          <a href="#" class="btn btn-secondary btn-sm ms-5 rounded-1">Add to Cart</a>
                                          <a href="#" class="close-btn ms-3"><i class="fas fa-close"></i></a>
                                       </td>
                                    </tr>
                              </tbody>
                           </table>
                        </div>
                  </div>
               </div>
            </div>
         </section>

      </div>
   </div>
</div>
@endsection
