<script type="text/javascript">
    $(document).ready(function() {
        $(document).on("click", ".open-attribute-modal", function(e) {
            console.log("hhhh");
            e.preventDefault();
            // $("#productAttributeModal").modal('toggle');
            $('#productAttributeModal').modal();

            @if (!isset($data))
                if ($.trim($("#productAttributeModal #second form tbody").html()) != "") {
                    $("#productAttributeModal #first").hide();
                    $("#productAttributeModal #second").show();
                } else {
                    var category_id = $("select[name=category_id]").val();
                    var sub_category_id = $("select[name=subcategory_id]").val();
                    var child_category_id = $("select[name=childcategory_id]").val();
                    $("#productAttributeModal .modal-body").html(
                        '<img style="display:block;margin:auto" src="{{ asset('assets/images/' . $gs->admin_loader) }}" class="img-loading">'
                        );
                    $.ajax({
                       "url": "{{ url('/vendor/products/view-attribute') }}",
                        "type": "POST",
                        "dataType": "JSON",
                        "data": {
                            "_token": "{{ csrf_token() }}",
                            "product_id": "{{ isset($data) ? $data->id : 0 }}",
                            "category_id": category_id,
                            "sub_category_id": sub_category_id,
                            "child_category_id": child_category_id
                        },
                        "success": function(data) {
                            $("#productAttributeModal .modal-body").html(data.template);
                        }
                    });
                }
            @endif

            @if (isset($data))
                var self = $(this);
                $("#productAttributeModal").modal('toggle');
                var category_id = $("select[name=category_id]").val();
                var sub_category_id = $("select[name=subcategory_id]").val();
                var child_category_id = $("select[name=childcategory_id]").val();
                $("#productAttributeModal .modal-body").html(
                    '<img style="display:block;margin:auto" src="{{ asset('assets/images/' . $gs->admin_loader) }}" class="img-loading">'
                    );
                $.ajax({
                   "url": "{{ url('/vendor/products/view-attribute') }}",
                    "type": "POST",
                    "dataType": "JSON",
                    "data": {
                        "_token": "{{ csrf_token() }}",
                        "product_id": "{{ isset($data) ? $data->id : 0 }}",
                        "category_id": category_id,
                        "sub_category_id": sub_category_id,
                        "child_category_id": child_category_id
                    },
                    "success": function(data) {
                        $("#productAttributeModal .modal-body").html(data.template);
                    }
                });
            @endif
            
            //   console.log('kjj');

        });
        //attrContent
        console.log('kjj12');
        $(document).off("click", "#attrContent .next");
        $(document).on("click", "#attrContent .next", function(e) {
            var self = $(this);
            e.preventDefault();
            $("#attrContent #first").hide();
            $("#attrContent #second").show();
            var first_checkbox = $("#attrContent #first .product-attribute-option:checked:first");
            var first_row = first_checkbox.closest(".product-attribute-row").data("id");
            var max_checkbox = 0;
            var max_id = 0;
            var data = {};
            var groups_ids = [];
            $("#attrContent .product-attribute-row").each(function() {
                if ($(this).find(".product-attribute-option:checked").length > max_checkbox) {
                    max_checkbox = $(this).find(".product-attribute-option:checked").length;
                    max_id = $(this).data("id");
                }
                if ($(this).find(".product-attribute-option:checked").length > 0) {
                    groups_ids.push($(this).data("id"));
                }
            });
            if (max_id != 0) {
                $("#attrContent .product-attribute-row").each(function(i) {
                    $("#productAttributeModal #attrContent #second tbody").html(
                        '<img style="display:block;margin:auto src="{{ asset('assets/images/' . $gs->admin_loader) }}" class="img-loading">'
                        );
                    //for checkbox
                    var temp_data = [];
                    var id = $(this).data("id");
                    $(this).find(".product-attribute-option:checked").each(function() {
                        var selectedOption = $(this);
                        var temp = {
                            'id': $(this).val(),
                            'name': $(this).next().val(),
                            'color': $(this).next().next().val(),
                             'image_id': $(this).siblings('.selected-image-id').val(), // Add image_id here
                            'image_url': $(this).siblings('.js-example-basic-single').find('option:selected').data('image') 

                        };
                        temp_data.push(temp);
                    });
                    data[id] = temp_data;
                });
                $("#productAttributeModal #attrContent #second tbody").html(
                    '<tr><td colspan="4"><img style="display:block;margin:auto" src="{{ asset('assets/images/' . $gs->admin_loader) }}" class="img-loading"></td></tr>'
                    );
                $.ajax({
                      "url": "{{ url('/vendor/products/get-attribute') }}",
                    "type": "POSt",
                    "dataType": "JSON",
                    "data": {
                        "_token": "{{ csrf_token() }}",
                        "data": data,
                        "product_id": "{{ isset($data) ? $data->id : 0 }}",
                    },
                    "success": function(data) {
                        if (data.result.length != 0) {
                            var template = "";
                            for (var i = 0; i < data.result.length; i++) {
                                //for create
                                @if (!isset($data))
                                    //combine data
                                    var ids = "";
                                    if (data.result[i].data.length > 0) {
                                        for (var dd = 0; dd < data.result[i].data
                                            .length; dd++) {
                                            ids += data.result[i].data[dd].id + "_";
                                        }
                                        ids = ids.slice(0, -1);
                                    }
                                    var is_default = "";
                                    var price = 0;
                                    var qty = 0;
                                    if (ids != "") {
                                        $("#product_attribute_temp_process .info").each(
                                            function() {
                                                if (ids == $(this).attr("data-id")) {
                                                    if ($(this).attr("data-default") ==
                                                        1) {
                                                        is_default =
                                                        "checked='checked'";
                                                    }
                                                    price = $(this).attr("data-price");
                                                    qty = $(this).attr("data-qty");
                                                }
                                            });
                                    }


                                    template += "<tr>";
                                    template += "<td><input class='is-default' value='" +
                                        i + "' " + is_default +
                                        " type='radio' name='is_default' required>";
                                    template +=
                                        "<input class='data' type='hidden' name='data[]' value='" +
                                        JSON.stringify(data.result[i].data) + "' >";
                                    template +=
                                        "<input class='id' type='hidden' name='id[]' value='" +
                                        data.result[i].id + "' >";

                                    template += "</td>";
                                    template +=
                                        "<td><input required  type='text' class='form-control name' name='name[]' value='" +
                                        data.result[i].name + "'></td>";
                                    template += "<td><input required value='" + price +
                                        "' type='text' class='form-control price' name='price[]'><small>{{ '(' . __('In') . ' ' . $sign->name . ')' }}</small></td>";
                                    template += "<td><input required value='" + qty +
                                        "' type='text' class='form-control qty' name='qty[]'></td>";
                                    template += "</tr>";
                                @endif

                                //for edit
                                @if (isset($data))
                                    var is_default = '';
                                    if (data.result[i].is_default == 1) {
                                        is_default = "checked='checked'";
                                    }
                                    template += "<tr>";
                                    template += "<td><input class='is-default' value='" +
                                        i + "' " + is_default +
                                        " type='radio' name='is_default' required>";
                                    template +=
                                        "<input class='data' type='hidden' name='data[]' value='" +
                                        JSON.stringify(data.result[i].data) + "' >";
                                    template +=
                                        "<input class='id' type='hidden' name='id[]' value='" +
                                        data.result[i].id + "' >";

                                    template += "</td>";
                                    template +=
                                        "<td><input required  type='text' class='form-control name' name='name[]' value='" +
                                        data.result[i].name + "'></td>";
                                    template += "<td><input required value='" + Math.round(
                                            data.result[i].price * {{ $sign->value }}, 2
                                            ) +
                                        "' type='text' class='form-control price' name='price[]'><small>{{ '(' . __('In') . ' ' . $sign->name . ')' }}</small></td>";
                                    template += "<td><input required value='" + data.result[
                                            i].qty +
                                        "' type='text' class='form-control qty' name='qty[]'></td>";
                                    template += "</tr>";
                                @endif
                            }
                            //add groups
                            if (groups_ids.length > 0) {
                                template += "<tr>";
                                for (var i = 0; i < groups_ids.length; i++) {
                                    template +=
                                        "<td><input type='hidden' name='group_id[]' value='" +
                                        groups_ids[i] + "'></td>";
                                }
                                template += "</tr>";
                            }
                            $("#productAttributeModal #attrContent #second tbody").html(
                                template);
                        }
                    }
                });
            }

        });
        $(document).off("click", "#attrContent .back");
        $(document).on("click", "#attrContent .back", function(e) {
            var self = $(this);
            e.preventDefault();
            $("#attrContent #first").show();
            $("#attrContent #second").hide();
        });
        $(document).off("submit", "#attrContent #second form");
        $(document).on("submit", "#attrContent #second form", function(e) {
            console.log('hhhhhhhhhhhhhhrrr');
            @if (!isset($data))
      console.log('hhhhhhhhhhhhhh1');
                var self = $(this);
                // if (self.find("input[name=product_id]").length != 0) {
                    // Get form
                    console.log('hhhhhhhhhhhhhh155');
                    console.log(form,'form'); // log the form
               console.log(self.find("input[name=product_id]"),'product_id');
                    var form = self[0];
                    // FormData object
                    var data = new FormData(form);
                    console.log(data,'data');
                    // If you want to add an extra field for the FormData
                    data.append("_token", "{{ csrf_token() }}");
                    data.append("product_id", self.find("input[name=product_id]").val());
                    self.find(".save").attr("disabled", "disabled");
                    self.find(".save").text("{{ __('Processing...') }}");
                    e.preventDefault();
                    console.log('kmj');
                    $.ajax({
                       
                          "url": "{{ url('/vendor/products/save-attribute') }}",
                        "type": "POST",
                        "dataType": "JSON",
                        data: data,
                        processData: false,
                        contentType: false,
                        cache: false,
                        "success": function() {
                            toastr.success(
                                '{{ __('Attributes was saved successfully.') }}');
                            $("#productAttributeModal").modal('hide');
                            self.find(".save").removeAttr("disabled");
                            self.find(".save").text("{{ __('Save') }}");
                        },
                        
                        "error": function() {
                            self.find(".save").removeAttr("disabled");
                            self.find(".save").text("{{ __('Save') }}");
                        }
                    });
                // } else {
                //     console.log('hhhhhhhhhhhhhh1');
                //     process_on_create();
                //     $("#productAttributeModal").modal('hide');
                //     e.preventDefault();
                // }
            @endif


            @if (isset($data))
            console.log('hhhhhhhhhhhhhh2');
                var self = $(this);
                // Get form
                var form = self[0];
                // FormData object
                var data = new FormData(form);
                // If you want to add an extra field for the FormData
                data.append("_token", "{{ csrf_token() }}");
                data.append("product_id", "{{ isset($data) ? $data->id : 0 }}");
                self.find(".save").attr("disabled", "disabled");
                self.find(".save").text("{{ __('Processing...') }}");
                e.preventDefault();
                $.ajax({
                   
                     "url": "{{ url('/vendor/products/save-attribute') }}",
                    "type": "POST",
                    "dataType": "JSON",
                    data: data,
                    processData: false,
                    contentType: false,
                    cache: false,
                    "success": function() {
                        toastr.success('{{ __('Attributes was saved successfully.') }}');
                        $("#productAttributeModal").modal('hide');
                        self.find(".save").removeAttr("disabled");
                        self.find(".save").text("{{ __('Save') }}");
                    },
                    "error": function() {
                        self.find(".save").removeAttr("disabled");
                        self.find(".save").text("{{ __('Save') }}");
                    }
                });
            @endif
        });

        //process on create product
        function process_on_create() {
            if ($("#product_attribute_temp_process").length == 0) {
                $("body").append("<div id='product_attribute_temp_process'></div>");
            }
            //define object
            var product_attribute_temp_process = $("#product_attribute_temp_process");
            //remove object
            product_attribute_temp_process.html('');
            var form = $("#attrContent #second form");
            try {
                $("#formProductAttrModal").find("tr").each(function() {
                    if ($(this).find(".data").length > 0) {
                        var temp_json = JSON.parse($(this).find(".data").val());
                        var ids = "";
                        if (temp_json.length != 0) {
                            for (var i = 0; i < temp_json.length; i++) {
                                ids += temp_json[i].id + "_";
                            }
                        }
                        ids = ids.slice(0, -1);
                        var default_ = 0;
                        if ($(this).find(".is-default").is(":checked")) {
                            default_ = 1;
                        }
                        var price = $(this).find(".price").val();
                        var qty = $(this).find(".qty").val();
                        //push
                        $("#product_attribute_temp_process").append(
                            "<input type='hidden' class='info' data-id='" + ids +
                            "' data-default='" + default_ + "' data-price='" + price +
                            "' data-qty='" + qty + "' >");
                    }
                });
            } catch (err) {
                console.log(err);
            }
        }
    });
</script>
