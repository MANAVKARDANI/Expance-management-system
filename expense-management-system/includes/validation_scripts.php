<!-- jQuery and jQuery Validate -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<script>
    $(document).ready(function() {
        $('form').each(function() {
            $(this).validate({
                errorClass: 'text-red-500 text-xs mt-1 block',
                errorElement: 'span',
                highlight: function(element) {
                    $(element).addClass('border-red-500 focus:border-red-500 focus:ring-red-500');
                },
                unhighlight: function(element) {
                    $(element).removeClass('border-red-500 focus:border-red-500 focus:ring-red-500');
                }
            });
        });
    });
</script>
