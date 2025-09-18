document.getElementById('testForm').addEventListener('submit', function(event) {
    const patientId = document.getElementById('patientId').value;
    const hospital = document.getElementById('hospital').value;

    if (!patientId || !hospital) {
        alert("Please fill in all required fields.");
        event.preventDefault(); 
    }
});


document.getElementById('resultsForm').addEventListener('submit', function(event) {
    const patientIdResults = document.getElementById('patientIdResults').value;
    const testId = document.getElementById('testId').value;

    if (!patientIdResults || !testId) {
        alert("Please fill in all required fields.");
        event.preventDefault(); 
    }
});


document.getElementById('recordsForm').addEventListener('submit', function(event) {
    const patientIdRecords = document.getElementById('patientIdRecords').value;
    const hospital = document.getElementById('hospital').value;
    const testId = document.getElementById('testId').value;

    if (!patientIdRecords || !hospital || !testId) {
        alert("Please fill in all required fields.");
        event.preventDefault(); 
    }
});