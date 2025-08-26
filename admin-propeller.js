jQuery(document).ready(function ($) {
    let frame;

    $("#add-propeller-image").on("click", function (e) {
        e.preventDefault();

        if (frame) {
            frame.open();
            return;
        }

        frame = wp.media({
            title: "Select Images",
            button: { text: "Use these images" },
            multiple: true
        });

        frame.on("select", function () {
            const attachments = frame.state().get("selection").toJSON();
            attachments.forEach((att, index) => {
                const rowCount = $("#pd-images-list tr").length;
                const row = `
                <tr>
                    <td><img src="${att.url}" width="80" /></td>
                    <td><input type="text" name="propeller_images[${rowCount}][src]" value="${att.url}" style="width:100%;" /></td>
                    <td><input type="text" name="propeller_images[${rowCount}][width]" value="250px" style="width:80px;" /></td>
                    <td><input type="text" name="propeller_images[${rowCount}][inertia]" value="0.99" style="width:60px;" /></td>
                    <td><code>[propeller_image id="${rowCount}"]</code></td>
                    <td><button type="button" class="button remove-propeller-row">Remove</button></td>
                </tr>`;
                $("#pd-images-list").append(row);
            });
        });

        frame.open();
    });

    $(document).on("click", ".remove-propeller-row", function () {
        $(this).closest("tr").remove();
    });
});
