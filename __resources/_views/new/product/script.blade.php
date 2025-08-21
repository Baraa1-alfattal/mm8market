<script type="text/javascript">
    $(document).ready(function () {
        $(document).on("change", ".content-color select", function (e) {
            var self = $(this);
            var main_id = "";
            $(".content-color select").each(function () {
                main_id += $(this).val() + "_";
            });
            main_id = main_id.slice(0, -1);
            $("#main_idd").val(main_id);
            var extra_price = $(".product-options .option-row[data-options-id='" + main_id + "']").data('price');
            var qty = $(".product-options .option-row[data-options-id='" + main_id + "']").data('qty');
            //set price and qty
            $(".product-options input[name=max_qty]").val(qty);
            $(".product-options input[name=extra_price]").val(extra_price);
            var oldPrice = Number($('#main_price').val()) + Number(extra_price);
            //set max qty
            $(".product-content .actions .input-number").attr("max", qty);
            $(".product-content .actions .input-number").val(1);
            $("#product_price_text").html(oldPrice.toFixed(2));
            $("#product_number").attr("max", qty);
            $("#product_number").val(1);
            if (Number(qty) == 0) {
                $(".out-of-stock-div").show();
                $(".in-stock-div").hide();
                $("#product_number").attr("disabled", "disabled");
                $("#add_to_cart_btn").attr("disabled", "disabled");
            } else {
                $(".out-of-stock-div").hide();
                $(".in-stock-div").show();
                $("#product_number").removeAttr("disabled");
                $("#add_to_cart_btn").removeAttr("disabled");
            }
        });
        //add to cart
        $(document).on("click", "#add_to_cart_btn", function (e) {
            var self = $(this);
            e.preventDefault();
            var id = self.data("product-id");
            var qty = $("#product_number").val();
            var mainPrice = 0;
            var main_id = "";
            $(".content-color select").each(function () {
                main_id += $(this).val() + "_";
            });
            main_id = main_id.slice(0, -1);
            main_id = $(".product-options .option-row[data-options-id='" + main_id + "']").data("main-id");

            if (main_id == undefined || main_id == "undefined") {
                main_id = "";
            }else{
                mainPrice = $(".product-options .option-row[data-main-id='" + main_id + "']").data("price");
            }
            self.attr("disabled", "disabled");
            $.ajax({
                "url": "{{ url('addnumcart') }}",
                "type": "GET",
                "dataType": "JSON",
                "data": {
                    "id": id,
                    "qty": qty,
                    "size": "",
                    "color": "",
                    "size_qty": "",
                    "size_price": "",
                    "size_key": "",
                    "keys": "",
                    "values": "",
                    "prices": "",
                    "vendo_offer_price": "",
                    "main_id": main_id,
                    "mainPrice": mainPrice
                },
                "success": function (data) {
                    toastr.success('{{ $langg->add_cart }}');
                    $("#header_content_cart").html(data.cart);
                    $(".membership .badge").html(data.cart_count);
                    self.removeAttr("disabled");
                },
                "error": function () {
                    self.removeAttr("disabled");
                }
            });
        });
        //remove-from-cart-popup
        $(document).on("click", ".remove-from-cart-popup", function (e) {
            var self = $(this);
            e.preventDefault();
            $.ajax({
                "url": self.attr("href"),
                "type": "GET",
                "dataType": "JSON",
                "data": {},
                "success": function (data) {
                    toastr.success('Successfully removed from cart');
                    $("#header_content_cart").html(data.cart);
                    $(".membership .badge").html(data.cart_count);
                    //self.closest("li").remove();
                },
                "error": function () {
                    //self.closest("li").remove();
                }
            });
        });
    });
</script>