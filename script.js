$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Add post (admin)
$("#addPost").click(function () {
    $.post("post_action.php", {
        action: "add",
        title: $("#title").val(),
        content: $("#content").val()
    }, function () {
        location.reload();
    });
});

// Delete post
$(".deletePost").click(function () {
    $.post("post_action.php", {
        action: "delete",
        id: $(this).data("id")
    }, function () {
        location.reload();
    });
});

// Add comment (public)
$(".addComment").click(function () {
    let box = $(this).closest(".card-body");
    $.post("comment.php", {
        post_id: $(this).data("id"),
        name: box.find(".name").val(),
        comment: box.find(".comment").val()
    }, function () {
        location.reload();
    });
});
