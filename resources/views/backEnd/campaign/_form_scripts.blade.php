<script>
$(document).ready(function () {
    $(".summernote").summernote({
        height: 180,
        placeholder: "Write content here (leave blank to hide this section)..."
    });

    function formatProductOption(option) {
        if (!option.id) return option.text;
        var img = $(option.element).data('image');
        var price = $(option.element).data('price');
        var label = option.text;
        var $wrap = $('<span class="lp-s2-item"></span>');
        if (img) {
            $wrap.append($('<img>').attr('src', img));
        }
        var $txt = $('<span></span>').text(label);
        $wrap.append($txt);
        return $wrap;
    }

    $('.lp-product-select').select2({
        width: '100%',
        templateResult: formatProductOption,
        templateSelection: formatProductOption
    });

    function updateSelectedProductCard() {
        var $sel = $('#product_id option:selected');
        var $card = $('#lpSelectedProductPreview');
        if (!$sel.val()) {
            $card.addClass('d-none');
            return;
        }
        $('#lpPreviewImg').attr('src', $sel.data('image') || '');
        $('#lpPreviewName').text($sel.text());
        $('#lpPreviewPrice').text($sel.data('price') || '');
        var oldP = $sel.data('oldprice') || '';
        $('#lpPreviewOldPrice').text(oldP).toggleClass('d-none', !oldP);
        $card.removeClass('d-none');
    }

    $('#product_id').on('change', updateSelectedProductCard);
    updateSelectedProductCard();

    $(document).on('change', '.js-img-preview', function () {
        var target = $(this).data('preview');
        var $img = $(target);
        if (this.files && this.files[0] && $img.length) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $img.attr('src', e.target.result).removeClass('d-none');
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    $(".btn-increment").on("click", function () {
        var html = $(".clone").html();
        $(".increment").after(html);
    });

    $(document).on("click", ".js-remove-review-row", function () {
        $(this).closest(".control-group").remove();
    });

    $(document).on("click", ".js-delete-review-img", function () {
        var id = $(this).data('id');
        if (!id || !confirm('Remove this review image?')) return;
        $.ajax({
            type: 'POST',
            url: "{{ route('campaign.image.destroy') }}",
            data: { _token: "{{ csrf_token() }}", id: id },
            success: function () {
                $('#review_thumb_' + id).fadeOut(200, function () { $(this).remove(); });
                if (typeof toastr !== 'undefined') toastr.success('Review image deleted');
            }
        });
    });
});
</script>
