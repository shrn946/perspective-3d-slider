jQuery(document).ready(function ($) {
    let frame;
    const input = $("#wp3dslider_images");
    const preview = $("#wp3dslider-preview");

    // Upload images
    $(".wp3dslider-upload").on("click", function (e) {
        e.preventDefault();
        if (frame) { frame.open(); return; }

        frame = wp.media({
            title: "Select Images",
            button: { text: "Use Images" },
            multiple: true
        });

        frame.on("select", function () {
            const attachments = frame.state().get("selection").toJSON();
            attachments.forEach(att => {
                const url = att.sizes.thumbnail ? att.sizes.thumbnail.url : att.url;
                preview.append(`
                    <li class="wp3dslider-preview-item" data-url="${att.url}">
                        <img src="${url}" />
                        <span class="wp3dslider-remove">&times;</span>
                    </li>
                `);
            });
            updateInput();
        });

        frame.open();
    });

    // Remove image
    preview.on("click", ".wp3dslider-remove", function () {
        $(this).closest("li").remove();
        updateInput();
    });

    // Drag & Drop reorder
    preview.sortable({
        update: updateInput
    });

    function updateInput() {
        const urls = [];
        preview.find("li").each(function () {
            urls.push($(this).data("url"));
        });
        input.val(urls.join(","));
    }
});
