// alert("JS Loaded");
function loadBusinesses(){
    $.get("ajax/get_business.php", function(data){
        console.log("DATA RECEIVED:", data);  // ADD THIS
        $("#businessTable").html(data);

        $('.avg-rating').raty({
            readOnly: true,
            half: true,
            path: 'https://cdnjs.cloudflare.com/ajax/libs/raty/3.1.1/images',
            score: function() {
                return $(this).attr('data-score');
            }
        });
    });
}

$(document).ready(function(){
    loadBusinesses();   // ✅ ADD THIS LINE

    $("#businessForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "ajax/add_business.php",
        method: "POST",
        data: $(this).serialize(),
        success: function(response){
            $("#businessModal").modal("hide");
            $("#businessForm")[0].reset();
            loadBusinesses(); // reload table
        }
    });
    });

    $(document).on("click", ".editBtn", function(){

    let id = $(this).data("id");

    $.post("ajax/get_single_business.php", {id:id}, function(data){

        let res = JSON.parse(data);

        $("#business_id").val(res.id);
        $("input[name='name']").val(res.name);
        $("textarea[name='address']").val(res.address);
        $("input[name='phone']").val(res.phone);
        $("input[name='email']").val(res.email);

        $("#modalTitle").text("Edit Business");

        let modal = new bootstrap.Modal(document.getElementById('businessModal'));
        modal.show();
    });
    });

    $(document).on("click", ".deleteBtn", function(){

    let id = $(this).data("id");

    if(confirm("Are you sure you want to delete this business?")){

        $.post("ajax/delete_business.php", {id:id}, function(response){
            loadBusinesses();  // reload table without refresh
        });

    }
    });

    $(document).on("click", ".rating-click", function(){

        let id = $(this).data("id");

        $("#rating_business_id").val(id);

        $("#ratingForm")[0].reset();

        $('#userRating').empty();

        $('#userRating').raty({
            half: true,
            scoreName: 'rating',
            path: 'https://cdnjs.cloudflare.com/ajax/libs/raty/3.1.1/images'
        });

        let modal = new bootstrap.Modal(document.getElementById('ratingModal'));
        modal.show();
    });

    $("#ratingForm").submit(function(e){

    e.preventDefault();

    $.ajax({
        url: "ajax/save_rating.php",
        method: "POST",
        data: $(this).serialize(),
        success: function(response){

            let res = JSON.parse(response);

            var modal = bootstrap.Modal.getInstance(
                document.getElementById('ratingModal')
            );
            modal.hide();

            loadBusinesses();  // refresh table (NO page refresh)
        }
    });
});
});