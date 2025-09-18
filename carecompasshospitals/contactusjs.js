document.getElementById('inquiryForm').addEventListener('submit', function(event) {
    
    const branch = document.getElementById('branch').value;
    const name = document.getElementById('name').value;
    const nationalId = document.getElementById('id').value;
    const message = document.getElementById('message').value;

    
    if (!branch || !name || !nationalId || !message) {
        alert("Please fill in all required fields.");
        event.preventDefault(); 
    }

   
    if (nationalId.length !== 10) {
        alert("National ID must be 10 characters long.");
        event.preventDefault(); 
    }
});