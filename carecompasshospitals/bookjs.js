document.querySelector('form').addEventListener('submit', function(event) {
    const doctorName = document.getElementById('doctorName').value;
    const hospital = document.getElementById('hospital').options[document.getElementById('hospital').selectedIndex].value;
    const specialization = document.getElementById('specialization').value;
    const nic = document.getElementById('nic').value;
    const appointmentDate = document.getElementById('appointmentDate').value;

    
    if (!doctorName || !hospital || !specialization || !nic || !appointmentDate) {
    alert("Please fill in all required fields.");
    event.preventDefault();
    }


    if (id.length !== 10 && id.length !== 12) {
        alert("National ID must be 10 or 12 characters long.");
        event.preventDefault();
    }
});








