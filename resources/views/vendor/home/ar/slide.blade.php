<div class="vc_row wpb_row vc_row-fluid">
    <div class="wpb_column vc_column_container vc_col-sm-12">
        <div class="vc_column-inner ">
            <div class="wpb_wrapper">
                <section id="home" class="welcome_area welcome_default">
                    <div class="table">
                        <div class="table_cell">
                            <div class="container">
                                <div class="row">
                                    <div class="col-sm-7 col-md-6">
                                        <div class="welcome_text_area">
                                            <h2>
                                                كن بائعا على منصة Kshkat
                                                <br>
                                                الامارات العربيىة المتحدة
                                            </h2>
                                            <p class="d-right">
                                                جميع المنتجات والخدمات المعروضة علىKshkat هي من بائعين مستقلين!
                                            </p>
                                         <a class="btn btn-default btn-lg" href="{{ route('register',['locale'=>app()->getLocale()]) }}"> <i
                                                        class="icofont icofont-cart"></i> سجل كبائع</a></div>
                                          <a class="btn btn-default btn-lg" href="{{ route('signin',['locale'=>app()->getLocale()]) }}"> <i
                                                        class="icofont icofont-cart"></i> أدخل كبائع</a></div>
                                    </div>
                                    <div class="col-sm-4 col-md-5 col-sm-offset-1">
                                        <div class="welcome_area_thumb">
                                            <img width="350" src="{{ url('assets/images/shopping.png') }}">
                                            {{--<img
                                                    src="https://ninetheme.com/themes/blue/wp-content/uploads/2021/03/welcome-product-img.png"
                                                    alt="welcome-product-img.png">--}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>