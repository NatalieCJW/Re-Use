function selectRow(clickedRow, claimId, email, fullPath, desc, title){
    var allRows = document.querySelectorAll('.selectable-row'); //search all element of the html that has the class selectable-row and store in a list called allRows
    allRows.forEach(row => {row.classList.remove('selected');}); //removes the css class selected


    document.getElementById('claim_id').value = claimId; //find the hidden input with id 'claim_id', input the data passed through claimId
    document.getElementById('user_email').value = email; //find the hidden input with id 'user_email', input the data passed through email

    var imgTag = document.getElementById('display_image'); //finds the HTML image element where the preview should be shown
    if(imgTag){ //if image element exist
        imgTag.src = fullPath; //change the image source to the URL passed through this function
        imgTag.style.display = 'flex'; //make the image visible
    }

    var descTag = document.getElementById('item_description'); 
    if (descTag) {
        descTag.innerText = desc; //check if the element 'item_description' exists, if exist then swap the text in it with the description passed through this function
    }

    var titleTag = document.getElementById('title');
    if (titleTag) {
        titleTag.innerText = title; //check if the element 'title' exists, if exists then swap the text in ti with the title passed through the function
    }

    // console.log("Selected Claim ID: ",claimId);
}

