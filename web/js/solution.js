function formatAmountAsCurrency(amountToFormat) {
    try {
        var amount = parseAmount(amountToFormat);
        var amount_2dp = amount.toFixed(2);
        return addCommas(amount_2dp);
    } catch (err) {
        console.log("exception: " + err.message);
    }
}

function previewImage_Selfie(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $('#preview_img_selfie')
                    .attr('src', e.target.result)
//                    .width(50)
//                    .height(50);
        };

        reader.readAsDataURL(input.files[0]);
    }
}

function previewImage_IdFront(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $('#preview_img_idfront')
                    .attr('src', e.target.result);
        };

        reader.readAsDataURL(input.files[0]);
    }
}

function previewImage_IdBack(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $('#preview_img_idback')
                    .attr('src', e.target.result);
        };

        reader.readAsDataURL(input.files[0]);
    }
}

function previewImage_CoverImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $('#preview_img_coverimage')
                    .attr('src', e.target.result);
        };

        reader.readAsDataURL(input.files[0]);
    }
}

function loadDashboard() {
    ajaxObj = $.ajax({
        type: 'GET',
        url: '/merchants/accounts',
        success: function (data) {
            //  console.log(data);

            console.log("success loading dashboard data::");

            $(".account_scrolling_wrapper_flexbox").empty();
            $('.account_scrolling_wrapper_flexbox').html("");
            $('.account_scrolling_wrapper_flexbox').append("")
            
        }
    });
}

$(document).ready(function () {
    var page = $('#frmPage #dashboardpage').val();

    if (page) {
        console.log(">>>>>...Hello Dash");

        loadDashboard();
    }

    $('ul.navbar-nav > li')
            .click(function (e) {
                console.log(">>>>>Hello click here");
                $('ul.navbar-nav > li')
                        .removeClass('side_nav_active');
                $(this).addClass('side_nav_active');
            });

    $('#btn-create-album').click(function (e) {

        e.preventDefault();

        $("#create-album-form").trigger("reset");

        $('#modal-create-album').modal('show');

        return false;

    });

    $('#btn-modal-close-create-album').click(function (e) {

        e.preventDefault();

        $('#modal-create-album').modal('hide');

        return false;

    });

    $('#btn-create-content').click(function (e) {

        e.preventDefault();

        $("#create-content-form").trigger("reset");

        $('#modal-create-content').modal('show');

        return false;

    });

    $('#modal-create-content').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var releaseId = button.data('release-id'); // Extract release ID from data-* attributes
        var modal = $(this);
        modal.find('#content-release-id').val(releaseId); // Set the release ID in the hidden input
    });

    $('#btn-modal-close-create-content').click(function (e) {

        e.preventDefault();

        $('#modal-create-content').modal('hide');

        return false;

    });
    
    $('#btn-withdraw-mpesa').click(function (e) {

        e.preventDefault();

        $("#withdraw-mpesa-form").trigger("reset");

        $('#modal-withdraw-mpesa').modal('show');

        return false;

    });

    $('#btn-modal-close-withdraw-mpesa').click(function (e) {

        e.preventDefault();

        $('#modal-withdraw-mpesa').modal('hide');

        return false;

    });
    
    $('#btn-withdraw-bank').click(function (e) {

        e.preventDefault();

        $("#withdraw-bank-form").trigger("reset");

        $('#modal-withdraw-bank').modal('show');

        return false;

    });

    $('#btn-modal-close-withdraw-bank').click(function (e) {

        e.preventDefault();

        $('#modal-withdraw-bank').modal('hide');

        return false;

    });
});

$(function () {
//    "use strict";
//    console.log(">>>>>Hello");
//    var navItems = document.querySelectorAll(".side_nav_menu_item");
//    console.log(">>>>>Hello::" + navItems.length);
//    for (var i = 0; i < navItems.length; i++) {
//        navItems[i].addEventListener("click", function () {
//            console.log(">>>>>Hello click");
//            this.classList.add("side_nav_active");
//        });
//    }
});