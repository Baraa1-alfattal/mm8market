<!--featured-products-->
<div class="featured-products">
    <div class="container">
        <div class="row">
            <div class="module cus-style-supper-cate ">
                <!--header-->
                <div class="header">
                    <h3 class="modtitle">
                        <span class="icon-color">
                            <i class="fa fa-product-hunt"></i></i>{{ $langg->lang849 }} </span>
                        <strong class="line-color"></strong>
                        <div class="controls hidden-xs">
                            <a class="left fa fa-chevron-left btn btn-success" href="#carousel-example_2"
                                data-slide="prev"></a>
                            <a class="right fa fa-chevron-right btn btn-success" href="#carousel-example_2"
                                data-slide="next"></a>
                        </div>
                    </h3>
                </div>
                <!--End-header-->
                <!--products-list-->
                <div class="products-list list">
                    <div id="carousel-example_3" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner">
                            @include('new.home.product_template', ['products' => $user_products])
                        </div>
                    </div>
                </div>
                <!-- End-products-list -->
            </div>
        </div>
    </div>
</div>
<!-- End-featured-products -->
