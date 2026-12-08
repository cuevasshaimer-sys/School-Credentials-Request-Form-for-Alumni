
$(document).ready(function () {

    // ======================================
    // REGISTRATION
    // ======================================

    $("#registerForm").on("submit", function (e) {

        e.preventDefault();

        const form = $(this);
        const message = $("#message");

        form.find(".form-control")
            .removeClass("is-invalid")
            .removeAttr("aria-invalid");
        form.find("[data-error-for]").text("");
        message.empty();

        $.ajax({
            url: "api/register.php",
            type: "POST",
            data: form.serialize(),
            dataType: "json",

            success: function (response) {

                const type = response.success ? "success" : "danger";
                const alert = $("<div>", {
                    class: `alert alert-${type}`,
                    text: response.message
                });
                message.empty().append(alert);

                Object.entries(response.errors || {}).forEach(function ([fieldName, errorText]) {
                    const input = form[0].elements.namedItem(fieldName);
                    const feedback = form.find(`[data-error-for="${fieldName}"]`);

                    if (input && feedback.length) {
                        $(input)
                            .addClass("is-invalid")
                            .attr("aria-invalid", "true");
                        feedback.text(errorText);
                    }
                });

                if (response.success) {
                    form[0].reset();
                }

            },

            error: function () {

                message.empty().append(
                    $("<div>", {
                        class: "alert alert-danger",
                        text: "Server error. Please try again."
                    })
                );

            }
        });

    });


    // ======================================
    // LOGIN
    // ======================================

    $("#loginForm").on("submit", function (e) {

        e.preventDefault();

        const form = $(this);
        const loginButton = $("#loginButton");

        loginButton.prop("disabled", true);
        loginButton.text("Logging in...");

        $.ajax({

            url: "api/login.php",
            type: "POST",
            data: form.serialize(),
            dataType: "json",

            success: function (response) {

                if (response.success) {

                    $("#message").html(
                        '<div class="alert alert-success">Login successful! Redirecting...</div>'
                    );

                    // Redirect based on API response
                    if (response.redirect) {

                        window.location.href = response.redirect;

                    } else if (response.role === "registrar") {

                        window.location.href = "registrar_dashboard.php";

                    } else {

                        window.location.href = "request.php";

                    }

                } else {

                    $("#message").html(
                        `<div class="alert alert-danger">
                            ${response.message}
                        </div>`
                    );

                    loginButton.prop("disabled", false);
                    loginButton.text("Login");

                }

            },

            error: function () {

                $("#message").html(
                    '<div class="alert alert-danger">Server error. Please try again.</div>'
                );

                loginButton.prop("disabled", false);
                loginButton.text("Login");

            }

        });

    });

});
