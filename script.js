
$(document).ready(function () {

    const form = $("#registrationForm");

    // Update progress as fields are completed
    function updateProgress() {
        const fields = form.find("input[required], select[required], textarea[required]");
        let completed = 0;

        fields.each(function () {
            if (this.type === "checkbox") {
                if (this.checked) completed++;
            } else if ($(this).val().trim() !== "") {
                completed++;
            }
        });

        const percentage = Math.round((completed / fields.length) * 100);

        $("#progressBar").css("width", percentage + "%");
        $("#progressPercent").text(percentage + "% completed");
    }

    form.on("input change", "input, select, textarea", updateProgress);

    // Form validation
    form.on("submit", function (event) {

        const phone = $("input[name='phone']").val().trim();
        const parentPhone = $("input[name='parent_phone']").val().trim();
        const pincode = $("input[name='pincode']").val().trim();

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit student mobile number.");
            $("input[name='phone']").focus();
            event.preventDefault();
            return;
        }

        if (!/^[0-9]{10}$/.test(parentPhone)) {
            alert("Please enter a valid 10-digit parent mobile number.");
            $("input[name='parent_phone']").focus();
            event.preventDefault();
            return;
        }

        if (!/^[0-9]{6}$/.test(pincode)) {
            alert("Please enter a valid 6-digit PIN code.");
            $("input[name='pincode']").focus();
            event.preventDefault();
            return;
        }

        alert("Your registration is being submitted!");
    });

    updateProgress();

});
