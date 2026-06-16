/* global wp, jQuery */
(function ($) {
  function initImageField($wrap) {
    const inputId = $wrap.data("input-id");
    const $input = $("#" + inputId);
    const $preview = $wrap.find(".mwm-term-image-preview");
    const $remove = $wrap.find(".mwm-term-image-remove");
    const $upload = $wrap.find(".mwm-term-image-upload");

    function setPreview(html) {
      $preview.html(html || "");
    }

    function setRemoveVisible(visible) {
      if (visible) $remove.show();
      else $remove.hide();
    }

    $upload.on("click", function (e) {
      e.preventDefault();

      const frame = wp.media({
        title: "Selecciona una imagen",
        button: { text: "Usar esta imagen" },
        library: { type: "image" },
        multiple: false,
      });

      frame.on("select", function () {
        const attachment = frame.state().get("selection").first().toJSON();
        $input.val(attachment.id || "");
        setPreview(
          attachment.sizes && attachment.sizes.medium
            ? '<img src="' +
                attachment.sizes.medium.url +
                '" style="max-width:220px;height:auto;" />'
            : attachment.url
            ? '<img src="' + attachment.url + '" style="max-width:220px;height:auto;" />'
            : ""
        );
        setRemoveVisible(true);
      });

      frame.open();
    });

    $remove.on("click", function (e) {
      e.preventDefault();
      $input.val("");
      setPreview("");
      setRemoveVisible(false);
    });
  }

  $(function () {
    $(".mwm-term-image-field").each(function () {
      initImageField($(this));
    });

    // When a term is added via AJAX (quick add), fields might be re-rendered
    $(document).ajaxComplete(function () {
      $(".mwm-term-image-field").each(function () {
        const $wrap = $(this);
        if ($wrap.data("mwm-init")) return;
        $wrap.data("mwm-init", "1");
        initImageField($wrap);
      });
    });
  });
})(jQuery);

