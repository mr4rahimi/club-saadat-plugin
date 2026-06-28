const registerBenefitRequest = () => {
    let benefits = $("input[name='benefits[]']:checked").next('label').text();

    benefits = benefits.trim();

    if (benefits) {
        $.ajax({
            type: "POST",
            url: `${window.location.origin}/wp-admin/admin-ajax.php`,
            data: {
                action: "register_benefit_request_action",
                customer_number: document.getElementById('customer_number').value,
                firstname: document.getElementById('firstname').value,
                lastname: document.getElementById('lastname').value,
                phone: document.getElementById('phone').value,
                benefits: benefits,
            },
            success: function (response) {
                document.getElementById('success_modal_btn').click();
            }
        });
    }
}