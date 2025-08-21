$(document).ready(function () {
	GetSearchEvents();
});
function GetSearchEvents(){
	$('#input_limit').on('change', function(event){
		SearchResult();
	});
	$('#submit_text_search').on('click', function(event){
		var text_search = $("#text_search").val();
		 if(text_search !=""){
			SearchResult();
		 }
	});
	 
	$('#text_search').on('keypress' , function(event){
	    if(event.which == 13) {
			var text_search = $("#text_search").val();
		 if(text_search !=""){
			SearchResult();
		 }
		}
	});
	$('.checkbox_category').on('change', function(event){
		SearchResult();
	});
	$('.checkbox_country').on('change', function(event){
		SearchResult();
	});
	if(use_condition==1){
		$('.checkbox_condition').on('change', function(event){
			SearchResult();
		});
	}
	$('.checkbox_membership').on('change', function(event){
		SearchResult();
	});
}
function SearchResult(){
	$("#search_result_div").html("<div style='text-align:center'><img src='https://toggar.com/uploads/facebook_wait.gif' /></div>")

	var product_or_users = $("#product_or_users").val();
// alert(url_cat_id);
var text_search = $("#text_search").val();
var allCategoryVals = [];
var allCountryVals = [];
var allConditionVals = [];
var allMembershipVals = [];

$('.checkbox_category').each(function() {
	if($(this).is(':checked')){
		allCategoryVals.push($(this).val());
	}
});
$('.checkbox_country').each(function() {
	if($(this).is(':checked')){
		allCountryVals.push($(this).val());
	}
});

$('.checkbox_membership').each(function() { 
	if($(this).is(':checked')){
		allMembershipVals.push($(this).val());
	}
}); 
var input_limit = $("#input_limit").val();
var search_type = $("#search_type_side_bar").val(); 
// alert(search_type);


if(product_or_users=="product"){
	var cat_id = $("#cat_id").val();
	var url_cat_id = $("#url_cat_id").val();
	var url_cat_keyword = $("#url_cat_keyword").val();
	$('.checkbox_condition').each(function() {
		if($(this).is(':checked')){
			allConditionVals.push($(this).val());
		}
	});
	$.ajax({
		url: "/product/productsearchresult",
		data: {input_limit:input_limit,cat_id:cat_id ,url_cat_id:url_cat_id,url_cat_keyword:url_cat_keyword ,title: text_search, allCategoryVals: allCategoryVals, allCountryVals: allCountryVals ,allConditionVals:allConditionVals,allMembershipVals:allMembershipVals},
		success: function (result) {
			$("#search_result_div").html(result);
			ListView();
		}
	});
	$.ajax({
		url: "/product/productsearchresultpaging",
		dataType: "json",
		data: {input_limit:input_limit ,cat_id:cat_id ,url_cat_id:url_cat_id,url_cat_keyword:url_cat_keyword ,title: text_search, allCategoryVals: allCategoryVals, allCountryVals: allCountryVals ,allConditionVals:allConditionVals,allMembershipVals:allMembershipVals},
		success: function (result) {
			$(".pagination").html(result['paging_text']);
			$(".paging_text_show").html(result['paging_text_show']);
		}
	});

}else{
	
	$.ajax({
		url: "/product/userssearchresult",
		data: {input_limit:input_limit ,search_type:search_type,text_search: text_search, allCategoryVals: allCategoryVals, allCountryVals: allCountryVals ,allMembershipVals:allMembershipVals},
		success: function (result) {
			$("#search_result_div").html(result);
		}
	});
	$.ajax({
		url: "/product/userssearchresultpaging",
		dataType: "json",
		data: {input_limit:input_limit ,search_type:search_type,text_search: text_search, allCategoryVals: allCategoryVals, allCountryVals: allCountryVals ,allMembershipVals:allMembershipVals},
		success: function (result) {
			$(".pagination").html(result['paging_text']);
			$(".paging_text_show").html(result['paging_text_show']);
		}
	});
}

}

$('.this_grid_view').on('click',function(){ 
	GridView();
});

$('.this_list_view').on('click',function(){ 
	ListView();
});


function GridView(){
	$(".this_list_view").removeClass("active");
	$(".this_grid_view").addClass("active");
	$(".order-list").fadeIn(500, function() {
		$(".order-list").removeClass("col-md-12");
		$(".order-list").addClass("col-md-6");
	});
	 //  $(".order-list").fadeIn(500, function() {
	 // });

}
function ListView(){
	$(".this_grid_view").removeClass("active");
	$(".this_list_view").addClass("active");
	$(".order-list").fadeIn(500, function() {
		$(".order-list").removeClass("col-md-6");
		$(".order-list").addClass("col-md-12");
	});
	  // $(".order-list").fadeIn(500, function() {
	  // });
	

}


$('#input_sorting').on('change',function(){ 
	var $divs = $("div.order-list");
	var A_Z = $("#input_sorting").val();
	if(A_Z == "A_Z"){
		var alphabeticallyOrderedDivs = $divs.sort(function(a,b){
			if( $(a).find(".thisTitle").text() > $(b).find(".thisTitle").text()){
				return 1;
			}else{
				return -1;
			}
		});
	}
	if(A_Z == "Z_A"){
		var alphabeticallyOrderedDivs = $divs.sort(function(a,b){
			if( $(a).find(".thisTitle").text() < $(b).find(".thisTitle").text()){
				return 1;
			}else{
				return -1;
			}
		});
	}
	
	$("#search_result_div_orders").html(alphabeticallyOrderedDivs);
});
