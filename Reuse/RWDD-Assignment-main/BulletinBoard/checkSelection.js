function checkSelection(){
    var claimId = document.getElementById('claim_id').value;

    if(claimId === "" || claimId === null){ //check if the claimId passed through is empty
        alert("Please select an email from the list before sending");
        return false;
    }
    
    return true;
}