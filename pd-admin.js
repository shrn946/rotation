jQuery(document).ready(function($){
    var frame;

    // Add new image field
    $("#pd-add-image").on("click", function(e){
        e.preventDefault();
        var id = Date.now(); // unique id
        var li = '<li>' +
            '<input type="hidden" name="pd_images['+id+'][url]" class="pd-image-input" />' +
            '<img src="" class="pd-preview" style="display:none; max-width:120px; border:1px solid #ccc; padding:3px; border-radius:6px;" /> ' +

            '<label>Inertia: ' +
                '<select name="pd_images['+id+'][inertia]">' +
                    '<option value="0.99" selected>0.99 (Realistic)</option>' +
                    '<option value="1">1 (Infinite)</option>' +
                '</select>' +
            '</label> ' +

            '<code>[propeller_image id="'+id+'"]</code> ' +
            '<button type="button" class="button pd-upload">Upload</button> ' +
            '<button type="button" class="button pd-remove">Remove</button>' +
            '</li>';
        $("#pd-images-list").append(li);
    });

    // Upload/Change image
    $("#pd-images-list").on("click", ".pd-upload", function(e){
        e.preventDefault();
        var button = $(this);
        var input = button.siblings(".pd-image-input");
        var preview = button.siblings(".pd-preview");

        if(frame) frame.close();
        frame = wp.media({
            title: "Select or Upload Image",
            button: { text: "Use this image" },
            multiple: false
        });
        frame.on("select", function(){
            var attachment = frame.state().get("selection").first().toJSON();
            input.val(attachment.url);
            preview.attr("src", attachment.url).show();
        });
        frame.open();
    });

    // Remove image field
    $("#pd-images-list").on("click", ".pd-remove", function(e){
        e.preventDefault();
        $(this).closest("li").remove();
    });
});
