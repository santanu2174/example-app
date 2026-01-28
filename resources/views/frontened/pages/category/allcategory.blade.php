@extends('frontened.master')

@section('content')
<!-- ================================
    START BREADCRUMB AREA
================================= -->
<section class="breadcrumb-area section-padding img-bg-2">
    <div class="overlay"></div>
    <div class="container">
        <div class="breadcrumb-content d-flex flex-wrap align-items-center justify-content-between">
            <div class="section-heading">
                <h2 class="section__title text-white">All Category</h2>
            </div>
            <ul class="generic-list-item generic-list-item-white generic-list-item-arrow d-flex flex-wrap align-items-center">
                <li><a href="{{ route('frontend.home') }}">Home</a></li>
                <li>All Category</li>
            </ul>
        </div><!-- end breadcrumb-content -->
    </div><!-- end container -->
</section><!-- end breadcrumb-area -->
<!-- ================================
    END BREADCRUMB AREA
================================= -->

<!--======================================
        START CATEGORY AREA
======================================-->
<section class="category-area section--padding">
    <div class="container">
        <div class="category-wrapper">
            <div class="row">
                @foreach($categories as $category)
                <div class="col-lg-4 responsive-column-half">
                    <div class="category-item">
                        <img class="cat__img lazy" src="{{ asset('frontened/images/img-loading.png') }}" data-src="{{ !empty($category->image) ? url($category->image) : asset('frontened/images/img-loading.png') }}" alt="Category image">
                        <div class="category-content">
                            <div class="category-inner">
                                <h3 class="cat__title"><a href="{{ route('category.courses', ['id' => $category->id, 'slug' => $category->slug]) }}">{{ $category->name }}</a></h3>
                                <p class="cat__meta">{{ count($category->courses) }} courses</p>
                                <a href="{{ route('category.courses', ['id' => $category->id, 'slug' => $category->slug]) }}" class="btn theme-btn theme-btn-sm theme-btn-white">Explore<i class="la la-arrow-right icon ml-1"></i></a>
                            </div>
                        </div><!-- end category-content -->
                    </div><!-- end category-item -->
                </div><!-- end col-lg-4 -->
                @endforeach
            </div><!-- end row -->
        </div><!-- end category-wrapper -->
    </div><!-- end container -->
</section><!-- end category-area -->
<!--======================================
        END CATEGORY AREA
======================================-->
@endsection