$(function () {
    $('#searchForm').on('submit', function (e) {
        e.preventDefault();
        const keyword = $('#keyword').val();
        const params = new URLSearchParams(window.location.search);
        params.set('search', keyword);
        window.location.href = 'conferences.php?' + params.toString();
    });

    $('.js-delete').on('click', function (e) {
        e.preventDefault();
        const url = $(this).data('url');
        if (confirm('Bạn có chắc chắn muốn xóa?')) {
            $.post(url, {}, function () {
                location.reload();
            });
        }
    });
});
