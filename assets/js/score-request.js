const registerScoreRequest = () => {
    if (document.getElementById('invoice_date').value &&
        document.getElementById('invoice_number').value) {
        $.ajax({
            type: "POST",
            url: `${window.location.origin}/wp-admin/admin-ajax.php`,
            data: {
                action: "register_score_request_action",
                customer_number: document.getElementById('customer_number').value,
                firstname: document.getElementById('firstname').value,
                lastname: document.getElementById('lastname').value,
                phone: document.getElementById('phone').value,
                invoice_date: document.getElementById('invoice_date').value,
                invoice_number: document.getElementById('invoice_number').value,
            },
            success: function (response) {
                document.getElementById('success_modal_btn').click();
            }
        });
    }
}