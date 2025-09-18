document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("paymentForm").addEventListener("submit", function (e) {
        let invoiceNo = document.querySelector("input[name='invoice_no']").value.trim();
        let amount = document.querySelector("input[name='amount']").value.trim();
        let nic = document.querySelector("input[name='nationalId']").value.trim();
        let contact = document.querySelector("input[name='contact_no']").value.trim();

        if (!invoiceNo || !amount || !nic || !contact) {
            alert("Please fill in all required fields.");
            e.preventDefault();
            return false;
        }

        if (isNaN(amount) || parseFloat(amount) <= 0) {
            alert("Please enter a valid amount.");
            e.preventDefault();
            return false;
        }

        if (!/^\d{9}[VXvx]?$/.test(nic) && !/^\d{12}$/.test(nic)) {
            alert("Please enter a valid Sri Lankan NIC number.");
            e.preventDefault();
            return false;
        }

        if (!/^\d{10}$/.test(contact)) {
            alert("Please enter a valid 10-digit contact number.");
            e.preventDefault();
            return false;
        }

        return true;
    });
});
