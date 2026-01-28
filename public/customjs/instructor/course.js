$(document).ready(function () {
    $('#name').on('input', function () {
        var name = $(this).val();
        var slug = name.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        $('#slug').val(slug);
    });
});

//dynamic dependent j quary
$(document).ready(function () {
    $('#category').on('change', function () {
        var category_id = $(this).val();

        if (category_id) {
            $.ajax({
                url: '/instructor/sub-category/' + category_id,
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    $('select[name="subcategory_id"]').empty();
                    $('select[name="subcategory_id"]').append('<option value="" disabled selected>Select Sub Category</option>');
                    $.each(data, function (key, value) {
                        $('select[name="subcategory_id"]').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            })
        }

    })
})

//dynamic Course Goal script
$(document).ready(function () {
    $('#addGoalInput').on('click', function (e) {
        e.preventDefault();
        $('#goalContainer').append('<div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;" class="form-group"><input type="text" name="course_goal[]" class="form-control" placeholder="Enter the Course Goal"><button type="button" class="btn btn-danger removeGoal">-</button></div>');
    })
})

//remove goal script
$(document).ready(function () {
    $('#goalContainer').on('click', '.removeGoal', function () {
        $(this).parent().remove();
    })
})