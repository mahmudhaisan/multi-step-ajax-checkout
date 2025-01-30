jQuery(document).ready(function ($) {


    $("#product-type option").each(function () {
        if ($(this).val() !== "lottery") {
            $(this).prop("disabled", true);
        }
    });
    $("#product-type").val("lottery").trigger("change");

    function updateLotteryFields() {
        let lotteryType = $("#_lottery_type").val();
        $("#simple-lottery-fields, #multiple-prize-fields, #jackpot-lottery-fields").hide();
        if (lotteryType === "simple") {
            $("#simple-lottery-fields").show();
        } else if (lotteryType === "multiple_prize") {
            $("#multiple-prize-fields").show();
        } else if (lotteryType === "jackpot") {
            $("#jackpot-lottery-fields").show();
        }
    }

    $("#_lottery_type").change(updateLotteryFields);
    updateLotteryFields();


    $('#_simple_lottery_start_date, #_simple_lottery_end_date').on('change', function () {
        var startDate = $('#_simple_lottery_start_date').val();
        var endDate = $('#_simple_lottery_end_date').val();

        if (startDate && endDate) {
            // Ensure the end date is later than the start date
            var startTime = new Date(startDate);
            var endTime = new Date(endDate);

            if (endTime <= startTime) {
                alert("End date must be later than the start date.");
                $('#_simple_lottery_end_date').val(''); // Clear the end date
                return; // Exit the function
            }

            // Calculate the difference in milliseconds
            var durationInMs = endTime - startTime;

            // Convert the duration to hours
            var durationInHours = (durationInMs / (1000 * 60 * 60)).toFixed(2);

            // Display the result in the Total Duration field
            $('#_simple_lottery_duration').val(durationInHours);

            // Store the selected dates and duration to the database
            $('#_simple_lottery_start_date').data('value', startDate);
            $('#_simple_lottery_end_date').data('value', endDate);
            $('#_simple_lottery_duration').data('value', durationInHours);
        }
    });




    let prizeCount = 1;

    // Add new prize input fields
    $('#add_new_prize').on('click', function () {
        prizeCount++;

        const newPrizeField = `
            <div class="form-group" id="new_prize_${prizeCount}">
                <label for="_multiple_prize_name[]">${'Prize Name'}</label>
                <input type="text" id="_multiple_prize_name[]" name="_multiple_prize_name[]" class="form-control" placeholder="Enter prize name">

                <label for="_multiple_prize_percentage[]">${'Prize Percentage'}</label>
                <input type="number" id="_multiple_prize_percentage[]" name="_multiple_prize_percentage[]" class="form-control" placeholder="Enter prize percentage" min="1" max="100">

                <label for="_multiple_prize_image[]">${'Prize Image URL'}</label>
                <input type="text" id="_multiple_prize_image[]" name="_multiple_prize_image[]" class="form-control" placeholder="Enter prize image URL">

                <button type="button" class="btn btn-danger mt-2 remove_prize" data-id="${prizeCount}">Remove Prize</button>
            </div>
        `;
        $('#prize_options_container').append(newPrizeField);
    });

    // Remove prize input field
    $(document).on('click', '.remove_prize', function () {
        const prizeId = $(this).data('id');
        $('#new_prize_' + prizeId).remove();
    });












});