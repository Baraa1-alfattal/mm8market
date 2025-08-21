<style>
    ul.megamenu>li>a img {
        width: 20px !important;
        height: 20px !important;
        display: inline-block;
    }

</style>
@if (!isset($is_home_page))
    <style>
        .common-home .header-bottom-left .so-vertical-menu ul.megamenu {
            display: none;
        }

    </style>
@endif
<ul class="megamenu">

    @if (!empty($categories))
        @foreach ($categories as $category)
            <li class="item-vertical style1 with-sub-menu hover">
                <a href="{{ route('front.category', $category->slug) }}" class="clearfix">
                    <span>
                        <img src="{{ asset('assets/images/categories/' . $category->photo) }}" alt="">

                        {{ $lang == 'en' ? $category->name : $category["name_$lang"] }}
                    </span>
                </a>

                <div class="sub-menu" data-subwidth="100" style="width: 897px; display: none; right: 0px;">
                    <div class="content" style="display: none;">
                        <div class="row">
                            <div class="col-sm-8">
                                <div class="categories ">
                                    <div class="row">
                                        <div class="col-sm-6 static-menu">
                                            @php
                                                $count = 0;
                                            @endphp
                                            @foreach ($category->subs()->whereStatus(1)->get()
    as $subcat)
                                                @if (count($subcat->childs) > 0)
                                                    @if ($count++ % 2 == 0)
                                                        <div class="menu">
                                                            <ul>
                                                                <li>
                                                                    @if (count($subcat->childs) > 0)
                                                                        <a href="en/product/category96c0.html?cat_id=196&amp;keyword="
                                                                            class="main-menu">
                                                                            {{ $lang == 'en' ? $subcat->name : $subcat["name_$lang"] }}
                                                                        </a>
                                                                    @else
                                                                        <a href="#">
                                                                            {{ $lang == 'en' ? $subcat->name : $subcat["name_$lang"] }}
                                                                        </a>
                                                                    @endif
                                                                    @if (count($subcat->childs) > 0)
                                                                        <ul>
                                                                            @foreach ($subcat->childs()->whereStatus(1)->get()
    as $childcat)
                                                                                <li>
                                                                                    <a
                                                                                        href="{{ route('front.childcat', ['slug1' => $category->slug, 'slug2' => $subcat->slug, 'slug3' => $childcat->slug]) }}">
                                                                                        {{ $lang == 'en' ? $childcat->name : $childcat["name_$lang"] }}
                                                                                    </a>
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>
                                                                    @endif
                                                                </li>

                                                            </ul>
                                                        </div>
                                                    @endif
                                                @else
                                                    <div class="menu">
                                                        <ul>
                                                            <li>
                                                                @if (count($subcat->childs) > 0)
                                                                    <a href="en/product/category96c0.html?cat_id=196&amp;keyword="
                                                                        class="main-menu">
                                                                        {{ $lang == 'en' ? $subcat->name : $subcat["name_$lang"] }}
                                                                    </a>
                                                                @else
                                                                    <a href="#">
                                                                        {{ $lang == 'en' ? $subcat->name : $subcat["name_$lang"] }}
                                                                    </a>
                                                                @endif
                                                                @if (count($subcat->childs) > 0)
                                                                    <ul>
                                                                        @foreach ($subcat->childs()->whereStatus(1)->get()
    as $childcat)
                                                                            <li>
                                                                                <a
                                                                                    href="product/category6fed.html?cat_id=197&amp;keyword=">
                                                                                    {{ $lang == 'en' ? $childcat->name : $childcat["name_$lang"] }}
                                                                                </a>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                @endif
                                                            </li>

                                                        </ul>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="col-sm-6 static-menu">
                                            @php
                                                $count = 0;
                                            @endphp
                                            @foreach ($category->subs()->whereStatus(1)->get()
    as $subcat)
                                                @if (count($subcat->childs) > 0)
                                                    @if ($count++ % 2 != 00)
                                                        <div class="menu">
                                                            <ul>
                                                                <li>
                                                                    @if (count($subcat->childs) > 0)
                                                                        <a href="en/product/category96c0.html?cat_id=196&amp;keyword="
                                                                            class="main-menu">
                                                                            {{ $lang == 'en' ? $subcat->name : $subcat["name_$lang"] }}</a>
                                                                    @else
                                                                        <a href="#">
                                                                            {{ $lang == 'en' ? $subcat->name : $subcat["name_$lang"] }}</a>
                                                                    @endif
                                                                    @if (count($subcat->childs) > 0)
                                                                        <ul>
                                                                            @foreach ($subcat->childs()->whereStatus(1)->get()
    as $childcat)
                                                                                <li>
                                                                                    <a
                                                                                        href="product/category6fed.html?cat_id=197&amp;keyword=">
                                                                                        {{ $lang == 'en' ? $childcat->name : $childcat["name_$lang"] }}
                                                                                    </a>
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>
                                                                    @endif
                                                                </li>

                                                            </ul>
                                                        </div>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="row img-banner"><a href="#">
                                        <img src="{{ asset('assets/images/categories/' . $category->photo) }}"
                                            alt="{{ $lang == 'en' ? $category->name : $category["name_$lang"] }}">
                                    </a></div>
                            </div>
                        </div>
                    </div>
            </li>
        @endforeach
    @endif
    <!--End-.style1 .with-sub-menu-->
    <!--menu-->
    <!--End-menu-->
</ul>
