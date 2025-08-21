<section id="attrContent">
    <section id="first">
        <!-- category -->
        @if(!empty($categoryAttr))
            @foreach($categoryAttr as $item)
                @if(!empty($item->attribute_options))
                    @include('admin.product.edit.attribute_option_template',['options'=>$item->attribute_options,'name'=>$item->name,'has_color'=>$item->has_color,'id'=>$item->id])
                @endif
                @endforeach
        @endif
        <!-- child category -->
        @if(!empty($childCategoryAttr))
            @foreach($childCategoryAttr as $item)
                @if(!empty($item->attribute_options))
                    @include('admin.product.edit.attribute_option_template',['options'=>$item->attribute_options,'name'=>$item->name,'has_color'=>$item->has_color,'id'=>$item->id])
                @endif
            @endforeach
        @endif
        <!-- sub category -->
        @if(!empty($subCategoryAttr))
            @foreach($subCategoryAttr as $item)
                @if(!empty($item->attribute_options))
                    @include('admin.product.edit.attribute_option_template',['options'=>$item->attribute_options,'name'=>$item->name,'has_color'=>$item->has_color,'id'=>$item->id])
                @endif
            @endforeach
        @endif
        <a href="#" class="add-btn float-right next">
            {{ __('Next') }}
        </a>
    </section>
    <section id="second" style="display: none">
        <form method="post" id="formProductAttrModal">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>{{ __('Default') }}</th>
                <th>{{ __('Name') }}</th>
                <th>{{ __('Extra Price') }}</th>
                <th>{{ __('Qty') }}</th>
            </tr>
            </thead>
            <tbody></tbody>
        </table>
        <button href="#" class="add-btn float-right save">
            {{ __('Save') }}
        </button>
        <a href="#" class="add-btn float-right back"  style="margin-right: 10px">
            {{ __('Back') }}
        </a>
        </form>
    </section>
</section>