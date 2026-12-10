// Implemented by: Dahmane Sidahmed A4

$(document).ready(function() {

    $("#search").keyup(function() {

        var keyword = $(this).val();

        $.ajax({

            url: "search_students.php",

            type: "POST",

            data: {
                keyword: keyword
            },

            dataType: "json",

            success: function(response) {

                $("#results").empty();

                if (response.length > 0) {

                    $.each(response, function(index, student) {

                        var row = $("<tr>");

                        $("<td>").text(student.user_id).appendTo(row);

                        $("<td>").text(student.username).appendTo(row);

                        $("<td>").text(student.email).appendTo(row);

                        $("#results").append(row);

                    });

                    $("#message").text("");

                } else {

                    $("#message").text("No students found.");

                }

            },

            error: function() {

                $("#message").text("An error occurred.");

            }

        });

    });

});
